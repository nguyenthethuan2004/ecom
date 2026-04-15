import json
from pathlib import Path
from typing import Dict, List, Tuple

import numpy as np


def train_bpr(
    interactions: Dict[str, Dict[int, float]],
    product_ids: List[int],
    factors: int = 32,
    epochs: int = 20,
    lr: float = 0.05,
    reg: float = 0.002,
    random_state: int = 42,
) -> Dict:
    rng = np.random.default_rng(random_state)

    if not interactions or not product_ids:
        return {
            "factors": factors,
            "user_index": {},
            "item_index": {},
            "U": [],
            "V": [],
        }

    users = sorted(interactions.keys())
    items = sorted(set(product_ids))

    user_index = {u: i for i, u in enumerate(users)}
    item_index = {item: i for i, item in enumerate(items)}

    U = rng.normal(0, 0.1, size=(len(users), factors))
    V = rng.normal(0, 0.1, size=(len(items), factors))

    item_set = set(items)

    samples: List[Tuple[int, int, int]] = []
    for u_key, hist in interactions.items():
        u_idx = user_index[u_key]
        pos_items = [p for p in hist.keys() if p in item_index]
        if not pos_items:
            continue
        neg_pool = list(item_set - set(pos_items))
        if not neg_pool:
            continue
        for pos in pos_items:
            neg = int(rng.choice(neg_pool))
            samples.append((u_idx, item_index[pos], item_index[neg]))

    if not samples:
        return {
            "factors": factors,
            "user_index": user_index,
            "item_index": {str(k): v for k, v in item_index.items()},
            "U": U.tolist(),
            "V": V.tolist(),
        }

    for _ in range(epochs):
        rng.shuffle(samples)
        for u_idx, i_idx, j_idx in samples:
            x_uij = float(np.dot(U[u_idx], V[i_idx] - V[j_idx]))
            sigmoid = 1.0 / (1.0 + np.exp(-x_uij))
            grad = 1.0 - sigmoid

            u_vec = U[u_idx].copy()
            i_vec = V[i_idx].copy()
            j_vec = V[j_idx].copy()

            U[u_idx] += lr * (grad * (i_vec - j_vec) - reg * u_vec)
            V[i_idx] += lr * (grad * u_vec - reg * i_vec)
            V[j_idx] += lr * (-grad * u_vec - reg * j_vec)

    return {
        "factors": factors,
        "user_index": user_index,
        "item_index": {str(k): v for k, v in item_index.items()},
        "U": U.tolist(),
        "V": V.tolist(),
    }


def bpr_score(model: Dict, actor_key: str, item_id: int) -> float:
    user_index = model.get("user_index", {})
    item_index = model.get("item_index", {})
    U = np.array(model.get("U", []), dtype=float)
    V = np.array(model.get("V", []), dtype=float)

    if actor_key not in user_index:
        return 0.0

    i_idx = item_index.get(str(item_id))
    if i_idx is None:
        return 0.0

    u_idx = user_index[actor_key]
    if u_idx >= len(U) or i_idx >= len(V):
        return 0.0

    return float(np.dot(U[u_idx], V[i_idx]))


def save_bpr_model(path: Path, model: Dict) -> None:
    path.write_text(json.dumps(model, ensure_ascii=False), encoding="utf-8")


def load_bpr_model(path: Path) -> Dict:
    if not path.exists():
        return {}
    return json.loads(path.read_text(encoding="utf-8"))
