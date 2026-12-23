<?php
require __DIR__.'/config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Method not allowed'); }
check_token();
$fields = ['full_name'=>100,'headline'=>150,'phone'=>30,'address'=>250,'education'=>1000,'skills'=>1000,'about_me'=>1500];
$data = [];
foreach ($fields as $key=>$limit) {
    $value = trim((string)($_POST[$key] ?? ''));
    if (mb_strlen($value) > $limit) { http_response_code(422); exit('Input too long: '.h($key)); }
    $data[$key] = $value;
}
if ($data['full_name'] === '') { http_response_code(422); exit('Full name is required.'); }
$font = valid_font((string)($_POST['font_style'] ?? 'Arial'));
$size = max(13,min(22,(int)($_POST['font_size'] ?? 16)));
$color = valid_color((string)($_POST['theme_color'] ?? ''));
$layout = valid_layout((string)($_POST['layout_style'] ?? 'modern'));
$previous = current_biodata();
$photoPath = $previous['photo_path'] ?? null;
$newFile = null;
if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($_FILES['photo']['error'] !== UPLOAD_ERR_OK || $_FILES['photo']['size'] > 2*1024*1024) {
        http_response_code(422); exit('Photo upload failed or exceeded 2 MB.');
    }
    $tmp = $_FILES['photo']['tmp_name'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp);
    $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
    if (!$ext || !getimagesize($tmp)) { http_response_code(422); exit('Use a valid JPEG, PNG or WebP image.'); }
    $newFile = bin2hex(random_bytes(16)).'.'.$ext;
    if (!move_uploaded_file($tmp, __DIR__.'/uploads/'.$newFile)) { http_response_code(500); exit('Could not save photo.'); }
    $photoPath = $newFile;
}
try {
    $stmt = db()->prepare('INSERT INTO biodata (user_id,full_name,headline,phone,address,education,skills,about_me,photo_path,font_style,font_size,theme_color,layout_style)
    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE full_name=VALUES(full_name),headline=VALUES(headline),phone=VALUES(phone),address=VALUES(address),education=VALUES(education),skills=VALUES(skills),about_me=VALUES(about_me),photo_path=VALUES(photo_path),font_style=VALUES(font_style),font_size=VALUES(font_size),theme_color=VALUES(theme_color),layout_style=VALUES(layout_style)');
    $stmt->execute([$_SESSION['user_id'],$data['full_name'],$data['headline'],$data['phone'],$data['address'],$data['education'],$data['skills'],$data['about_me'],$photoPath,$font,$size,$color,$layout]);
    if ($newFile && !empty($previous['photo_path']) && is_file(__DIR__.'/uploads/'.$previous['photo_path'])) unlink(__DIR__.'/uploads/'.$previous['photo_path']);
} catch (Throwable $e) {
    if ($newFile) @unlink(__DIR__.'/uploads/'.$newFile);
    throw $e;
}
redirect('dashboard.php?saved=1');
