#!/usr/bin/env python3
"""Check the links in docs/ and README.md.

Every relative link must point to a file that exists, and every #anchor to a
heading in that file (GitHub's anchor rules). Links inside code are ignored.
A link starting with / inside docs/ (used by docs/_sidebar.md for the docs
website) is read from the docs/ folder. Every docs page must be listed in
docs/_sidebar.md, except README.md and WRITING.md.
Run from the repository root:  python3 .github/scripts/check-docs-links.py
Exits with 1 when a link is broken.
"""
import os
import re
import sys

ROOT = os.path.abspath(os.path.join(os.path.dirname(__file__), '..', '..'))
DOCS = os.path.join(ROOT, 'docs')


def slug(heading):
    """GitHub's anchor for a heading."""
    text = re.sub(r'<[^>]+>', '', heading.strip().lower()).replace('`', '')
    text = ''.join(ch for ch in text if ch.isalnum() or ch in '-_ ')
    return text.replace(' ', '-')


def strip_blocks(text):
    """Remove fenced code blocks (their lines are not headings or links)."""
    return re.sub(r'```.*?```', '', text, flags=re.S)


def main():
    files = [os.path.join(ROOT, 'README.md')]
    for folder, _, names in os.walk(os.path.join(ROOT, 'docs')):
        files += [os.path.join(folder, n) for n in names if n.endswith('.md')]

    anchors, bodies = {}, {}
    for path in files:
        body = strip_blocks(open(path, encoding='utf-8').read())
        # Links are read without inline code, so `[x](y)` examples are skipped.
        bodies[path] = re.sub(r'`[^`\n]*`', '', body)
        seen, found = {}, set()
        for match in re.finditer(r'^#{1,6}\s+(.*?)\s*#*\s*$', body, re.M):
            base = slug(match.group(1))
            count = seen.get(base, 0)
            found.add(base if count == 0 else '%s-%d' % (base, count))
            seen[base] = count + 1
        anchors[path] = found

    problems = 0
    for path, body in bodies.items():
        for match in re.finditer(r'\]\(([^)\s]+)\)', body):
            url = match.group(1)
            if re.match(r'[a-z]+:', url):
                continue
            target, _, fragment = url.partition('#')
            if target.startswith('/') and path.startswith(DOCS):
                full = os.path.normpath(os.path.join(DOCS, target.lstrip('/')))
            elif target:
                full = os.path.normpath(os.path.join(os.path.dirname(path), target))
            else:
                full = path
            where = os.path.relpath(path, ROOT)
            if not os.path.exists(full):
                print('missing file: %s -> %s' % (where, url))
                problems += 1
            elif fragment and full in anchors and fragment not in anchors[full]:
                print('missing anchor: %s -> %s' % (where, url))
                problems += 1

    sidebar = os.path.join(DOCS, '_sidebar.md')
    if os.path.exists(sidebar):
        listed = set(re.findall(r'\]\(/([^)#]+)\)', bodies[sidebar]))
        for path in files:
            name = os.path.relpath(path, DOCS)
            if path.startswith(DOCS) and name not in listed and name not in ('README.md', 'WRITING.md', '_sidebar.md'):
                print('not in docs/_sidebar.md: docs/%s' % name)
                problems += 1

    print('%d files checked, %d problems' % (len(files), problems))
    return 1 if problems else 0


if __name__ == '__main__':
    sys.exit(main())
