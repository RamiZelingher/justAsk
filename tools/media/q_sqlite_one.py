"""Small SQLite with one question (all languages) for question_pdf.py, read from db/seed.sql + db/import_*.json,
with the drawings of inc/figures.php added.   usage: python3 tools/media/q_sqlite_one.py 290 out.db"""
import re, sys, json, sqlite3, os, glob
QID = int(sys.argv[1]); OUT = sys.argv[2]
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
def _figs():
    """QUESTION_FIGURES of inc/figures.php as {qid: [(part_no, kind, seq, file), ...]}."""
    src = open(os.path.join(ROOT, 'inc/figures.php'), encoding='utf-8').read()
    return {int(q): [(int(p), k, int(n), f) for p, k, n, f in re.findall(r"\[(\d+), '(\w+)', (\d+), '([^']+)'\]", body)]
            for q, body in re.findall(r"^    (\d+) => \[(\[.*\])\],$", src, re.M)}
FIG = _figs()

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

seed = open(os.path.join(ROOT, 'db/seed.sql'), encoding='utf-8').read()
stmts = re.split(r"\);\n(?=INSERT|$)", seed)
# questions 642-852 (2006-2008 exams) are in db/import_2010.json
stmts += [x.rstrip(';').rstrip(')') for x in json.load(open(os.path.join(ROOT, 'db/import_2010.json'), encoding='utf-8'))['statements']]
rows = {}
for st in stmts:
    m = re.match(r"\s*INSERT INTO (\w+) \(([^)]*)\) VALUES \((.*)", st, re.S)
    if not m: continue
    rows.setdefault(m.group(1), []).append((m.group(2).split(', '), m.group(3)))
def table(name, keep):
    res = []
    for cols, body in rows.get(name, []):
        head = body[:40]
        if not keep(head): continue
        res.append(dict(zip(cols, vals(body.rstrip(';').rstrip(')') if body.endswith(');') else body))))
    return res
q = [r for r in table('questions', lambda h: h.startswith('%d,' % QID))]
ex = table('exams', lambda h: h.startswith('%s,' % q[0]['exam_id']))
qs = table('question_subjects', lambda h: h.startswith('%d,' % QID))
sid = qs[0]['subject_id']
sn = table('subject_names', lambda h: h.startswith('%d,' % sid))
parts = table('question_parts', lambda h: re.match(r'\d+, %d,' % QID, h))
pids = {p['id'] for p in parts}
hints = table('hints', lambda h: re.match(r'\d+, (%s),' % '|'.join(map(str, pids)), h))
steps = table('solution_steps', lambda h: re.match(r'\d+, (%s),' % '|'.join(map(str, pids)), h))
ids = {'part': pids, 'hint': {h['id'] for h in hints}, 'step': {s['id'] for s in steps}}
tr = [t for t in table('translations', lambda h: h.startswith("'part'") or h.startswith("'hint'") or h.startswith("'step'"))
      if t['entity_id'] in ids[t['entity']]]
# Arabic / later English: statements matched by legacy id
leg = q[0]['legacy_id']
seq_of = {'hint': {h['id']: (h['part_id'], h['seq']) for h in hints}, 'step': {s['id']: (s['part_id'], s['seq']) for s in steps}}
for f in sorted(glob.glob(os.path.join(ROOT, 'db/import_*.json'))):
    for s in json.load(open(f, encoding='utf-8'))['statements']:
        if "legacy_id = '%s'" % leg not in s or not s.startswith('INSERT INTO translations'): continue
        m = re.match(r"INSERT INTO translations \(entity, entity_id, field, lang, html\) SELECT '(\w+)', \w\.id, '(\w+)', '(\w+)', (.*) FROM ", s, re.S)
        ent, field, lang = m.group(1), m.group(2), m.group(3)
        html = vals(m.group(4))[0]
        pn = re.search(r"p\.part_no = '(\d+)'", s); sq = re.search(r"\.seq = '(\d+)'", s)
        part = [p for p in parts if str(p['part_no']) == (pn.group(1) if pn else '1')][0]
        if ent == 'part': eid = part['id']
        else: eid = [i for i, (pp, se) in seq_of[ent].items() if pp == part['id'] and str(se) == sq.group(1)][0]
        tr = [t for t in tr if not (t['entity'] == ent and t['entity_id'] == eid and t['field'] == field and t['lang'] == lang)]
        tr.append(dict(entity=ent, entity_id=eid, field=field, lang=lang, html=html))
# drawings (same rule as inc/figures.php)
if QID in FIG:
    def html_img(f):
        return '<img class="fig qfig" src="/media/%s" alt=""%s>' % (f, ' style="width:300px"' if f.startswith('lessons/') else '')
    def put(h, f):
        if not h or re.search(r'/media/(?:[^"/]+/)*' + re.escape(f.rsplit('/', 1)[-1]) + '"', h, re.I): return h
        o, n = re.subn(r'<td align="left">\s*</td>', '<td align="left">' + html_img(f) + '</td>', h, count=1)
        return o if n else h + '<br/>' + html_img(f)
    rows = {('q', p['part_no'], 0): ('part', p) for p in parts}
    pno = {p['id']: p['part_no'] for p in parts}
    rows.update({('hint', pno[x['part_id']], int(x['seq'])): ('hint', x) for x in hints})
    rows.update({('step', pno[x['part_id']], int(x['seq'])): ('step', x) for x in steps})
    for p_no, kind, seq, f in FIG[QID]:
        hit = rows.get((kind, int(p_no), seq))
        if not hit: continue
        ent, row = hit
        row['body_html'] = put(row['body_html'], f)
        for t in tr:
            if t['entity'] == ent and t['entity_id'] == row['id'] and t['field'] == 'body':
                t['html'] = put(t['html'], f)
if os.path.exists(OUT): os.remove(OUT)
c = sqlite3.connect(OUT)
for name, rs in [('questions', q), ('exams', ex), ('question_subjects', qs), ('subject_names', sn), ('question_parts', parts),
                 ('hints', hints), ('solution_steps', steps), ('translations', tr)]:
    cols = list(rs[0].keys()) if rs else []
    if name == 'translations': cols = ['entity', 'entity_id', 'field', 'lang', 'html']
    if not cols: cols = {'hints': ['id', 'part_id', 'seq', 'body_html'], 'solution_steps': ['id', 'part_id', 'seq', 'body_html', 'math_html'],
                         'question_subjects': ['question_id', 'subject_id', 'position'], 'subject_names': ['subject_id', 'lang', 'name']}.get(name, ['id'])
    c.execute('CREATE TABLE %s (%s)' % (name, ', '.join(cols)))
    c.executemany('INSERT INTO %s VALUES (%s)' % (name, ','.join('?' * len(cols))), [[r.get(k) for k in cols] for r in rs])
c.commit()
print({n: c.execute('SELECT COUNT(*) FROM ' + n).fetchone()[0] for n in ('question_parts', 'hints', 'solution_steps', 'translations')},
      sorted({r[0] for r in c.execute('SELECT lang FROM translations')}))
