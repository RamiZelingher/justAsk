#!/bin/bash
# usage: _build_html.sh q1 q2 ...  -> tools/media/pdfhtml2/q<id>_<lang>.html for each PDF that exists in files/
cd "$(dirname "$0")"
for q in "$@"; do
  python3 q_sqlite_one.py $q /tmp/q$q.db >/dev/null || { echo FAIL $q; continue; }
  for L in he en ar; do
    pdf=../../files/q$q.pdf; [ $L != he ] && pdf=../../files/q${q}_$L.pdf
    [ -f $pdf ] || continue
    JUSTASK_SQLITE=/tmp/q$q.db JUSTASK_MEDIA=$PWD/../../media python3 question_pdf.py $q $L >/dev/null && mv q${q}_$L.html pdfhtml2/ || echo FAIL $q $L
  done
done
