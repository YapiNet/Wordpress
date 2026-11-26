#!/usr/bin/env python3
"""Build a WordPress installable ZIP from the explicit plugin runtime files."""
from pathlib import Path
import json, subprocess, zipfile
root = Path(__file__).resolve().parent
subprocess.run(["php", str(root / "tests/sync-test.php")], check=True)
files = [root / "yapinet.php", root / "readme.txt"] + sorted((root / "includes").glob("*.php")) + sorted((root / "assets").glob("*")) + sorted((root / "languages").glob("*.json"))
for p in files:
    if p.suffix == ".php":
        subprocess.run(["php", "-l", str(p)], check=True)
    elif p.suffix == ".json":
        json.loads(p.read_text())
out = root / "artifacts/yapinet-wordpress.zip"
out.parent.mkdir(exist_ok=True)
with zipfile.ZipFile(out, "w", compression=zipfile.ZIP_DEFLATED, compresslevel=9) as z:
    for p in files:
        z.write(p, "yapinet/" + p.relative_to(root).as_posix())
with zipfile.ZipFile(out) as z:
    assert z.testzip() is None and "yapinet/yapinet.php" in z.namelist()
    assert len([name for name in z.namelist() if name.startswith("yapinet/languages/")]) == 15
    assert not any("/tests/" in name for name in z.namelist())
print(f"WordPress ZIP: {out} ({len(files)} files)")
