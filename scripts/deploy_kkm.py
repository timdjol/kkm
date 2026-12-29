#!/usr/bin/env python3
"""Deploy files from the latest successful KKM theme CI run over HTTPS."""

import argparse
import fcntl
import json
import os
from pathlib import Path, PurePosixPath
import re
import shutil
import subprocess
import tarfile
import tempfile
from urllib.request import Request, urlopen


REPOSITORY = "https://api.github.com/repos/timdjol/kkm"
WORKFLOW = REPOSITORY + "/actions/workflows/kkm.yml/runs?branch=main&event=push&per_page=1"
THEME = PurePosixPath("wp-content/themes/kkm")
SOURCE_SUFFIXES = {".php", ".css", ".js", ".svg", ".png", ".jpg", ".jpeg", ".webp", ".woff", ".woff2"}


def github_request(url):
    request = Request(url, headers={"User-Agent": "kkm-theme-deploy"})
    return urlopen(request, timeout=30)


def approved_commit():
    with github_request(WORKFLOW) as response:
        runs = json.load(response)["workflow_runs"]

    if not runs or runs[0]["conclusion"] != "success":
        return None

    revision = runs[0]["head_sha"]
    if not re.fullmatch(r"[0-9a-f]{40}", revision):
        raise ValueError("Unexpected GitHub commit ID")

    with github_request(REPOSITORY + "/commits/main") as response:
        return revision if json.load(response)["sha"] == revision else None


def stage_theme(archive, staged):
    with tarfile.open(str(archive), "r:gz") as package:
        for entry in package:
            parts = PurePosixPath(entry.name).parts
            if tuple(parts[1:4]) != THEME.parts or len(parts) <= 4 or entry.isdir():
                continue

            relative = PurePosixPath(*parts[4:])
            if (not entry.isfile() or ".." in relative.parts
                    or relative.suffix not in SOURCE_SUFFIXES):
                raise ValueError("Unexpected theme file: " + str(relative))

            local = staged.joinpath(*relative.parts)
            local.parent.mkdir(parents=True, exist_ok=True)
            with package.extractfile(entry) as source, local.open("xb") as target:
                shutil.copyfileobj(source, target)

    for required in ("functions.php", "style.css", "template-parts/catalog-fields.php"):
        if not (staged / required).is_file():
            raise ValueError("Missing required theme file: " + required)

    for source in staged.rglob("*.php"):
        subprocess.check_call(["php", "-l", str(source)], stdout=subprocess.DEVNULL)


def safe_destination(theme_dir, relative):
    destination = theme_dir / relative
    for item in (destination,) + tuple(destination.parents):
        if item == theme_dir:
            break
        if item.is_symlink():
            raise ValueError("Unexpected symbolic link: " + str(relative))
    if destination.exists() and not destination.is_file():
        raise ValueError("Target is not a file: " + str(relative))
    return destination


def replace_file(source, destination):
    destination.parent.mkdir(parents=True, exist_ok=True)
    descriptor, temp_name = tempfile.mkstemp(prefix=".kkm-deploy-", suffix=destination.suffix,
                                             dir=str(destination.parent))
    temporary = Path(temp_name)
    try:
        with os.fdopen(descriptor, "wb") as target, source.open("rb") as original:
            shutil.copyfileobj(original, target)
        temporary.chmod(0o644)
        os.replace(str(temporary), str(destination))
    finally:
        if temporary.exists():
            temporary.unlink()


def apply_theme(staged, theme_dir, backup, revision, last_deployed):
    # Shared helpers must exist before updated PHP entry points include them.
    files = sorted(
        (source.relative_to(staged) for source in staged.rglob("*") if source.is_file()),
        key=lambda path: (
            0 if path.parts[0] in ("template-parts", "js") else
            1 if path.name == "functions.php" else 2, path.as_posix()),
    )
    for relative in files:
        destination = safe_destination(theme_dir, relative)
        if destination.exists():
            saved = backup / relative
            saved.parent.mkdir(parents=True, exist_ok=True)
            shutil.copy2(str(destination), str(saved))

    applied = []
    try:
        for relative in files:
            replace_file(staged / relative, theme_dir / relative)
            applied.append(relative)
        marker = backup / "revision"
        marker.write_text(revision + "\n", encoding="ascii")
        os.replace(str(marker), str(last_deployed))
    except Exception:
        for relative in reversed(applied):
            saved = backup / relative
            destination = theme_dir / relative
            if saved.is_file():
                replace_file(saved, destination)
            else:
                destination.unlink()
        raise


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--apply", action="store_true", help="Write to the live theme directory")
    parser.add_argument("--skip-revision", help="Leave the initial main commit in place")
    parser.add_argument("--only-revision", help="Apply only the specified main commit")
    args = parser.parse_args()

    home = Path.home()
    theme_dir = home / "www" / "kkm.kg" / THEME
    if not (theme_dir / "style.css").is_file() or theme_dir.resolve() != theme_dir:
        raise ValueError("Existing KKM theme directory not found")

    state = home / ".kkm-deploy"
    state.mkdir(mode=0o700, exist_ok=True)
    last_deployed = state / "last-deployed"

    with (state / "deploy.lock").open("a") as lock:
        fcntl.flock(lock, fcntl.LOCK_EX | fcntl.LOCK_NB)
        revision = approved_commit()
        if not revision:
            print("Waiting for a successful CI run on the current main commit")
            return
        if args.only_revision and revision != args.only_revision:
            print("Waiting for the requested revision: " + args.only_revision)
            return
        if revision == args.skip_revision:
            print("Initial revision skipped: " + revision)
            return
        if args.apply and last_deployed.is_file() and last_deployed.read_text().strip() == revision:
            return

        with tempfile.TemporaryDirectory(prefix="release-", dir=str(state)) as work:
            work = Path(work)
            archive = work / "source.tar.gz"
            staged = work / "theme"
            with github_request(REPOSITORY + "/tarball/" + revision) as response, archive.open("wb") as target:
                shutil.copyfileobj(response, target)
            stage_theme(archive, staged)
            if args.apply:
                backup = Path(tempfile.mkdtemp(prefix="backup-", dir=str(state)))
                apply_theme(staged, theme_dir, backup, revision, last_deployed)
                print("Deployed " + revision)
            else:
                print("Verified " + revision + " without modifying the site")


if __name__ == "__main__":
    main()
