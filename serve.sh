#!/usr/bin/env bash
# Jalankan SmartFinder (PHP native) di http://127.0.0.1:8100
# Pemakaian: ./serve.sh [port]
set -e

PORT="${1:-8100}"
DIR="$(cd "$(dirname "$0")" && pwd)"

cd "$DIR"
echo "SmartFinder berjalan di http://127.0.0.1:${PORT}"
echo "Tekan Ctrl+C untuk berhenti."
php -S "127.0.0.1:${PORT}" -t public public/index.php
