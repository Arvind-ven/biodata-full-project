<?php
require __DIR__.'/config.php'; require_login();
$b = current_biodata();
if (!$b) { page_header('Preview'); echo '<div class="card"><h1>No saved bio-data yet</h1><p><a href="dashboard.php">Create your bio-data</a></p></div>'; page_footer(); exit; }
$font = valid_font($b['font_style']); $size = max(13,min(22,(int)$b['font_size']));
$color = valid_color($b['theme_color']); $layout = valid_layout($b['layout_style']);
page_header('Saved Bio-data Preview'); ?>
<div class="actions"><h1>Saved Bio-data</h1><div><a class="button muted" href="dashboard.php">Edit</a> <a class="button" href="export_pdf.php">Download PDF</a> <button type="button" onclick="window.print()">Print</button></div></div>
<article class="paper saved <?= h($layout) ?>" style="--accent:<?= h($color) ?>;--size:<?= $size ?>px;--font:'<?= h($font) ?>'">
<h2><?= h($b['full_name']) ?></h2><p class="headline"><?= h($b['headline']) ?></p>
<?php if ($b['photo_path']): ?><img class="photo" src="photo.php" alt="Profile photo"><?php endif; ?>
<h3>Contact</h3><p><?= h($b['phone']) ?><br><?= nl2br(h($b['address'])) ?></p>
<h3>Education</h3><p><?= nl2br(h($b['education'])) ?></p>
<h3>Skills</h3><p><?= nl2br(h($b['skills'])) ?></p>
<h3>About me</h3><p><?= nl2br(h($b['about_me'])) ?></p>
</article>
<?php page_footer(); ?>
