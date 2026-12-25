import argparse
import re
from pathlib import Path
from tempfile import NamedTemporaryFile
from zipfile import ZIP_DEFLATED, ZipFile


theme = Path(__file__).resolve().parents[2]
is_installed_theme = theme.parent.name == "themes" and theme.parent.parent.name == "wp-content"
outside = theme.parents[3] if is_installed_theme else theme.parent

header = (theme / "style.css").read_text(encoding="utf-8").split("*/", 1)[0]
version = re.search(r"^Version: ([0-9]+(?:\.[0-9]+){1,2})\s*$", header, re.M)
if version is None:
    raise SystemExit("Missing or invalid Version in style.css.")

parser = argparse.ArgumentParser(description="Package the Frogco theme for WordPress.org.")
parser.add_argument(
    "--output",
    type=Path,
    default=outside / "frogco-release" / f"frogco-wordpress-org-{version[1]}.zip",
)
output = parser.parse_args().output.resolve()
if output.suffix.lower() != ".zip":
    parser.error("--output must be a ZIP file.")
if output.is_relative_to(theme.parent if is_installed_theme else theme):
    parser.error("--output must be outside the installed themes directory.")

commercial_files = ("inc/layout-builder.php", "inc/frontend-hooks.php", "inc/classic-mode.php", "inc/admin-page.php")
leftovers = [name for name in commercial_files if (theme / name).exists()]
leftovers.extend(str(path.relative_to(theme)) for path in theme.rglob("*.zip"))
if leftovers or "Update URI:" in header:
    raise SystemExit("Theme contains files or metadata from another edition: " + ", ".join(leftovers or ["Update URI"]))

paths = [theme / name for name in ("functions.php", "readme.txt", "screenshot.png", "style.css", "theme.json")]
paths.extend(
    path
    for folder, extension in (("parts", "html"), ("patterns", "php"), ("styles", "json"), ("templates", "html"))
    for path in sorted((theme / folder).glob(f"*.{extension}"))
)
if theme / "templates" / "index.html" not in paths:
    raise SystemExit("Missing templates/index.html.")

output.parent.mkdir(parents=True, exist_ok=True)
with NamedTemporaryFile(dir=output.parent, suffix=".tmp", delete=False) as temporary:
    staging = Path(temporary.name)
try:
    with ZipFile(staging, "w", ZIP_DEFLATED) as archive:
        for path in paths:
            archive.write(path, Path("frogco") / path.relative_to(theme))
    staging.replace(output)
finally:
    staging.unlink(missing_ok=True)
print(output)
