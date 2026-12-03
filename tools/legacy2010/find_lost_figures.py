"""Images that the import lost: the legacy texts point to *I<name>* but the site text has no <img> for it, because
the file exists in Graphics/ only with other letter case (export_seed.py ran on a case-sensitive file system).
Writes tools/legacy2010/lost_figures.json: {question id: [[part_no, 'q'|'hint'|'step', seq, file], ...]}.
usage: python3 tools/legacy2010/find_lost_figures.py"""
import sys, re, os, json
ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
sys.path.insert(0, os.path.join(ROOT, 'tools'))
import gsa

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
Q, P, H, S = {}, {}, {}, {}
for st in stmts:
    m = re.match(r"\s*INSERT INTO (questions|question_parts|hints|solution_steps) \(([^)]*)\) VALUES \((.*)", st, re.S)
    if not m: continue
    body = m.group(3)
    if body.endswith(');'): body = body[:-2]
    r = dict(zip(m.group(2).split(', '), vals(body)))
    {'questions': Q, 'question_parts': P, 'hints': H, 'solution_steps': S}[m.group(1)][r['id']] = r
leg = {r['legacy_id']: i for i, r in Q.items() if r.get('legacy_id')}
part_of = {(r['question_id'], int(r['part_no'])): r for r in P.values()}
kids = {}
for tbl, kind in ((H, 'hint'), (S, 'step')):
    for r in tbl.values():
        kids[(r['part_id'], kind, int(r['seq']))] = r

G = {}
for root, _, fs in os.walk(os.path.join(ROOT, 'Graphics')):
    for f in fs:
        G.setdefault(f.lower(), os.path.relpath(os.path.join(root, f), os.path.join(ROOT, 'Graphics')).replace(os.sep, '/'))
def find(r):
    for cand in (r, r[1:] if r.startswith('G') else None, 'Q' + r):
        if not cand: continue
        for ext in ('', '.gif', '.jpg', '.png'):
            k = (cand + ext).lower()
            if k in G and not k.endswith('.bmp'): return G[k]
    return None

_, recs, _, _ = gsa.read_records(os.path.join(ROOT, 'tools/legacy2010/units45-2010.gsa'))
refs, keys, ltext = [], {}, {}
for ref, val in recs:
    m = re.match(r'\^JustAskooQuestionD\("([^"]+)","QuestionParts",(\d+)(?:,"Solutions",1,"(SolutionDirections|SolutionSteps)",(\d+))?\)$', ref)
    if not m or m.group(1) not in leg: continue
    qid, pno = leg[m.group(1)], int(m.group(2))
    kind = 'q' if not m.group(3) else ('hint' if m.group(3) == 'SolutionDirections' else 'step')
    if kind != 'q': keys.setdefault((qid, pno, kind), set()).add(int(m.group(4)))
    if kind != 'q': ltext[(qid, pno, kind, int(m.group(4)))] = val.decode('cp1255', 'replace')
    for r in re.findall(rb'\*I([A-Za-z0-9_./-]+)\*', val):
        refs.append((qid, pno, kind, int(m.group(4) or 0), r.decode()))

ICONS = {'intersol.gif', 'search.gif', 'book01.gif', 'note05.gif', '309a.gif'}
out, skipped, unresolved = {}, [], set()
for qid, pno, kind, k, r in refs:
    f = find(r)
    if not f: unresolved.add(r); continue
    part = part_of.get((qid, pno))
    if not part: skipped.append((qid, pno, kind, k, r, 'no part')); continue
    if kind == 'q':
        row, seq = part, 0
    else:
        ks = sorted(keys[(qid, pno, kind)])
        n_site = sum(1 for (pid, kd, s) in kids if pid == part['id'] and kd == kind)
        if len(ks) == n_site:
            seq = ks.index(k) + 1
        else:   # the site took this question from the 2006 export, the 2010 data was edited: match the step by its words
            import difflib
            heb = lambda t: re.sub(r'[^\u05d0-\u05ea]+', ' ', re.sub(r'<[^>]+>|\*[A-Za-z0-9_./-]+\*', ' ', t)).strip()
            want = heb(ltext[(qid, pno, kind, k)])
            cands = [(difflib.SequenceMatcher(None, want, heb(r2.get('body_html') or '')).ratio(), s2)
                     for (pid, kd, s2), r2 in kids.items() if pid == part['id'] and kd == kind]
            best = max(cands) if cands else (0, 0)
            if not want or best[0] < 0.6:
                skipped.append((qid, pno, kind, k, r, 'count %d/%d, best match %.2f' % (len(ks), n_site, best[0]))); continue
            seq = best[1]
        row = kids[(part['id'], kind, seq)]
    if f.rsplit('/', 1)[-1].lower() in ICONS: continue   # legacy buttons (search.gif ...), left out on purpose
    text = (row.get('body_html') or '').lower()
    name = f.rsplit('/', 1)[-1].lower()
    if re.search(r'/media/(?:[^"/]+/)?' + re.escape(name) + '"', text): continue   # already on the site (any folder)
    e = [pno, kind, seq, f]
    if e not in out.setdefault(qid, []): out[qid].append(e)
json.dump({str(k): v for k, v in sorted(out.items())}, open(os.path.join(ROOT, 'tools/legacy2010/lost_figures.json'), 'w'), indent=0)
print('questions', len(out), 'images', sum(len(v) for v in out.values()), 'files', len({e[3] for v in out.values() for e in v}))
print('skipped', len(skipped), skipped[:15])
print('unresolved refs (no file)', len(unresolved), sorted(unresolved)[:30])
print('by kind', {k: sum(1 for v in out.values() for e in v if e[1] == k) for k in ('q', 'hint', 'step')})
print('multi-part questions', sorted({q for q, v in out.items() if any(e[0] > 1 for e in v)})[:30])
