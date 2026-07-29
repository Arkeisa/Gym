#!/usr/bin/env bash
# install-systemd-queue-worker.sh
# Installs the Laravel queue worker systemd service.
#
# Usage:
#   chmod +x install-systemd-queue-worker.sh
#   sudo ./install-systemd-queue-worker.sh
#
# Prerequisites:
#   - Update the 'ExecStart' path and 'User' in queue-worker.service first

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
SERVICE_SRC="$SCRIPT_DIR/queue-worker.service"
SERVICE_DST="/etc/systemd/system/queue-worker.service"

if [ ! -f "$SERVICE_SRC" ]; then
    echo "ERROR: $SERVICE_SRC not found. Run this script from the database/scripts directory."
    exit 1
fi

echo "Installing systemd service..."
sudo cp "$SERVICE_SRC" "$SERVICE_DST"

echo "Reloading systemd daemon..."
sudo systemctl daemon-reload

echo "Enabling service to start on boot..."
sudo systemctl enable queue-worker.service

echo "Starting service..."
sudo systemctl start queue-worker.service

echo ""
echo "Service installed. Status:"
sudo systemctl status queue-worker.service --no-pager
