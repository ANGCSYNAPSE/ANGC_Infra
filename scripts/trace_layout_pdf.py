#!/usr/bin/env python3
"""
trace_layout_pdf.py — turn an architect's plotting layout PDF into map geometry
the web app can import.

WHY THIS IS A SCRIPT AND NOT A SCREEN
-------------------------------------
Reading a CAD-exported PDF needs a PDF engine (PyMuPDF/MuPDF); PHP has none that
does this well. So tracing runs here, once per layout revision, and produces a
single JSON file. The admin then uploads that JSON at
    Plot Inventory -> <project> -> Layout Map -> Import map geometry
which is repeatable for any project.

HOW IT WORKS
------------
The layout PDF from a CAD package is vector art with named layers, so nothing is
guessed from pixels:

  1. Plot labels are read as text, at the specific font sizes the plot numbers
     use. Labels that the PDF merges into one span ("150151152153154") are split
     back into a consecutive run using each glyph's own bounding box.
  2. Sub-plots are drawn as a number with a letter underneath ("113" over "A");
     each letter is paired with the nearest number above it -> "113-A".
  3. Each plot's OUTLINE is found by casting four rays out from its label —
     along the row and across it — and taking the nearest drawn line in each
     direction. The CAD "DIM" (dimension) layer is excluded first, otherwise
     dimension leader lines slice cells in half.
  4. Scale is calibrated from plots whose printed dimensions are known, giving
     feet per PDF unit, and hence an area per plot.

Every one of those steps is checkable, and the script prints the checks.

USAGE
-----
    python3 -m venv venv && ./venv/bin/pip install pymupdf numpy
    ./venv/bin/python scripts/trace_layout_pdf.py LAYOUT.pdf -o nova-grid.json \\
        --calibrate 1=24.417x55 --calibrate 365=23.333x50

    --calibrate PLOT=WIDTHxDEPTH   (feet) may be repeated; give 2+ from
                                   different rows. Without it, areas are omitted
                                   and the importer will not touch plot sizes.
    --label-sizes 18.71,14.97      override the auto-detected label font sizes
    --preview out.png              render the traced cells over the plan so you
                                   can eyeball the fit before importing

The JSON is a plain interchange format — see README_MAP_IMPORT.md.
"""

import argparse
import collections
import json
import math
import re
import sys

# PyMuPDF 1.28 renamed the module to `pymupdf`; `fitz` still works but emits a
# deprecation warning on every run, which buries the calibration checks this
# script prints for a human to read. Prefer the new name, keep the old for
# installs pinned to 1.24 and earlier.
try:
    import pymupdf as fitz
except ImportError:
    try:
        import fitz  # PyMuPDF < 1.28
    except ImportError:
        sys.exit("PyMuPDF is required:  pip install pymupdf")
try:
    import numpy as np
except ImportError:
    sys.exit("numpy is required:  pip install numpy")


# Layers that carry annotation rather than plot boundaries. Ray-casting must
# ignore these or dimension lines truncate the cells.
# Defaults are the layer names in the Nova Grid drawing. A different draughtsman
# names layers differently, so --annotation-layers overrides this; getting it
# wrong does not fail loudly, it silently lets dimension lines cut plots in half.
ANNOTATION_LAYERS = {"DIM", "TEXT", "Format", "plot number"}

SHOP_RE = re.compile(r"S-\d{1,3}")
SUB_RE = re.compile(r"\d{1,4}-[A-Z]")


def log(msg):
    print(msg, file=sys.stderr)


# ── 1. geometry ──────────────────────────────────────────────────────────────

def read_segments(page, skip_layers):
    """Every drawn line, minus the annotation layers."""
    segs = []
    for dr in page.get_drawings():
        if str(dr.get("layer")) in skip_layers:
            continue
        for it in dr["items"]:
            if it[0] == "l":
                a, b = it[1], it[2]
                if abs(a.x - b.x) > 0.05 or abs(a.y - b.y) > 0.05:
                    segs.append((a.x, a.y, b.x, b.y))
            elif it[0] == "re":
                r = it[1]
                segs += [(r.x0, r.y0, r.x1, r.y0), (r.x1, r.y0, r.x1, r.y1),
                         (r.x1, r.y1, r.x0, r.y1), (r.x0, r.y1, r.x0, r.y0)]
            elif it[0] == "qu":
                q = it[1]
                pts = [q.ul, q.ur, q.lr, q.ll]
                for i in range(4):
                    a, b = pts[i], pts[(i + 1) % 4]
                    segs.append((a.x, a.y, b.x, b.y))
    return segs


def base_path(page, skip_layers):
    """Roads + site boundary as one SVG path — the backdrop under the plots."""
    out = []
    for dr in page.get_drawings():
        if str(dr.get("layer")) in skip_layers:
            continue
        for it in dr["items"]:
            if it[0] == "l":
                a, b = it[1], it[2]
                out.append(f"M{a.x:.1f} {a.y:.1f}L{b.x:.1f} {b.y:.1f}")
            elif it[0] == "re":
                r = it[1]
                out.append(f"M{r.x0:.1f} {r.y0:.1f}H{r.x1:.1f}V{r.y1:.1f}H{r.x0:.1f}Z")
            elif it[0] == "qu":
                q = it[1]
                pts = [q.ul, q.ur, q.lr, q.ll]
                out.append("M" + "L".join(f"{v.x:.1f} {v.y:.1f}" for v in pts) + "Z")
    return " ".join(out)


# ── 2. labels ────────────────────────────────────────────────────────────────

def detect_label_sizes(page, max_no):
    """
    Plot numbers are set at their own font size(s), distinct from dimension text.

    Counting spans is NOT enough to tell them apart: dimension text renders
    fractions as separate digits, so sizes like 9.37 are full of "1" and "2" —
    both valid plot numbers. What separates them is VARIETY. A plot-label size
    carries hundreds of distinct numbers; a fraction size carries two. So score
    on distinct values and on how repetitive the size is.
    """
    seen = collections.defaultdict(list)
    for b in page.get_text("dict")["blocks"]:
        for l in b.get("lines", []):
            for s in l["spans"]:
                t = s["text"].strip()
                if re.fullmatch(r"\d{1,4}", t) and 1 <= int(t) <= max_no:
                    seen[round(s["size"], 2)].append(int(t))

    keep = set()
    for sz, vals in seen.items():
        distinct = len(set(vals))
        if distinct >= 5 and distinct / len(vals) >= 0.5:
            keep.add(sz)
        else:
            log(f"  ignoring font size {sz}: {len(vals)} numeric spans but only "
                f"{distinct} distinct value(s) — looks like dimension text")
    return keep


def _mk(chars, dirv):
    x0 = min(c["bbox"][0] for c in chars); x1 = max(c["bbox"][2] for c in chars)
    y0 = min(c["bbox"][1] for c in chars); y1 = max(c["bbox"][3] for c in chars)
    return {"t": "".join(c["c"] for c in chars),
            "x": (x0 + x1) / 2, "y": (y0 + y1) / 2, "dir": list(dirv)}


def _split_run(chars, max_no):
    """'150151152153154' -> five labels, each with its own box."""
    s = "".join(c["c"] for c in chars)
    for w in (4, 3, 2):
        if len(s) % w:
            continue
        vals = [int(s[i:i + w]) for i in range(0, len(s), w)]
        if all(1 <= v <= max_no for v in vals) and \
           all(abs(vals[i + 1] - vals[i]) == 1 for i in range(len(vals) - 1)):
            return [_mk(chars[i * w:(i + 1) * w], (1, 0)) for i in range(len(vals))]
    return None


def read_labels(page, label_sizes, max_no):
    nums, letters, extra = [], [], []
    for b in page.get_text("rawdict")["blocks"]:
        for l in b.get("lines", []):
            dirv = l["dir"]; dx, dy = dirv
            for s in l["spans"]:
                sz = round(s["size"], 2)
                cs = [c for c in s["chars"] if c["c"].strip()]
                if not cs:
                    continue
                txt = "".join(c["c"] for c in cs).replace("\xad", "-")

                # hyphenated ids ("391-A", "S-01") are already whole tokens, at
                # their own sizes — take them regardless of the label sizes
                if SHOP_RE.fullmatch(txt):
                    extra.append(dict(_mk(cs, dirv), t=txt, kind="shop")); continue
                if SUB_RE.fullmatch(txt):
                    extra.append(dict(_mk(cs, dirv), t=txt, kind="plot")); continue

                if sz not in label_sizes:
                    continue
                along = lambda c: ((c["bbox"][0] + c["bbox"][2]) / 2 * dx +
                                   (c["bbox"][1] + c["bbox"][3]) / 2 * dy)
                cs.sort(key=along)
                groups = [[cs[0]]]
                for pv, cu in zip(cs, cs[1:]):
                    if along(cu) - along(pv) > (pv["bbox"][2] - pv["bbox"][0]) * 1.45:
                        groups.append([cu])
                    else:
                        groups[-1].append(cu)
                for g in groups:
                    t = "".join(c["c"] for c in g)
                    if len(t) > 3 and t.isdigit():
                        sub = _split_run(g, max_no)
                        if sub:
                            nums.extend(sub); continue
                    o = _mk(g, dirv)
                    (letters if re.fullmatch(r"[A-Z]", t) else nums).append(o)
    return nums, letters, extra


def pair_letters(nums, letters, drop=22.0, tol=18.0):
    """A sub-plot is a number with a letter under it: '113' + 'A' -> '113-A'."""
    used, unpaired = set(), []
    for L in letters:
        best, bd = None, 1e9
        for i, N in enumerate(nums):
            if i in used:
                continue
            d = math.hypot(N["x"] - L["x"], (N["y"] + drop) - L["y"])
            if d < bd:
                bd, best = d, i
        if best is not None and bd < tol:
            nums[best]["t"] += "-" + L["t"]
            used.add(best)
        else:
            unpaired.append(L["t"])
    return unpaired


# ── 3. cells ─────────────────────────────────────────────────────────────────

def cast_cells(units, segs, maxd=200.0):
    S = np.array(segs, float)
    A, B = S[:, :2], S[:, 2:]
    AB = B - A

    def cast(ox, oy, dx, dy):
        O = np.array([ox, oy]); D = np.array([dx, dy])
        den = AB[:, 0] * (-D[1]) - AB[:, 1] * (-D[0])
        ok = np.abs(den) > 1e-9
        OA = O - A
        u = (OA[:, 0] * (-D[1]) - OA[:, 1] * (-D[0])) / np.where(ok, den, 1)
        t = (AB[:, 0] * OA[:, 1] - AB[:, 1] * OA[:, 0]) / np.where(ok, den, 1)
        m = ok & (u >= -1e-6) & (u <= 1 + 1e-6) & (t > 1e-6) & (t < maxd)
        return float(t[m].min()) if m.any() else None

    incomplete = 0
    for u in units:
        dx, dy = u["dir"]; nx, ny = -dy, dx
        r = {k: cast(u["x"], u["y"], *v) for k, v in
             {"f": (dx, dy), "b": (-dx, -dy), "u": (nx, ny), "d": (-nx, -ny)}.items()}
        if any(v is None for v in r.values()):
            incomplete += 1
            r = {k: (v if v else 12.0) for k, v in r.items()}
        u["ray"] = r
        u["poly"] = [
            (u["x"] + dx * r["f"] + nx * r["u"], u["y"] + dy * r["f"] + ny * r["u"]),
            (u["x"] - dx * r["b"] + nx * r["u"], u["y"] - dy * r["b"] + ny * r["u"]),
            (u["x"] - dx * r["b"] - nx * r["d"], u["y"] - dy * r["b"] - ny * r["d"]),
            (u["x"] + dx * r["f"] - nx * r["d"], u["y"] + dy * r["f"] - ny * r["d"]),
        ]
    return incomplete


def poly_area(pts):
    a = 0.0
    for i in range(len(pts)):
        x1, y1 = pts[i]; x2, y2 = pts[(i + 1) % len(pts)]
        a += x1 * y2 - x2 * y1
    return abs(a) / 2


# ── main ─────────────────────────────────────────────────────────────────────

def main():
    ap = argparse.ArgumentParser(description="Trace a layout PDF into map geometry JSON.")
    ap.add_argument("pdf")
    ap.add_argument("-o", "--out", required=True)
    ap.add_argument("--page", type=int, default=0)
    ap.add_argument("--max-no", type=int, default=2000, help="highest plausible plot number")
    ap.add_argument("--label-sizes", help="comma-separated font sizes to treat as plot labels")
    ap.add_argument("--calibrate", action="append", default=[],
                    help="PLOT=WIDTHxDEPTH in feet, e.g. 1=24.417x55 (repeatable)")
    ap.add_argument("--preview", help="write a PNG of the traced cells over the plan")
    ap.add_argument("--annotation-layers",
                    help="comma-separated CAD layer names to EXCLUDE from ray-casting "
                         "(default: " + ",".join(sorted(ANNOTATION_LAYERS)) + "). "
                         "These carry annotation, not plot boundaries.")
    ap.add_argument("--list-layers", action="store_true",
                    help="print every layer name found in the PDF and exit — run this "
                         "first on an unfamiliar drawing to see what to exclude")
    ap.add_argument("--source-note", default="")
    args = ap.parse_args()

    doc = fitz.open(args.pdf)
    page = doc[args.page]

    skip = ANNOTATION_LAYERS
    if args.annotation_layers is not None:
        skip = {s.strip() for s in args.annotation_layers.split(",") if s.strip()}

    # Knowing the layer names is the whole game on an unfamiliar drawing, and
    # they are not guessable — print them rather than making someone read the
    # PDF in a CAD viewer to find out.
    if args.list_layers:
        names = {}
        for dr in page.get_drawings():
            names[str(dr.get("layer"))] = names.get(str(dr.get("layer")), 0) + 1
        log("layers in this drawing (name: path count):")
        for name, count in sorted(names.items(), key=lambda kv: -kv[1]):
            marker = "  <- excluded" if name in skip else ""
            log(f"  {name}: {count}{marker}")
        return

    log(f"excluding annotation layers: {', '.join(sorted(skip)) or '(none)'}")
    segs = read_segments(page, skip)
    log(f"segments (annotation layers excluded): {len(segs)}")
    if not segs:
        sys.exit("No usable line geometry — is this a scanned/raster PDF?")

    sizes = ({float(x) for x in args.label_sizes.split(",")} if args.label_sizes
             else detect_label_sizes(page, args.max_no))
    log(f"plot-label font sizes: {sorted(sizes)}")

    nums, letters, extra = read_labels(page, sizes, args.max_no)
    unpaired = pair_letters(nums, letters)
    if unpaired:
        log(f"  !! {len(unpaired)} letter label(s) could not be paired: {unpaired[:10]}")
    units = [dict(n, kind="plot") for n in nums] + extra
    log(f"units found: {len(units)}  (numbers {len(nums)}, sub/shop tokens {len(extra)})")

    ids = [u["t"] for u in units]
    dupes = [k for k, v in collections.Counter(ids).items() if v > 1]
    if dupes:
        log(f"  !! duplicate plot numbers, which the importer will reject: {dupes[:10]}")

    plain = sorted(int(t) for t in ids if t.isdigit())
    if plain:
        missing = [n for n in range(plain[0], plain[-1] + 1) if n not in set(plain)]
        log(f"number range {plain[0]}..{plain[-1]}, missing: {missing if missing else 'none'}")

    incomplete = cast_cells(units, segs)
    if incomplete:
        log(f"  !! {incomplete} unit(s) had an unbounded side and were given a default edge")

    # scale
    K = None
    if args.calibrate:
        by_id = {u["t"]: u for u in units}
        ratios = []
        for spec in args.calibrate:
            pid, _, dims = spec.partition("=")
            w_ft, _, d_ft = dims.lower().partition("x")
            u = by_id.get(pid)
            if not u:
                log(f"  !! calibration plot {pid} not found — skipped"); continue
            w = u["ray"]["f"] + u["ray"]["b"]
            d = u["ray"]["u"] + u["ray"]["d"]
            ratios += [float(w_ft) / w, float(d_ft) / d]
        if ratios:
            K = sum(ratios) / len(ratios)
            spread = max(ratios) - min(ratios)
            log(f"scale: {K:.5f} ft per unit (spread across samples {spread:.5f})")
            if spread > K * 0.02:
                log("  !! calibration samples disagree by >2% — check the plot ids/dimensions")
    else:
        log("no --calibrate given: areas omitted, importer will leave plot sizes alone")

    px = [q[0] for u in units for q in u["poly"]]
    py = [q[1] for u in units for q in u["poly"]]
    pad = 40
    vb = [min(px) - pad, min(py) - pad,
          (max(px) - min(px)) + 2 * pad, (max(py) - min(py)) + 2 * pad]

    out_units = []
    for u in units:
        rec = {"plot_no": u["t"], "kind": u.get("kind", "plot"),
               "poly": " ".join(f"{x:.1f},{y:.1f}" for x, y in u["poly"]),
               "label": [round(u["x"], 1), round(u["y"], 1)]}
        if K:
            rec["area_sqyd"] = round(poly_area(u["poly"]) * K * K / 9, 2)
        out_units.append(rec)

    payload = {
        "format": "gsipl.plotmap/1",
        "source": args.source_note or args.pdf.split("/")[-1],
        "view_box": [round(v, 2) for v in vb],
        "ft_per_unit": round(K, 6) if K else None,
        "base_svg": base_path(page, skip),
        "units": out_units,
    }
    with open(args.out, "w") as fh:
        json.dump(payload, fh)
    total = sum(u.get("area_sqyd", 0) for u in out_units)
    log(f"wrote {args.out}: {len(out_units)} units"
        + (f", total {total:,.0f} sq.yd" if K else ""))

    if args.preview:
        for u in units:
            sh = page.new_shape()
            sh.draw_polyline([fitz.Point(*q) for q in u["poly"]] + [fitz.Point(*u["poly"][0])])
            sh.finish(color=(0, .5, 0), fill=(.4, .85, .4), fill_opacity=.4, width=.6)
            sh.commit()
        page.get_pixmap(dpi=110).save(args.preview)
        log(f"preview written to {args.preview} — check the cells sit on the plot outlines")


if __name__ == "__main__":
    main()
