#!/usr/bin/env bash
set -Eeuo pipefail

if [[ "$(id -u)" -eq 0 ]]; then
    SUDO=()
else
    SUDO=(sudo)
fi

ANSIBLE_CORE_VERSION="2.16.3-0ubuntu2"

if [[ ! -r /etc/os-release ]]; then
    printf 'Không đọc được thông tin hệ điều hành.\n' >&2
    exit 1
fi
# shellcheck disable=SC1091
source /etc/os-release
if [[ "${ID:-}" != ubuntu || "${VERSION_ID:-}" != 24.04 ]]; then
    printf 'Cần Ubuntu Server 24.04.\n' >&2
    exit 1
fi

"${SUDO[@]}" apt-get update
"${SUDO[@]}" env DEBIAN_FRONTEND=noninteractive apt-get install -y \
    "ansible-core=${ANSIBLE_CORE_VERSION}" \
    ca-certificates \
    git \
    python3-apt

printf 'Đã cài Ansible Core. Chạy scripts/deploy.sh để dựng lab.\n'
