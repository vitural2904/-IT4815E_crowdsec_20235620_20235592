"""Check the deployed PHP homepage and offline files from the lab VM."""
from pathlib import Path
from urllib.request import urlopen
import json

root = Path(__file__).resolve().parents[1] / 'web'
base = 'http://192.168.117.2:8081'


def fetch(path):
    with urlopen(base + path, timeout=10) as response:
        if response.status != 200 or response.url != base + path:
            raise SystemExit(f'Unexpected response for {path}')
        return response.read()


page = fetch('/')
expected = (root / 'index.php').read_bytes().split(b'?>', 1)[1].lstrip()
if page != fetch('/index.php') or page.replace(b'\r\n', b'\n').lstrip() != expected.replace(b'\r\n', b'\n'):
    raise SystemExit('Homepage differs from the PHP snapshot')
assets = json.loads((root / 'assets/soict/sources.json').read_text(encoding='utf8'))['assets']
paths = sorted(set(filter(None, assets.values())))
for path in paths:
    if fetch(path) != (root / path.lstrip('/')).read_bytes():
        raise SystemExit(f'Asset mismatch: {path}')
print(f'OK: PHP homepage and {len(paths)} assets')
