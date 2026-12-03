<?php
// Development area: drawings added to questions (inc/figures.php). Can be run again; texts that already show the drawing are skipped.
require __DIR__ . '/_admin.php';
require dirname(__DIR__) . '/inc/figures.php';
admin_guard();
$msg = $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['go'] ?? '') === '1') {
    if (!csrf_ok()) $err = 'הטופס פג תוקף. נסה שוב.';
    else {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            $n = apply_question_figures($pdo);
            $pdo->commit();
            $msg = sprintf('בוצע: %d טקסטים עודכנו (טקסט שכבר מציג את הציור לא משתנה).', $n);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            $err = 'העדכון נכשל ובוטל. ' . $e->getMessage();
        }
    }
}
admin_header('ציורים לשאלות');
?>
<h1>ציורים לשאלות</h1>
<p class="lead">ציורים שאבדו בייבוא מהמאגר הישן (שמות הקבצים נכתבו שם באותיות קטנות/גדולות אחרות) – 83 שאלות. כל ציור חוזר למקומו: בטקסט השאלה, ברמז ובשלב הפתרון שבו הופיע, בעברית ובכל התרגומים. הרשימה בקובץ <code>inc/figures.php</code>.</p>
<?php if ($msg): ?><div class="panel" style="background:#e7f5ed;color:#1d7a4c"><?= h($msg) ?></div><?php endif; ?>
<?php if ($err): ?><div class="panel" style="background:#fdeceb;color:#a12b2b"><?= h($err) ?></div><?php endif; ?>
<div class="panel">
  <table class="grid"><tr><th>שאלה</th><th>ציור בשאלה</th><th>ציורים ברמזים</th><th>ציורים בפתרון</th></tr>
  <?php foreach (QUESTION_FIGURES as $qid => $list): $n = ['q' => 0, 'hint' => 0, 'step' => 0]; foreach ($list as $e) $n[$e[1]]++; ?>
    <tr><td><a href="../question.php?id=<?= (int)$qid ?>"><?= (int)$qid ?></a></td><td><?= $n['q'] ?></td><td><?= $n['hint'] ?></td><td><?= $n['step'] ?></td></tr>
  <?php endforeach; ?>
  </table>
  <form method="post"><?= csrf_field() ?><button class="btn" name="go" value="1">הוסף את הציורים</button></form>
</div>
<?php admin_footer();
