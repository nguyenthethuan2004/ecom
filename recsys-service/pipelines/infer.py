from typing import Dict, List

from pipelines.train_bpr import bpr_score


def rerank_with_bpr(
    bpr_model: Dict,
    actor_key: str,
    candidates: List[dict],
    alpha_sar: float = 0.6,
    alpha_bpr: float = 0.4,
) -> List[dict]:
    if not bpr_model:
        return candidates

    scored = []
    for c in candidates:
        pid = int(c.get("product_id", 0) or 0)
        if pid <= 0:
            continue
        sar_score = float(c.get("score", 0.0) or 0.0)
        mf_score = bpr_score(bpr_model, actor_key, pid)
        final_score = alpha_sar * sar_score + alpha_bpr * mf_score
        scored.append({
            **c,
            "sar_score": sar_score,
            "bpr_score": mf_score,
            "score": final_score,
        })

    scored.sort(key=lambda x: x["score"], reverse=True)
    return scored
