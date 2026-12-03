"""Images of theory items that are missing on the site (the same loss as find_lost_figures.py, for theory_items).
Writes tools/legacy2010/lost_theory_figures.json: {theory legacy id: [file under media/, ...]}.
usage: python3 tools/legacy2010/find_lost_theory_figures.py"""
import sys, re, os, json
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
sys.path.insert(0, os.path.join(ROOT, 'tools'))
from gsa import read_records, decode_val

def vals(s):
    out, i = [], 0
    while i < len(s):
        ch = s[i]
        if ch == "'":
            j, buf = i + 1, []
            while True:
                c = s[j]
                if c == '\\': buf.append({'n': '\n', 'r': '\r', 't': '\t', '0': '\0'}.get(s[j+1], s[j+1])); j += 2
                elif c == "'" and s[j+1:j+2] == "'": buf.append("'"); j += 2
                elif c == "'": break
                else: buf.append(c); j += 1
            out.append(''.join(buf)); i = j + 1
        elif ch in ', \n': i += 1
        else:
            m = re.match(r"[^,]+", s[i:]); t = m.group(0).strip(); i += m.end()
            out.append(None if t == 'NULL' else (int(t) if re.fullmatch(r'-?\d+', t) else t))
    return out


stmts = re.split(r"\);\n(?=INSERT|$)", open(os.path.join(ROOT, 'db/seed.sql'), encoding='utf-8').read())
stmts += [s.rstrip(';').rstrip(')') for s in json.load(open(os.path.join(ROOT, 'db/import_2010.json'), encoding='utf-8'))['statements']]
T = {}
for st in stmts:
    m = re.match(r"\s*INSERT INTO theory_items \(([^)]*)\) VALUES \((.*)", st, re.S)
    if not m: continue
    body = m.group(2)
    if body.endswith(');'): body = body[:-2]
    r = dict(zip(m.group(1).split(', '), vals(body)))
    T[r['legacy_id']] = r

G = {}
for root, _, fs in os.walk(os.path.join(ROOT, 'Graphics')):
    for f in fs:
        G.setdefault(f.lower(), os.path.relpath(os.path.join(root, f), os.path.join(ROOT, 'Graphics')).replace(os.sep, '/'))
def find_name(n):
    n = (n or '').strip().lstrip('/')
    for ext in ('', '.gif', '.jpg', '.png'):
        if (n + ext).lower() in G and not n.lower().endswith('.bmp'): return G[(n + ext).lower()]
    return None
ICONS = {'intersol.gif', 'search.gif', 'book01.gif', 'note05.gif', '309a.gif'}

_, recs, _, _ = read_records(os.path.join(ROOT, 'tools/legacy2010/units45-2010.gsa'))
D = {r: v for r, v in recs}
def obj(o):
    v = D.get('^JustAskooObjectD("%s")' % o)
    return None if v is None else decode_val(v)
def image_of(oid):
    """(file, how) for an image reference *I<oid>*."""
    o = obj(oid)
    if o is not None and len(o) > 7 and o[7] == '3':
        fn = o[2] or o[4]
        if (fn or '').lower() in ICONS:
            sib = obj(oid[1:])   # example / note icon: the site shows the sibling text object in place
            if isinstance(sib, list) and len(sib) > 7 and sib[7] == '1' and (sib[0] or '').strip():
                return None, 'icon'
            fn = o[4] if len(o) > 4 and o[4] and o[4].lower() not in ICONS | {'absx.gif'} else ''
        return (find_name(fn), 'object') if fn else (None, 'icon')
    for cand in (oid[1:], oid[2:] if oid[1:2] == 'G' else None, 'Q' + oid[1:]):
        if cand and find_name(cand): return find_name(cand), 'name'
    return None, 'none'

out, nofile = {}, set()
for lid, r in T.items():
    o = obj(lid)
    if o is None: continue
    text = o[0] or ''
    for sid in re.findall(r'\*I(S9[A-Za-z0-9_]+)\*', text):   # examples / notes shown in place: their images too
        so = obj(sid)
        if isinstance(so, list) and len(so) > 7 and so[7] == '1': text += ' ' + (so[0] or '')
    site = (r.get('body_html') or '').lower()
    for oid in re.findall(r'\*(I[A-Za-z0-9_./-]+)\*', text):
        f, how = image_of(oid)
        if how == 'icon': continue
        if not f: nofile.add(oid); continue
        if f.rsplit('/', 1)[-1].lower() in ICONS: continue
        if re.search(r'/media/(?:[^"/]+/)*' + re.escape(f.rsplit('/', 1)[-1].lower()) + '"', site): continue
        if f not in out.setdefault(lid, []): out[lid].append(f)
out = {k: v for k, v in out.items() if v}
json.dump(out, open(os.path.join(ROOT, 'tools/legacy2010/lost_theory_figures.json'), 'w'), indent=0, sort_keys=True)
print('theory items on site', len(T), '| with lost images', len(out), '| images', sum(len(v) for v in out.values()))
print('refs without file', len(nofile), sorted(nofile)[:20])
print(list(out.items())[:12])
