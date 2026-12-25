import argparse
import re
from pathlib import Path
from zipfile import ZIP_DEFLATED, ZipFile

release = Path(__file__).resolve().parent
theme = release.parents[1]

parser = argparse.ArgumentParser(description="Build the Frogco WordPress.org edition.")
parser.add_argument("--output", type=Path, default=theme / "dist" / "frogco-wordpress-org.zip")
parser.add_argument("--preview", action="store_true", help="Build a local preview before capturing the screenshot.")
args = parser.parse_args()

style = (theme / "style.css").read_text(encoding="utf-8")
header = style.split("*/", 1)[0] + "*/"
header = re.sub(r"^Update URI:.*\n", "", header, flags=re.M)
header = re.sub(r"^Tested up to:.*$", "Tested up to: 7.0", header, flags=re.M)
header = re.sub(r"^Description:.*$", "Description: A block theme for WordPress with light and dark styles, curated patterns, and layouts you can customize in the Site Editor.", header, flags=re.M)
header = re.sub(r"^Tags:.*$", "Tags: blog, one-column, custom-colors, custom-menu, full-site-editing, block-patterns, style-variations, threaded-comments, translation-ready", header, flags=re.M)

files = {"style.css": header + "\n\n" + (release / "style.css").read_text(encoding="utf-8")}
for name in ("functions.php", "readme.txt", "parts/header.html", "parts/footer.html"):
    files[name] = (release / name).read_bytes()

files["theme.json"] = (theme / "theme.json").read_bytes()
for path in sorted((theme / "styles").glob("*.json")):
    files[path.relative_to(theme).as_posix()] = path.read_bytes()
for path in sorted((theme / "templates").glob("*.html")):
    content = path.read_text(encoding="utf-8")
    content = re.sub(r"^\s*<!-- wp:shortcode -->\[frogco_breadcrumbs\]<!-- /wp:shortcode -->\n", "", content, flags=re.M)
    content = content.replace('"area":"header","tagName":"div"', '"area":"header","tagName":"header"')
    content = content.replace('"area":"footer","tagName":"div"', '"area":"footer","tagName":"footer"')
    if "[frogco_" in content:
        raise ValueError(f"Commercial shortcode in template: {path.name}")
    files[path.relative_to(theme).as_posix()] = content

hero = (theme / "patterns" / "hero.php").read_text(encoding="utf-8")
files["patterns/hero.php"] = hero.replace("frogcotheme/hero", "frogco/hero").replace("Categories: frogcotheme,", "Categories: frogco,")
if not args.preview:
    files["screenshot.png"] = (release / "screenshot.png").read_bytes()

args.output.parent.mkdir(parents=True, exist_ok=True)
with ZipFile(args.output, "w", ZIP_DEFLATED) as archive:
    for name, content in sorted(files.items()):
        archive.writestr(f"frogco/{name}", content)
print(args.output.resolve())
