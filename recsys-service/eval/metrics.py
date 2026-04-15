from __future__ import annotations

import math
from typing import Dict, List, Sequence, Tuple


def precision_at_k(recommended: Sequence[int], relevant: set[int], k: int) -> float:
    if k <= 0:
        return 0.0
    rec_k = recommended[:k]
    if not rec_k:
        return 0.0
    hit = sum(1 for i in rec_k if i in relevant)
    return hit / float(k)


def recall_at_k(recommended: Sequence[int], relevant: set[int], k: int) -> float:
    if not relevant:
        return 0.0
    rec_k = recommended[:k]
    hit = sum(1 for i in rec_k if i in relevant)
    return hit / float(len(relevant))


def dcg_at_k(recommended: Sequence[int], relevant: set[int], k: int) -> float:
    dcg = 0.0
    for idx, item in enumerate(recommended[:k], start=1):
        if item in relevant:
            dcg += 1.0 / math.log2(idx + 1)
    return dcg


def ndcg_at_k(recommended: Sequence[int], relevant: set[int], k: int) -> float:
    if not relevant:
        return 0.0
    dcg = dcg_at_k(recommended, relevant, k)
    ideal = dcg_at_k(list(relevant), relevant, min(k, len(relevant)))
    if ideal <= 0:
        return 0.0
    return dcg / ideal


def summarize_metrics(per_user: List[Dict[str, float]]) -> Dict[str, float]:
    if not per_user:
        return {"users": 0}

    keys = sorted({k for row in per_user for k in row.keys()})
    out: Dict[str, float] = {"users": float(len(per_user))}
    for k in keys:
        if k == "user":
            continue
        vals = [row[k] for row in per_user if k in row]
        if vals:
            out[k] = sum(vals) / float(len(vals))

    return out
