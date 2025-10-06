import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
EXTS = ['.html', '.css']

html_comment_re = re.compile(r'<!--([\s\S]*?)-->', re.MULTILINE)
css_comment_re = re.compile(r'/\*([\s\S]*?)\*/', re.MULTILINE)
js_line_comment_re = re.compile(r'//.*?$', re.MULTILINE)

script_tag_re = re.compile(r'(<script[^>]*>)([\s\S]*?)(</script>)', re.IGNORECASE)
style_tag_re = re.compile(r'(<style[^>]*>)([\s\S]*?)(</style>)', re.IGNORECASE)

modified_files = []
errors = []

def strip_css_comments(text):
    return css_comment_re.sub('', text)

def strip_js_comments(text):
    # remove block comments first
    text = css_comment_re.sub('', text)
    # remove line comments
    text = js_line_comment_re.sub('', text)
    return text

for p in ROOT.rglob('*'):
    if p.suffix.lower() in EXTS and p.is_file():
        try:
            s = p.read_text(encoding='utf-8')
        except Exception:
            try:
                s = p.read_text(encoding='latin-1')
            except Exception as e:
                errors.append((str(p), str(e)))
                continue

        orig = s

        if p.suffix.lower() == '.css':
            s = strip_css_comments(s)
        elif p.suffix.lower() == '.html':
            # First, strip HTML comments
            s = html_comment_re.sub('', s)
            # Then strip comments inside <style> blocks
            def style_replacer(m):
                start, body, end = m.group(1), m.group(2), m.group(3)
                body2 = strip_css_comments(body)
                return start + body2 + end
            s = style_tag_re.sub(style_replacer, s)
            # Then strip comments inside <script> blocks (JS comments)
            def script_replacer(m):
                start, body, end = m.group(1), m.group(2), m.group(3)
                body2 = strip_js_comments(body)
                return start + body2 + end
            s = script_tag_re.sub(script_replacer, s)

        if s != orig:
            bak = p.with_suffix(p.suffix + '.bak')
            try:
                bak.write_text(orig, encoding='utf-8')
            except Exception:
                try:
                    bak.write_text(orig, encoding='latin-1')
                except Exception as e:
                    errors.append((str(p), 'backup failed: '+str(e)))
                    continue
            try:
                p.write_text(s, encoding='utf-8')
            except Exception:
                try:
                    p.write_text(s, encoding='latin-1')
                except Exception as e:
                    errors.append((str(p), 'write failed: '+str(e)))
                    continue
            modified_files.append(str(p))

print('Processed root:', ROOT)
print('Files modified:', len(modified_files))
for f in modified_files:
    print(' -', f)
if errors:
    print('\nErrors:')
    for e in errors:
        print(' -', e[0], e[1])
else:
    print('No errors')
