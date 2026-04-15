import json
import os
from pathlib import Path
from typing import Any, Dict, List, Optional

import requests
from fastapi import FastAPI, HTTPException, Query
from pydantic import BaseModel

from eval.metrics import ndcg_at_k, precision_at_k, recall_at_k, summarize_metrics
from pipelines.infer import rerank_with_bpr
from pipelines.train_bpr import load_bpr_model, save_bpr_model, train_bpr
from pipelines.train_sar import (
    load_sar_model,
    recommend_for_actor,
    recommend_similar_items,
    save_sar_model,
    train_sar,
)

APP_DIR = Path(__file__).resolve().parent
ROOT_DIR = APP_DIR.parent
STORAGE_DIR = ROOT_DIR / "storage"
STORAGE_DIR.mkdir(parents=True, exist_ok=True)

SAR_PATH = STORAGE_DIR / "sar_model.json"
BPR_PATH = STORAGE_DIR / "bpr_model.json"
PRODUCTS_PATH = STORAGE_DIR / "products.json"

LARAVEL_BASE_URL = os.getenv("LARAVEL_BASE_URL", "http://host.docker.internal:8000").rstrip("/")
LARAVEL_INTERNAL_TOKEN = os.getenv("LARAVEL_INTERNAL_TOKEN", "")


class TrainPayload(BaseModel):
    days: int = 180


app = FastAPI(title="Recommendation Service", version="1.0.0")


STATE: Dict[str, Any] = {
    "sar": {},
    "bpr": {},
    "products": {},
}


def _auth_headers() -> Dict[str, str]:
    if not LARAVEL_INTERNAL_TOKEN:
        return {}
    return {"Authorization": f"Bearer {LARAVEL_INTERNAL_TOKEN}"}


def _load_state() -> None:
    STATE["sar"] = load_sar_model(SAR_PATH)
    STATE["bpr"] = load_bpr_model(BPR_PATH)

    if PRODUCTS_PATH.exists():
        STATE["products"] = json.loads(PRODUCTS_PATH.read_text(encoding="utf-8"))
    else:
        STATE["products"] = {}


def _fetch_laravel_json(path: str, params: Optional[dict] = None) -> dict:
    url = f"{LARAVEL_BASE_URL}{path}"
    resp = requests.get(url, params=params or {}, headers=_auth_headers(), timeout=20)
    resp.raise_for_status()
    return resp.json()


def _actor_key(user_id: Optional[int], session_id: Optional[str]) -> str:
    if user_id is not None:
        return f"u:{int(user_id)}"
    if session_id:
        return f"s:{session_id}"
    return "guest"


def _to_items(rows: List[tuple], reason: str) -> List[dict]:
    return [{"product_id": int(pid), "score": float(score), "reason": reason} for pid, score in rows]


@app.on_event("startup")
def on_startup() -> None:
    _load_state()


@app.get("/health")
def health() -> dict:
    return {
        "ok": True,
        "sar_loaded": bool(STATE.get("sar")),
        "bpr_loaded": bool(STATE.get("bpr")),
    }


@app.post("/train")
def train(payload: TrainPayload) -> dict:
    try:
        events_data = _fetch_laravel_json("/api/recommendations/export/interactions", {"days": payload.days})
        products_data = _fetch_laravel_json("/api/recommendations/export/products")
    except Exception as exc:
        raise HTTPException(status_code=502, detail=f"Không lấy được dữ liệu từ Laravel: {exc}")

    events = events_data.get("items", [])
    products = products_data.get("items", [])

    if not isinstance(events, list):
        events = []
    if not isinstance(products, list):
        products = []

    sar_model = train_sar(events)
    save_sar_model(SAR_PATH, sar_model)

    interactions = sar_model.get("interactions", {})
    product_ids = [int(p.get("product_id")) for p in products if p.get("product_id")]

    bpr_model = train_bpr(interactions, product_ids=product_ids)
    save_bpr_model(BPR_PATH, bpr_model)

    products_by_id = {str(int(p["product_id"])): p for p in products if p.get("product_id")}
    PRODUCTS_PATH.write_text(json.dumps(products_by_id, ensure_ascii=False), encoding="utf-8")

    STATE["sar"] = sar_model
    STATE["bpr"] = bpr_model
    STATE["products"] = products_by_id

    return {
        "ok": True,
        "events": len(events),
        "products": len(products_by_id),
    }


@app.get("/recommend/user/{user_id}")
def recommend_user(user_id: int, k: int = Query(default=20, ge=1, le=50), session_id: Optional[str] = None) -> dict:
    sar = STATE.get("sar", {})
    if not sar:
        return {"items": [], "fallback_used": True, "reason": "sar_not_trained"}

    actor = _actor_key(user_id, session_id)
    sar_rows = recommend_for_actor(sar, actor, k=max(k * 3, 20))
    items = _to_items(sar_rows, reason="sar")

    items = rerank_with_bpr(STATE.get("bpr", {}), actor, items)
    items = items[:k]

    return {
        "items": items,
        "model_version": "sar+bpr-v1",
        "fallback_used": len(items) == 0,
    }


@app.get("/recommend/session")
def recommend_session(session_id: str, k: int = Query(default=20, ge=1, le=50)) -> dict:
    sar = STATE.get("sar", {})
    if not sar:
        return {"items": [], "fallback_used": True, "reason": "sar_not_trained"}

    actor = _actor_key(None, session_id)
    sar_rows = recommend_for_actor(sar, actor, k=max(k * 2, 20))
    items = _to_items(sar_rows, reason="sar_session")[:k]

    return {
        "items": items,
        "model_version": "sar-v1",
        "fallback_used": len(items) == 0,
    }


@app.get("/recommend/item/{product_id}")
def recommend_item(product_id: int, k: int = Query(default=20, ge=1, le=50), user_id: Optional[int] = None, session_id: Optional[str] = None) -> dict:
    sar = STATE.get("sar", {})
    if not sar:
        return {"items": [], "also_bought": [], "fallback_used": True, "reason": "sar_not_trained"}

    similar = _to_items(recommend_similar_items(sar, product_id, k=max(k * 2, 20)), reason="sar_item")

    actor = _actor_key(user_id, session_id)
    reranked = rerank_with_bpr(STATE.get("bpr", {}), actor, similar)

    return {
        "items": reranked[:k],
        "also_bought": reranked[k : k * 2],
        "model_version": "sar+bpr-v1",
        "fallback_used": len(reranked) == 0,
    }


@app.get("/evaluate")
def evaluate(days: int = Query(default=180, ge=1, le=365), k: int = Query(default=10, ge=1, le=50)) -> dict:
    """
    Offline evaluation (quick & simple):
    - Hold out the last interacted item per actor as test.
    - Recommend top-K, compute Precision@K / Recall@K / nDCG@K.
    """
    sar = STATE.get("sar", {})
    if not sar:
        raise HTTPException(status_code=400, detail="SAR model not trained")

    try:
        events_data = _fetch_laravel_json("/api/recommendations/export/interactions", {"days": days})
    except Exception as exc:
        raise HTTPException(status_code=502, detail=f"Không lấy được dữ liệu từ Laravel: {exc}")

    events = events_data.get("items", [])
    if not isinstance(events, list) or not events:
        return {"users": 0}

    # Group by actor, keep order by occurred_at (Laravel already sorts in export, but be safe)
    def _actor(e: dict) -> Optional[str]:
        uid = e.get("user_id")
        sid = e.get("session_id")
        if uid is not None:
            return f"u:{int(uid)}"
        if sid:
            return f"s:{sid}"
        return None

    grouped: Dict[str, List[dict]] = {}
    for e in events:
        a = _actor(e)
        if not a:
            continue
        grouped.setdefault(a, []).append(e)

    per_user = []
    for actor, evs in grouped.items():
        # test item = last product_id with weight>0 and event_type in implicit set
        implicit = [x for x in evs if int(x.get("product_id", 0) or 0) > 0 and float(x.get("weight", 0) or 0) > 0]
        if len(implicit) < 2:
            continue
        test_pid = int(implicit[-1]["product_id"])

        rec_rows = recommend_for_actor(sar, actor, k=k)
        rec_ids = [int(pid) for pid, _ in rec_rows]
        relevant = {test_pid}

        per_user.append(
            {
                "precision@k": precision_at_k(rec_ids, relevant, k),
                "recall@k": recall_at_k(rec_ids, relevant, k),
                "ndcg@k": ndcg_at_k(rec_ids, relevant, k),
            }
        )

    return summarize_metrics(per_user)
