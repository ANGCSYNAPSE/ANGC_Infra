#!/usr/bin/env bash
#
# trace.sh — one command to turn an architect's layout PDF into map geometry.
#
# Wraps scripts/trace_layout_pdf.py so that tracing needs nothing but this repo
# and a Python 3.10+ on the machine. It creates its own virtualenv the first
# time and reuses it afterwards.
#
# WHY THIS RUNS ON A LAPTOP AND NOT THE SERVER
# --------------------------------------------
# Tracing needs a C-based PDF engine (MuPDF). Putting "upload a PDF, then parse
# it" on the public server means running a parser with a long CVE history over
# attacker-supplied files, on the box holding member data — a poor trade for a
# task done a few times a year. Here, a malformed PDF costs you a crashed
# script. The JSON it produces is what goes to production, through
# Plot Inventory -> Layout Map -> Import, which has a dry run.
#
# USAGE
#   ./scripts/trace.sh --list-layers LAYOUT.pdf
#   ./scripts/trace.sh -o nova-grid.json --calibrate 1=24.417x55 LAYOUT.pdf
#
# Every argument is passed straight through to trace_layout_pdf.py, so see
#   ./scripts/trace.sh --help
# for the full set.

set -euo pipefail

HERE="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
VENV="$HERE/.venv"
TRACER="$HERE/trace_layout_pdf.py"

if [[ ! -f "$TRACER" ]]; then
    echo "trace_layout_pdf.py is missing from $HERE" >&2
    exit 1
fi

# PyMuPDF ships wheels for 3.10+; on 3.9 pip falls back to a source build that
# fails slowly and confusingly. Check up front and say so.
find_python() {
    for cand in python3.13 python3.12 python3.11 python3.10 python3; do
        if command -v "$cand" >/dev/null 2>&1; then
            if "$cand" -c 'import sys; sys.exit(0 if sys.version_info >= (3,10) else 1)' 2>/dev/null; then
                echo "$cand"; return 0
            fi
        fi
    done
    return 1
}

if [[ ! -x "$VENV/bin/python" ]]; then
    PY="$(find_python)" || {
        echo "Need Python 3.10 or newer (PyMuPDF has no wheels below that)." >&2
        echo "Found: $(python3 -V 2>&1 || echo 'no python3')" >&2
        exit 1
    }
    echo "== first run: creating $VENV with $($PY -V)"
    "$PY" -m venv "$VENV"
    # --only-binary: no compiler is assumed. Better a clear "no wheel" than a
    # ten-minute build that fails at the end.
    "$VENV/bin/pip" install --quiet --upgrade pip
    "$VENV/bin/pip" install --quiet --only-binary=:all: pymupdf numpy
    echo "== installed: $("$VENV/bin/python" -c 'import pymupdf; print("PyMuPDF", pymupdf.__doc__.split(":")[0])' 2>/dev/null || echo 'PyMuPDF')"
fi

exec "$VENV/bin/python" "$TRACER" "$@"
