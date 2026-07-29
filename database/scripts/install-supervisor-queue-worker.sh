#!/usr/bin/env bash
# install-supervisor-queue-worker.sh
# Installs the Laravel queue worker Supervisor configuration.
#
# Usage:
#   chmod +x install-supervisor-queue-worker.sh
#   sudo ./install-supervisor-queue-worker.sh
#
# Prerequisites:
#   - Supervisor installed (apt install supervisor / yum install supervisor)
#   - Update the 'user' and 'command' path in supervisor-queue-worker.conf first

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
CONF_SRC="$SCRIPT_DIR/supervisor-queue-worker.conf"
CONF_DST="/etc/supervisor/conf.d/laravel-queue-worker.conf"

if [ ! -f "$CONF_SRC" ]; then
    echo "ERROR: $CONF_SRC not found. Run this script from the database/scripts directory."
    exit 1
fi

echo "Installing Supervisor config..."
sudo cp "$CONF_SRC" "$CONF_DST"

echo "Re-reading Supervisor config..."
sudo supervisorctl reread
sudo supervisorctl update

echo "Starting queue worker..."
sudo supervisorctl start laravel-queue-worker:*

echo ""
echo "Supervisor config installed. Status:"
sudo supervisorctl status laravel-queue-worker:*
