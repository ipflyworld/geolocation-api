"""Verify IPFly guides and download archives offline with Python 3.10+."""
import hashlib
import json
import re
import zipfile
from pathlib import Path
from urllib.parse import urlsplit

ROOT = Path(__file__).resolve().parent


def check(condition, message):
    if not condition:
        raise ValueError(message)


def local(path):
    full = (ROOT / path).resolve()
    check(full.is_relative_to(ROOT) and full.exists(), f"Invalid path: {path}")
    return full


def verify_links(path):
    markdown = path.read_text(encoding="utf-8")
    for url in re.findall(r"\]\(([^)\n]+)\)", markdown):
        parsed = urlsplit(url)
        if parsed.scheme or not parsed.path:
            continue
        target = (path.parent / parsed.path).resolve()
        check(target.is_relative_to(ROOT.parent) and target.exists(),
              f"Broken link in {path.name}: {url}")


def main():
    platforms = json.loads(local("catalog.json").read_text(encoding="utf-8"))["platforms"]
    hashes = {}
    guides = set()
    count = 0
    for entry in platforms:
        guide = local(entry["guide"])
        check(guide not in guides, f"Duplicate guide: {guide}")
        guides.add(guide)
        verify_links(guide)
        article = local(entry["article"])
        data = json.loads(article.read_text(encoding="utf-8"))
        check(article.stem == data["slug"] and data["title"] in guide.read_text(encoding="utf-8"),
              f"Article mismatch: {article.name}")
        local(entry["preview"])
        for package in entry["packages"]:
            archive = local(package["download"])
            check(archive.name not in hashes, f"Duplicate archive: {archive.name}")
            check(archive.name in data["content"], f"Missing article link: {archive.name}")
            digest = hashlib.sha256(archive.read_bytes()).hexdigest()
            check(digest == package["sha256"], f"Checksum mismatch: {archive.name}")
            hashes[archive.name] = digest
            source = local(package["source"])
            with zipfile.ZipFile(archive) as z:
                names = set()
                for item in z.infolist():
                    if item.is_dir():
                        continue
                    original = local(source / item.filename)
                    check(original.is_relative_to(source) and original not in names,
                          f"Unexpected archive path: {item.filename}")
                    check(original.read_bytes() == z.read(item), f"Source mismatch: {original}")
                    names.add(original)
                check(names == {p.resolve() for p in source.rglob("*") if p.is_file()},
                      f"Unpackaged source files in {source}")
                count += len(names)
    check({p.name for p in local("downloads").glob("*.zip")} == set(hashes), "Missing package")
    expected = "".join(f"{hashes[key]}  {key}\n" for key in sorted(hashes))
    check(local("downloads/SHA256SUMS").read_text() == expected, "Checksum file differs")
    for path in [ROOT.parent / "README.md", ROOT / "README.md", *ROOT.glob("*/README.md")]:
        verify_links(path)
    print(f"Verified {len(guides)} guides, {len(hashes)} ZIPs and {count} source files")


if __name__ == "__main__":
    main()
