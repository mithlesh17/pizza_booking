#!/bin/bash
set -e

echo "Starting Docker containers..."
docker compose up -d --build

echo "Waiting for database to be ready..."
# Simple wait loop
until docker compose exec -T db mysql -u root -prootpass -e "SELECT 1" > /dev/null 2>&1; do
  echo "Waiting for DB..."
  sleep 2
done

echo "Applying schema..."
docker compose exec -T db mysql -u root -prootpass pizza_store < app/schema.sql

echo "Installing Python dependencies..."
pip install requests > /dev/null 2>&1 || echo "Warning: pip install requests failed, assuming it IS installed or we are in an env where we cannot install. Trying to run anyway."

echo "Running integration tests..."
python3 tests/integration_test.py
