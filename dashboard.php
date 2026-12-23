<?php
require __DIR__.'/config.php'; require_login();
$record = current_biodata();
$defaults = [
 'full_name'=>'', 'headline'=>'', 'phone'=>'', 'address'=>'', 'education'=>'', 'skills'=>'',
 'about_me'=>'', 'font_style'=>'Arial', 'font_size'=>16, 'theme_color'=>'#244f9e',
 'layout_style'=>'modern', 'photo_path'=>''
];
$b = array_merge($defaults, $record ?: []);
page_header('Edit Bio-data'); ?>
<h1>Bio-data Editor</h1><p>Edit your details, choose a design, and save to MySQL. All fields except your name are optional.</p>
<?php if (isset($_GET['saved'])): ?><p class="success">Your bio-data was saved successfully.</p><?php endif; ?>
<div class="columns"><section class="card"><h2>Details &amp; customization</h2>
<form id="editor" method="post" action="save.php" enctype="multipart/form-data">
<input type="hidden" name="csrf" value="<?= h(token()) ?>">
<label>Full name<input name="full_name" required maxlength="100" value="<?= h($b['full_name']) ?>"></label>
<label>Headline<input name="headline" maxlength="150" value="<?= h($b['headline']) ?>"></label>
<label>Phone<input name="phone" maxlength="30" value="<?= h($b['phone']) ?>"></label>
<label>Address<input name="address" maxlength="250" value="<?= h($b['address']) ?>"></label>
<label>Education<textarea name="education" maxlength="1000"><?= h($b['education']) ?></textarea></label>
<label>Skills<textarea name="skills" maxlength="1000"><?= h($b['skills']) ?></textarea></label>
<label>About me<textarea name="about_me" maxlength="1500"><?= h($b['about_me']) ?></textarea></label>
<label>Profile photo (JPEG, PNG or WebP, maximum 2 MB)<input type="file" name="photo" accept="image/jpeg,image/png,image/webp"></label>
<div class="pair"><label>Font style<select name="font_style"><option>Arial</option><option>Georgia</option><option>Verdana</option><option>Times New Roman</option></select></label>
<label>Font size (13-22 px)<input name="font_size" type="range" min="13" max="22" value="<?= (int)$b['font_size'] ?>"><output id="fontValue"></output></label></div>
<div class="pair"><label>Theme color<input name="theme_color" type="color" value="<?= h(valid_color((string)$b['theme_color'])) ?>"></label>
<label>Layout<select name="layout_style"><option value="modern">Modern</option><option value="classic">Classic</option><option value="compact">Compact</option></select></label></div>
<button>Save / Update bio-data</button> <a class="button muted" href="preview.php">View saved preview</a>
</form></section>
<section><h2>Live preview (unsaved changes)</h2><div id="livePreview" class="paper">
<h2 id="pName"></h2><p id="pHeadline"></p><img id="pPhoto" class="photo" alt="Profile photo" style="display:none">
<h3>Contact</h3><p id="pContact"></p><h3>Education</h3><p id="pEducation"></p>
<h3>Skills</h3><p id="pSkills"></p><h3>About me</h3><p id="pAbout"></p></div></section></div>
<script>window.initialDesign=<?= json_encode(['font'=>$b['font_style'],'layout'=>$b['layout_style']], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT) ?>;</script>
<script src="app.js" defer></script>
<?php page_footer(); ?>
