"""Return the PDF page count and a flattened outline as JSON."""

import json
import sys

from pypdf import PdfReader


def walk(items):
    for item in items:
        if isinstance(item, list):
            yield from walk(item)
        else:
            yield item


def main() -> None:
    sys.stdout.reconfigure(encoding="utf-8")
    reader = PdfReader(sys.argv[1])
    outline = []
    for item in walk(reader.outline):
        if not hasattr(item, "title"):
            continue
        outline.append(
            {
                "title": item.title,
                "page": reader.get_destination_page_number(item) + 1,
            }
        )
    print(json.dumps({"pages": len(reader.pages), "outline": outline}, ensure_ascii=False))


if __name__ == "__main__":
    main()
