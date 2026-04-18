#!/bin/bash

set -euo pipefail

echo "Starting deployment..."

if ! command -v docker >/dev/null 2>&1; then
    echo "Error: Docker is not installed."
    exit 1
fi

if ! docker compose version >/dev/null 2>&1; then
    echo "Error: Docker Compose plugin is not available."
    exit 1
fi

echo "Stopping old containers if they exist..."
docker compose down

echo "Building and starting containers..."
docker compose up -d --build

echo "Waiting for services..."
sleep 10

echo "Current container status:"
docker compose ps

echo "Deployment finished."
echo "Open http://localhost:8080 in your browser."
