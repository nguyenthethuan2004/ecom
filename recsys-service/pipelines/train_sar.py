import json
from collections import defaultdict
from pathlib import Path
from typing import Dict, List, Tuple


def build_actor_interactions(events: List[dict]) -> Dict[str, Dict[int, float]]:
    interactions: Dict[str, Dict[int, float]] = defaultdict(lambda: defaultdict(float))

    for e in events:
        user_id = e.get("user_id")
        session_id = e.get("session_id")
        product_id = int(e.get("product_id", 0) or 0)
        weight = float(e.get("weight", 1) or 1)

        if product_id <= 0:
            continue

        actor = None
        if user_id is not None:
            actor = f"u:{int(user_id)}"
        elif session_id:
            actor = f"s:{session_id}"

        if not actor:
            continue

        interactions[actor][product_id] += weight

    return interactions


def train_sar(events: List[dict], top_k_sim: int = 50) -> Dict:
    interactions = build_actor_interactions(events)

    item_users: Dict[int, Dict[str, float]] = defaultdict(dict)
    item_popularity: Dict[int, float] = defaultdict(float)

    for actor, items in interactions.items():
        for item, w in items.items():
            item_users[item][actor] = float(w)
            item_popularity[item] += float(w)

    items = sorted(item_users.keys())

    item_similarity: Dict[str, List[Tuple[int, float]]] = {}

    for i in items:
        sims: List[Tuple[int, float]] = []
        users_i = item_users[i]
        set_i = set(users_i.keys())
        for j in items:
            if i == j:
                continue
            users_j = item_users[j]
            set_j = set(users_j.keys())
            inter = len(set_i & set_j)
            if inter == 0:
                continue
            union = len(set_i | set_j)
            if union == 0:
                continue
            sim = inter / union
            if sim > 0:
                sims.append((j, sim))

        sims.sort(key=lambda x: x[1], reverse=True)
        item_similarity[str(i)] = sims[:top_k_sim]

    popular_items = [item for item, _ in sorted(item_popularity.items(), key=lambda x: x[1], reverse=True)]

    return {
        "interactions": {actor: {str(k): float(v) for k, v in items.items()} for actor, items in interactions.items()},
        "item_similarity": {k: [[int(i), float(s)] for i, s in v] for k, v in item_similarity.items()},
        "popular_items": popular_items,
    }


def recommend_for_actor(model: Dict, actor_key: str, k: int = 20) -> List[Tuple[int, float]]:
    interactions = model.get("interactions", {})
    item_similarity = model.get("item_similarity", {})

    user_hist = interactions.get(actor_key, {})
    seen = {int(i) for i in user_hist.keys()}

    scores: Dict[int, float] = defaultdict(float)
    for item_str, w in user_hist.items():
        neighbors = item_similarity.get(str(item_str), [])
        for n_item, sim in neighbors:
            if int(n_item) in seen:
                continue
            scores[int(n_item)] += float(w) * float(sim)

    ranked = sorted(scores.items(), key=lambda x: x[1], reverse=True)
    if ranked:
        return ranked[:k]

    popular = [int(x) for x in model.get("popular_items", []) if int(x) not in seen]
    return [(pid, 0.0) for pid in popular[:k]]


def recommend_similar_items(model: Dict, item_id: int, k: int = 20) -> List[Tuple[int, float]]:
    sims = model.get("item_similarity", {}).get(str(item_id), [])
    return [(int(i), float(s)) for i, s in sims[:k]]


def save_sar_model(path: Path, model: Dict) -> None:
    path.write_text(json.dumps(model, ensure_ascii=False), encoding="utf-8")


def load_sar_model(path: Path) -> Dict:
    if not path.exists():
        return {}
    return json.loads(path.read_text(encoding="utf-8"))
