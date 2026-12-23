<?php require __DIR__.'/config.php'; page_header('Bio-data Studio'); ?>
<section class="card hero"><h1>Online Bio-data Creation and Management</h1>
<p>Create your profile, upload a photo, customize the design, save it in MySQL, preview it and download a PDF.</p>
<p><a class="button" href="<?= signed_in() ? 'dashboard.php' : 'register.php' ?>">Get started</a></p></section>
<?php page_footer(); ?>
