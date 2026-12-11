#!/bin/sh
set -eu
python -m venv .venv
. .venv/bin/activate
pip install -e .
echo installed tool-genshin-impact-2026
# w3br-db60
