#!/usr/bin/env bash
set -Eeuo pipefail
umask 077

CONFIG_FILE=/etc/crowdsec-lab/lab.conf
[[ -r "$CONFIG_FILE" ]] || { printf 'Thiếu cấu hình lab. Chạy Ansible trước.\n' >&2; exit 1; }
# shellcheck disable=SC1090
source "$CONFIG_FILE"
die() { echo "$*" >&2; exit 1; }
require_root() {
    [[ "$(id -u)" -eq 0 ]] || die 'Chạy bằng sudo.'
}

namespace_exists() {
    ip netns list | awk '{print $1}' | grep -Fxq "$1"
}

route_conflict_check() {
    local routes
    routes="$(ip -4 route show table all)"
    python3 -c '
import ipaddress, sys
target = ipaddress.ip_network(sys.argv[1])
bad = []
for line in sys.stdin:
    fields = line.split()
    if not fields:
        continue
    route_types = {"unicast", "local", "broadcast", "multicast", "throw", "unreachable", "prohibit", "blackhole", "nat"}
    destination = fields[1] if fields[0] in route_types and len(fields) > 1 else fields[0]
    if destination == "default":
        continue
    try:
        route_text = destination if "/" in destination else destination + "/32"
        route = ipaddress.ip_network(route_text, strict=False)
    except ValueError:
        continue
    if target.overlaps(route):
        bad.append(fields[0])
if bad:
    print("Lab subnet overlaps existing route: " + ", ".join(sorted(set(bad))), file=sys.stderr)
    sys.exit(1)
' "$LAB_CIDR" <<<"$routes"
}

network_status() {
    ip link show dev "$LAB_BRIDGE" >/dev/null 2>&1 || die "Thiếu bridge $LAB_BRIDGE."
    ip -o -4 addr show dev "$LAB_BRIDGE" | awk '{print $4}' | grep -Fxq "$LAB_GATEWAY/$LAB_PREFIX" \
        || die 'Địa chỉ bridge không đúng.'
    namespace_exists "$ATTACK_NAMESPACE" || die "Thiếu namespace $ATTACK_NAMESPACE."
    namespace_exists "$USER_NAMESPACE" || die "Thiếu namespace $USER_NAMESPACE."

    local ns addr port_count
    for ns in "$ATTACK_NAMESPACE" "$USER_NAMESPACE"; do
        ip netns exec "$ns" ip link show dev lo | grep -q 'UP' || die "Loopback chưa bật trong $ns."
        ip netns exec "$ns" ip -o -4 addr show dev eth0 >/dev/null 2>&1 || die "Thiếu eth0 trong $ns."
        if ip netns exec "$ns" ip route show default | grep -q .; then
            die "Namespace $ns có default route."
        fi
    done

    addr="$(ip netns exec "$ATTACK_NAMESPACE" ip -o -4 addr show dev eth0 | awk '{print $4}')"
    [[ "$addr" == "$ATTACK_IP/$LAB_PREFIX" ]] || die 'IP của nguồn A không đúng.'
    addr="$(ip netns exec "$USER_NAMESPACE" ip -o -4 addr show dev eth0 | awk '{print $4}')"
    [[ "$addr" == "$USER_IP/$LAB_PREFIX" ]] || die 'IP của nguồn B không đúng.'
    port_count="$(ip -o link show master "$LAB_BRIDGE" | wc -l)"
    [[ "$port_count" -eq 2 ]] || die 'Bridge phải có đúng hai cổng lab.'
    ip -o link show dev veth-a-host | grep -q "master $LAB_BRIDGE" || die 'Veth nguồn A không nối bridge.'
    ip -o link show dev veth-u-host | grep -q "master $LAB_BRIDGE" || die 'Veth nguồn B không nối bridge.'
    [[ "$(sysctl -n net.ipv4.ip_forward)" == 0 ]] || die 'IP forwarding chưa tắt.'
}

network_up() {
    require_root
    command -v ip >/dev/null 2>&1 || die 'Thiếu iproute2.'
    if ip link show dev "$LAB_BRIDGE" >/dev/null 2>&1; then
        network_status
        printf 'Mạng lab đã sẵn sàng.\n'
        return
    fi
    namespace_exists "$ATTACK_NAMESPACE" && die "Namespace $ATTACK_NAMESPACE đã tồn tại nhưng bridge chưa có."
    namespace_exists "$USER_NAMESPACE" && die "Namespace $USER_NAMESPACE đã tồn tại nhưng bridge chưa có."
    for dev in veth-a-host veth-u-host; do
        ip link show dev "$dev" >/dev/null 2>&1 && die "Interface $dev đã tồn tại. Kiểm tra trạng thái trước."
    done
    route_conflict_check || die 'Chọn subnet khác trong ansible/vars.yml rồi dựng lại.'

    ip link add name "$LAB_BRIDGE" type bridge
    ip address add "$LAB_GATEWAY/$LAB_PREFIX" dev "$LAB_BRIDGE"
    ip link set "$LAB_BRIDGE" up

    ip netns add "$ATTACK_NAMESPACE"
    ip link add veth-a-host type veth peer name veth-a-ns
    ip link set veth-a-host master "$LAB_BRIDGE"
    ip link set veth-a-host up
    ip link set veth-a-ns netns "$ATTACK_NAMESPACE"
    ip -n "$ATTACK_NAMESPACE" link set veth-a-ns name eth0
    ip -n "$ATTACK_NAMESPACE" address add "$ATTACK_IP/$LAB_PREFIX" dev eth0
    ip -n "$ATTACK_NAMESPACE" link set lo up
    ip -n "$ATTACK_NAMESPACE" link set eth0 up

    ip netns add "$USER_NAMESPACE"
    ip link add veth-u-host type veth peer name veth-u-ns
    ip link set veth-u-host master "$LAB_BRIDGE"
    ip link set veth-u-host up
    ip link set veth-u-ns netns "$USER_NAMESPACE"
    ip -n "$USER_NAMESPACE" link set veth-u-ns name eth0
    ip -n "$USER_NAMESPACE" address add "$USER_IP/$LAB_PREFIX" dev eth0
    ip -n "$USER_NAMESPACE" link set lo up
    ip -n "$USER_NAMESPACE" link set eth0 up
    network_status
    printf 'Đã tạo bridge riêng. Hai namespace không có default route.\n'
}

network_down() {
    require_root
    local ports port
    if ip link show dev "$LAB_BRIDGE" >/dev/null 2>&1; then
        ports="$(ip -o link show master "$LAB_BRIDGE" | sed -E 's/^[0-9]+: ([^:@]+).*/\1/' | sort)"
        while IFS= read -r port; do
            [[ -z "$port" ]] && continue
            [[ "$port" == veth-a-host || "$port" == veth-u-host ]] || die "Không xóa bridge có cổng lạ: $port."
        done <<<"$ports"
    fi
    namespace_exists "$ATTACK_NAMESPACE" && ip netns del "$ATTACK_NAMESPACE"
    namespace_exists "$USER_NAMESPACE" && ip netns del "$USER_NAMESPACE"
    ip link show dev veth-a-host >/dev/null 2>&1 && ip link del veth-a-host
    ip link show dev veth-u-host >/dev/null 2>&1 && ip link del veth-u-host
    ip link show dev "$LAB_BRIDGE" >/dev/null 2>&1 && ip link del "$LAB_BRIDGE"
    printf 'Đã xóa mạng lab.\n'
}

case "$*" in
    "network up") network_up ;;
    "network down") network_down ;;
    "network status") network_status ;;
    *) exit 2 ;;
esac
