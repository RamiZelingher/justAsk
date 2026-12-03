<?php
// Drawings that the import lost. The legacy texts point to images (*IQtr1003*) whose files exist in Graphics/ with
// other letter case (QTR1003.gif) or with a "-" in the name; the export (tools/export_seed.py, run on a case-sensitive
// file system) did not find them and left the place empty. Restored 3 Dec 2026 for 83 questions (211 places):
// the list is built by tools/legacy2010/find_lost_figures.py (-> lost_figures.json) and the files were copied from
// Graphics/ to media/. Question 290 uses a new drawing (media/lessons/q290).
// Not restored: 5 images of steps that the 2006 version of questions 553, 573, 584 and 623 does not have.
//
// QUESTION_FIGURES: question id => [[part_no, 'q' | 'hint' | 'step', seq, image under media/], ...]
// ('q' = the text of the part; seq = hints.seq / solution_steps.seq in that part).
// REMOVED_FIGURES: images put in earlier that are replaced (taken out of every text).
// apply_question_figures() puts each image in the empty left cell of the text's layout table, or else at the end,
// in Hebrew and in every translation (translations: entity part / hint / step, field body).
// Idempotent: a text that already shows the image is left as it is. Run by install.php and admin/figures.php.

const QUESTION_FIGURES = [
    8 => [[1, 'q', 0, 'QTR1003.gif'], [1, 'hint', 1, 'Qtr1003-1.gif'], [1, 'step', 1, 'Qtr1003-1.gif'], [1, 'step', 2, 'Qtr1003-2.gif'], [1, 'step', 5, 'Qtr1003-5.gif']],
    11 => [[1, 'step', 2, 'Qtr1009_1.gif']],
    17 => [[1, 'step', 8, 'SQAL002_7.gif'], [1, 'step', 19, 'SQAL002_17.gif']],
    22 => [[1, 'step', 1, 'QTR002.gif']],
    23 => [[1, 'step', 1, 'Qtr023_1.gif']],
    39 => [[1, 'q', 0, 'QTR1004.gif'], [1, 'step', 1, 'Qtr1004_1.gif'], [1, 'step', 3, 'Qtr1004_3.gif'], [1, 'step', 7, 'Qtr1004_7.gif']],
    42 => [[1, 'q', 0, 'QTR1010.gif'], [1, 'step', 1, 'QTR1010.gif'], [1, 'step', 4, 'Qtr1010_9A.gif'], [1, 'step', 6, 'Qtr1010_8.gif']],
    47 => [[1, 'step', 7, 'Qal003_7M.gif'], [1, 'step', 9, 'Qal003_9M.gif']],
    54 => [[1, 'q', 0, 'QTR013.gif'], [1, 'hint', 1, 'QTR013_1.gif'], [1, 'hint', 3, 'QTR013_9.gif'], [1, 'step', 1, 'QTR013_1.gif'], [1, 'step', 2, 'QTR013_2.gif'], [1, 'step', 8, 'QTR013_9.gif']],
    56 => [[1, 'hint', 1, 'Qag006_sg1.gif']],
    62 => [[1, 'q', 0, 'GQKO003.gif']],
    69 => [[1, 'q', 0, 'QIT1004.gif'], [1, 'step', 1, 'QIT1004.gif']],
    70 => [[1, 'q', 0, 'QTR1005.gif'], [1, 'hint', 1, 'Qtr1005_1.gif'], [1, 'step', 1, 'Qtr1005_1.gif'], [1, 'step', 4, 'Qtr1005_4.gif']],
    73 => [[1, 'q', 0, 'QTR1011.gif'], [1, 'step', 1, 'QTR1011.gif'], [1, 'step', 5, 'QTR1011_5.gif']],
    79 => [[1, 'step', 9, 'SQAL004_11.gif']],
    84 => [[1, 'step', 1, 'Qtr004.gif']],
    85 => [[1, 'q', 0, 'QTR014.gif'], [1, 'hint', 2, 'Qtr014_10.gif'], [1, 'step', 1, 'QTR014.gif'], [1, 'step', 2, 'Qtr014_2.gif'], [1, 'step', 5, 'Qtr014_10.gif']],
    88 => [[1, 'step', 4, 'Qsg007_1N.gif']],
    98 => [[1, 'step', 11, 'Qdi1012.gif']],
    101 => [[1, 'step', 1, 'QTR1006_1.gif']],
    116 => [[1, 'q', 0, 'QTR015.gif'], [1, 'hint', 1, 'QTR015_2.gif'], [1, 'step', 1, 'QTR015.gif'], [1, 'step', 3, 'Qtr015_3.gif'], [1, 'step', 4, 'QTR015_4.gif']],
    132 => [[1, 'q', 0, 'QTR1007.gif']],
    135 => [[1, 'q', 0, 'QTR1012.gif'], [1, 'hint', 1, 'QTR1012.gif'], [1, 'step', 1, 'Qtr1012_1.gif'], [1, 'step', 5, 'QTR1012_5.gif'], [1, 'step', 6, 'QTR1012_6.gif'], [1, 'step', 9, 'QTR1012_9.gif']],
    140 => [[1, 'step', 7, 'SQAL006_7.gif'], [1, 'step', 9, 'SQAL006_9.gif'], [1, 'step', 11, 'SQAL006_11.gif']],
    147 => [[1, 'q', 0, 'QTR016.gif'], [1, 'hint', 2, 'QTR016.gif'], [1, 'step', 1, 'QTR016.gif'], [1, 'step', 6, 'Qtr016_6.gif'], [1, 'step', 8, 'Qtr016_8.gif']],
    162 => [[1, 'q', 0, 'Qit1009.gif'], [1, 'hint', 2, 'Qit1009_5.gif'], [1, 'step', 5, 'Qit1009_5.gif']],
    163 => [[1, 'hint', 1, 'Qtr1013_3.gif'], [1, 'step', 2, 'Qtr1013_3.gif']],
    166 => [[1, 'q', 0, 'QTR1014.gif'], [1, 'hint', 2, 'Qtr1014_SG1.gif'], [1, 'step', 1, 'Qtr1014_1.gif'], [1, 'step', 2, 'Qtr1014_2.gif']],
    170 => [[1, 'step', 2, 'Qge007_2.gif']],
    171 => [[1, 'step', 9, 'SQAL007_12.gif']],
    177 => [[1, 'step', 1, 'Qtr007_1.gif']],
    178 => [[1, 'hint', 1, 'Qtr017_1.gif'], [1, 'step', 1, 'Qtr017_2.gif'], [1, 'step', 2, 'Qtr017_1.gif']],
    179 => [[1, 'hint', 1, 'GQAG013.gif'], [1, 'step', 1, 'GQAG013.gif']],
    193 => [[1, 'q', 0, 'Qit1010.gif'], [1, 'hint', 3, 'Qit1010_5.gif'], [1, 'step', 5, 'Qit1010_5.gif']],
    194 => [[1, 'q', 0, 'QTR1015.gif'], [1, 'step', 1, 'Qtr1015_1.gif'], [1, 'step', 2, 'Qtr1015_2.gif']],
    197 => [[1, 'q', 0, 'QTR1016.gif'], [1, 'step', 1, 'Qtr1016-1.gif']],
    208 => [[1, 'step', 1, 'QTR008_1.gif']],
    209 => [[1, 'q', 0, 'QTR018.gif'], [1, 'hint', 1, 'QTR018_4.gif'], [1, 'step', 1, 'QTR018.gif'], [1, 'step', 5, 'QTR018_4.gif'], [1, 'step', 12, 'QTR018_11.gif'], [1, 'step', 12, 'QTR018_4.gif']],
    217 => [[1, 'hint', 3, 'qPL004_10A.gif'], [1, 'step', 10, 'qPL004_10A.gif']],
    225 => [[1, 'step', 1, 'QTR1026_1.gif'], [1, 'step', 2, 'QTR1026_2.gif'], [1, 'step', 4, 'QTR1026_4.gif']],
    240 => [[1, 'q', 0, 'QTR019.gif'], [1, 'hint', 1, 'Qtr019_2.gif'], [1, 'step', 1, 'Qtr019_1.gif'], [1, 'step', 4, 'Qtr019_2.gif'], [1, 'step', 9, 'Qtr019_10.gif']],
    251 => [[1, 'step', 8, 'SQAL1007_8.gif'], [1, 'step', 10, 'SQAL1007_10.gif']],
    255 => [[1, 'hint', 1, 'Qit1012-1.gif']],
    256 => [[1, 'q', 0, 'Qtr1018.gif'], [1, 'hint', 1, 'QTR1018_SG1.gif'], [1, 'step', 9, 'QTR1018_9.gif']],
    269 => [[1, 'hint', 3, 'Qit014_3.gif']],
    271 => [[1, 'q', 0, 'QTR020.gif'], [1, 'hint', 1, 'QTR020_1A.gif'], [1, 'step', 1, 'QTR020_1A.gif'], [1, 'step', 6, 'QTR020_5.gif']],
    286 => [[1, 'q', 0, 'QTR1020.gif'], [1, 'hint', 1, 'Qtr1020_1.gif'], [1, 'step', 1, 'Qtr1020_1.gif'], [1, 'step', 4, 'Qtr1020_4.gif']],
    290 => [[1, 'q', 0, 'lessons/q290/triangle.png'], [1, 'hint', 1, 'lessons/q290/triangle.png'], [1, 'step', 1, 'lessons/q290/triangle.png'], [1, 'step', 3, 'QTR1021_4.gif']],
    302 => [[1, 'step', 1, 'QTR024.gif'], [1, 'step', 3, 'QTR024_3.gif']],
    303 => [[1, 'step', 12, 'GQAG022_12.gif']],
    318 => [[1, 'q', 0, 'Qtr1022.gif'], [1, 'hint', 1, 'Qtr1022_1.gif'], [1, 'step', 1, 'Qtr1022_1.gif'], [1, 'step', 4, 'Qtr1022_6.gif'], [1, 'step', 6, 'Qtr1022-6.gif'], [1, 'step', 7, 'Qtr1022_6.gif']],
    331 => [[1, 'step', 1, 'Qtr028_1.gif']],
    332 => [[1, 'q', 0, 'QTR029.gif'], [1, 'hint', 1, 'Qtr029_1.gif'], [1, 'hint', 2, 'Qtr029_7.gif'], [1, 'step', 1, 'Qtr029_1.gif'], [1, 'step', 7, 'Qtr029_7.gif']],
    347 => [[1, 'q', 0, 'GQIT1016.gif'], [1, 'hint', 3, 'QIT1016_9.gif'], [1, 'step', 5, 'QIT1016_9.gif']],
    348 => [[1, 'q', 0, 'QTR1024.gif'], [1, 'hint', 1, 'Qtr1024_2A.gif'], [1, 'step', 1, 'Qtr1024_1A.gif'], [1, 'step', 2, 'Qtr1024_2A.gif'], [1, 'step', 7, 'Qtr1024_7.gif'], [1, 'step', 11, 'Qtr1024_11.gif']],
    351 => [[1, 'q', 0, 'QTR1025.gif'], [1, 'step', 3, 'QTR1025_3.gif'], [1, 'step', 5, 'Qtr1025_5.gif']],
    362 => [[1, 'step', 12, 'Qtr021_12A.gif']],
    363 => [[1, 'q', 0, 'QTR022.gif'], [1, 'hint', 1, 'QTR022_3.gif'], [1, 'step', 1, 'QTR022.gif'], [1, 'step', 3, 'QTR022_3.gif']],
    376 => [[1, 'step', 11, 'DI1100_2.gif'], [1, 'step', 15, 'DI1100_1.gif']],
    379 => [[1, 'q', 0, 'Tr1100.gif'], [1, 'step', 1, 'Tr1100_1.gif'], [1, 'step', 3, 'TR1100_2.gif'], [1, 'step', 4, 'TR1100_3.gif']],
    382 => [[1, 'q', 0, 'Tr1102.gif'], [1, 'step', 1, 'Tr1102.gif'], [1, 'step', 6, 'Tr1102_1.gif'], [1, 'step', 7, 'Tr1102_2.gif']],
    394 => [[1, 'q', 0, 'Tr103.gif']],
    410 => [[1, 'q', 0, 'Tr1101.gif'], [1, 'step', 1, 'QTr1101_1.gif']],
    425 => [[1, 'q', 0, 'TR102.gif'], [1, 'step', 1, 'Qtr102_1.gif']],
    440 => [[1, 'q', 0, 'QTR1104.gif'], [1, 'step', 1, 'QTR1104_1.gif']],
    443 => [[1, 'q', 0, 'QTR1105.gif'], [1, 'step', 1, 'QTR1105_1.gif']],
    453 => [[1, 'step', 1, 'QTR104.gif']],
    454 => [[1, 'q', 0, 'QTR105_1.gif'], [1, 'step', 1, 'QTR105.gif'], [1, 'step', 6, 'QTR105_6.gif'], [1, 'step', 18, 'QTR105_18.gif']],
    470 => [[1, 'q', 0, 'QTR1106.gif'], [1, 'step', 1, 'QTR1106.gif']],
    473 => [[1, 'q', 0, 'QTR1107.gif'], [1, 'step', 1, 'QTR1107_1.gif'], [1, 'step', 5, 'QTR1107_5.gif']],
    485 => [[1, 'q', 0, 'QTR107.gif'], [1, 'step', 1, 'QTR107_1.gif'], [1, 'step', 4, 'QTR107_4.gif'], [1, 'step', 15, 'QTR107_15.gif']],
    504 => [[1, 'q', 0, 'Qtr1109.gif'], [1, 'step', 1, 'Qtr1109.gif'], [1, 'step', 13, 'QTR1109B.gif']],
    509 => [[1, 'step', 8, 'QAL102_8.gif']],
    520 => [[1, 'step', 5, 'QSG109B.gif'], [1, 'step', 8, 'QSG109C.gif']],
    529 => [[1, 'step', 1, '2005/QD2004SA05_1.gif']],
    532 => [[1, 'step', 3, '2005/ARCMC.gif']],
    542 => [[1, 'q', 0, 'Q3-05.gif'], [1, 'step', 1, 'Q3-05.gif']],
    548 => [[1, 'step', 7, '2005/QG2004SA06_7.gif']],
    572 => [[1, 'step', 12, '2005/g2004sb05_11.jpg'], [1, 'step', 13, '2005/G2004SB05_13.gif'], [1, 'step', 19, '2005/QG2004SB05_19.gif']],
    603 => [[1, 'step', 5, '2005/qd2005sa05_1.jpg']],
    619 => [[1, 'step', 8, 'G2005SA04.gif']],
    620 => [[1, 'step', 10, '2005/qg2005sa05.jpg']],
    784 => [[1, 'q', 0, '2007/F2007SC05_Q.gif']],
];

// Theory items (tools/legacy2010/find_lost_theory_figures.py, 3 Dec 2026): legacy id => images. Only one was lost:
// the drawing of the example in S9TVE030 (its image record is missing in the legacy database; the file exists).
// Put in the empty centred block of the text (<div align="center"></div>), or else at the end.
const THEORY_FIGURES = [
    'S9TVE030' => ['Vs9tve030_x.gif'],
];

const REMOVED_FIGURES = ['lessons/q542/graph.png'];   // 3 Dec 2026: the original exam drawing Q3-05.gif was found

function figure_html($file) {
    $w = strpos($file, 'lessons/') === 0 ? ' style="width:300px"' : '';   // new drawings are large PNGs
    return '<img class="fig qfig" src="/media/' . $file . '" alt=""' . $w . '>';
}

/** The HTML with the figure added, or the same HTML when the figure is already there (in any media folder). */
function figure_put($html, $file) {
    if ($html === null || $html === '') return $html;
    $base = basename($file);
    if (preg_match('~/media/(?:[^"/]+/)*' . preg_quote($base, '~') . '"~i', $html)) return $html;
    $img = figure_html($file);
    $n = 0;
    $out = preg_replace('~<td align="left">\s*</td>~', '<td align="left">' . $img . '</td>', $html, 1, $n);
    return $n ? $out : $html . '<br/>' . $img;
}

function figure_remove($html, $file) {
    if ($html === null) return $html;
    return preg_replace('~(?:<br/>)?<img class="fig qfig" src="/media/' . preg_quote($file, '~') . '"[^>]*>~', '', $html);
}

/** Adds every figure in QUESTION_FIGURES and takes out REMOVED_FIGURES. Returns the number of texts changed. */
function apply_question_figures(PDO $pdo) {
    $changed = 0;
    $save = function ($table, $col, $id, $ent, callable $fix) use ($pdo, &$changed) {
        $st = $pdo->prepare("SELECT $col FROM $table WHERE id = ?"); $st->execute([$id]);
        $h = $st->fetchColumn();
        if ($h === false) return;
        $new = $fix($h);
        if ($new !== $h) { $pdo->prepare("UPDATE $table SET $col = ? WHERE id = ?")->execute([$new, $id]); $changed++; }
        $tr = $pdo->prepare("SELECT lang, html FROM translations WHERE entity = ? AND entity_id = ? AND field = 'body'");
        $tr->execute([$ent, $id]);
        foreach ($tr->fetchAll(PDO::FETCH_ASSOC) as $t) {
            $new = $fix($t['html']);
            if ($new !== $t['html']) {
                $pdo->prepare("UPDATE translations SET html = ? WHERE entity = ? AND entity_id = ? AND field = 'body' AND lang = ?")
                    ->execute([$new, $ent, $id, $t['lang']]);
                $changed++;
            }
        }
    };
    $tables = ['q' => ['question_parts', 'part'], 'hint' => ['hints', 'hint'], 'step' => ['solution_steps', 'step']];
    // take out replaced figures
    foreach (REMOVED_FIGURES as $file) {
        foreach ($tables as [$table, $ent]) {
            $st = $pdo->prepare("SELECT id FROM $table WHERE body_html LIKE ?"); $st->execute(['%/media/' . $file . '%']);
            $ids = $st->fetchAll(PDO::FETCH_COLUMN);
            $st = $pdo->prepare("SELECT entity_id FROM translations WHERE entity = ? AND field = 'body' AND html LIKE ?");
            $st->execute([$ent, '%/media/' . $file . '%']);
            foreach (array_unique(array_merge($ids, $st->fetchAll(PDO::FETCH_COLUMN))) as $id) {
                $save($table, 'body_html', $id, $ent, function ($h) use ($file) { return figure_remove($h, $file); });
            }
        }
    }
    foreach (QUESTION_FIGURES as $qid => $list) {
        $byText = [];
        foreach ($list as [$pno, $kind, $seq, $file]) $byText["$pno|$kind|$seq"][] = $file;
        foreach ($byText as $key => $files) {
            [$pno, $kind, $seq] = explode('|', $key);
            $st = $pdo->prepare('SELECT id FROM question_parts WHERE question_id = ? AND part_no = ?');
            $st->execute([$qid, $pno]);
            $pid = $st->fetchColumn();
            if (!$pid) continue;
            [$table, $ent] = $tables[$kind];
            if ($kind === 'q') $id = $pid;
            else {
                $st = $pdo->prepare("SELECT id FROM $table WHERE part_id = ? AND seq = ?"); $st->execute([$pid, $seq]);
                $id = $st->fetchColumn();
            }
            if ($id) $save($table, 'body_html', $id, $ent, function ($h) use ($files) {
                foreach ($files as $f) $h = figure_put($h, $f);
                return $h;
            });
        }
    }
    // theory items
    foreach (THEORY_FIGURES as $lid => $files) {
        $st = $pdo->prepare('SELECT id FROM theory_items WHERE legacy_id = ?'); $st->execute([$lid]);
        $tid = $st->fetchColumn();
        if (!$tid) continue;
        $save('theory_items', 'body_html', $tid, 'theory', function ($h) use ($files) {
            foreach ($files as $f) {
                if ($h === null || $h === '' || preg_match('~/media/(?:[^"/]+/)*' . preg_quote(basename($f), '~') . '"~i', $h)) continue;
                $n = 0;
                $h2 = preg_replace('~<div align="center">\s*</div>~', '<div align="center">' . figure_html($f) . '</div>', $h, 1, $n);
                $h = $n ? $h2 : $h . '<br/>' . figure_html($f);
            }
            return $h;
        });
    }
    return $changed;
}
