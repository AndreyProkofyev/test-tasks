#!/usr/bin/env bash
# E2E smoke — real stack (RabbitMQ workers + Redis idempotency). Exit 0 = Go.
set -euo pipefail

BASE_URL="${BASE_URL:-http://localhost:8081}"
API="${BASE_URL}/api"
SMOKE_KEY="smoke-$(date +%s)"
SUB="smoke-sub-$(date +%s)"
TX_KEY="smoke-tx-$(date +%s)"
TX_SUB="smoke-tx-sub-$(date +%s)"
POLL_SECS="${POLL_SECS:-15}"

fail() { echo "FAIL: $*" >&2; exit 1; }
pass() { echo "PASS: $*"; }

echo "=== S0 Health ==="
code=$(curl -s -o /dev/null -w '%{http_code}' "${BASE_URL}/up")
[[ "$code" == "200" ]] || fail "health expected 200, got $code"
pass "GET /up -> 200"

echo "=== S1 Bulk marketing SMS ==="
bulk=$(curl -s -w '\n__HTTP__:%{http_code}' -X POST "${API}/notifications/bulk" \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json' \
  -H "Idempotency-Key: ${SMOKE_KEY}" \
  -H 'X-Request-Uuid: 00000000-0000-4000-8000-000000000099' \
  -d "{\"channel\":\"sms\",\"body\":\"QA smoke test\",\"priority\":\"marketing\",\"recipient_ids\":[\"${SUB}\"]}")
http=$(echo "$bulk" | sed -n 's/^__HTTP__://p')
body=$(echo "$bulk" | sed '/^__HTTP__:/d')
[[ "$http" == "202" ]] || fail "bulk expected 202, got $http — $body"
echo "$body" | grep -q '"batch_id"' || fail "bulk missing batch_id"
echo "$body" | grep -q '"notification_ids"' || fail "bulk missing notification_ids"
pass "POST bulk -> 202 + batch_id"

echo "=== S2 Poll subscriber history (max ${POLL_SECS}s) ==="
status="unknown"
for ((i = 1; i <= POLL_SECS; i++)); do
  hist=$(curl -s "${API}/subscribers/${SUB}/notifications")
  status=$(echo "$hist" | python3 -c "import sys,json; d=json.load(sys.stdin); print(d['data'][0]['status'] if d.get('data') else 'empty')" 2>/dev/null || echo "parse_error")
  echo "  t=${i}s status=${status}"
  [[ "$status" == "delivered" ]] && break
  sleep 1
done
[[ "$status" == "delivered" ]] || fail "expected delivered, got $status"
pass "GET history -> delivered"

echo "=== S3 Idempotent replay ==="
replay=$(curl -s -w '\n__HTTP__:%{http_code}' -X POST "${API}/notifications/bulk" \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json' \
  -H "Idempotency-Key: ${SMOKE_KEY}" \
  -d "{\"channel\":\"sms\",\"body\":\"QA smoke test\",\"priority\":\"marketing\",\"recipient_ids\":[\"${SUB}\"]}")
rhttp=$(echo "$replay" | sed -n 's/^__HTTP__://p')
[[ "$rhttp" == "200" ]] || fail "idempotent replay expected 200, got $rhttp"
pass "POST bulk replay -> 200"

echo "=== S4 Transactional bulk ==="
tx=$(curl -s -w '\n__HTTP__:%{http_code}' -X POST "${API}/notifications/bulk" \
  -H 'Content-Type: application/json' \
  -H 'Accept: application/json' \
  -H "Idempotency-Key: ${TX_KEY}" \
  -d "{\"channel\":\"email\",\"body\":\"Transactional smoke\",\"priority\":\"transactional\",\"recipient_ids\":[\"${TX_SUB}\"]}")
txhttp=$(echo "$tx" | sed -n 's/^__HTTP__://p')
[[ "$txhttp" == "202" ]] || fail "transactional bulk expected 202, got $txhttp"
pass "POST transactional bulk -> 202"

echo "=== SMOKE GO ==="
