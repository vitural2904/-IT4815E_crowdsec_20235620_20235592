#!/usr/bin/env bash
set -Eeuo pipefail

PROJECT_ROOT="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$PROJECT_ROOT"

if ! command -v ansible-playbook >/dev/null 2>&1; then
    printf 'Chạy scripts/bootstrap.sh trước.\n' >&2
    exit 1
fi

sudo -v
if ! sudo test -f /etc/nginx/crowdsec-lab.htpasswd; then
    read -r -s -p 'Mật khẩu lab riêng (ít nhất 12 ký tự): ' LAB_PASSWORD </dev/tty
    printf '\n'
    if [[ "${#LAB_PASSWORD}" -lt 12 ]]; then
        printf 'Mật khẩu quá ngắn.\n' >&2
        exit 1
    fi
    export LAB_PASSWORD
fi

ansible-playbook -i localhost, -c local ansible/site.yml
