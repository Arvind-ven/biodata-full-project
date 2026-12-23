<?php
require __DIR__.'/config.php'; require_login();
$b = current_biodata();
if (!$b || !$b['photo_path']) { http_response_code(404); exit; }
$file = basename($b['photo_path']);
$path = __DIR__.'/uploads/'.$file;
if (!is_file($path)) { http_response_code(404); exit; }
$mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
if (!in_array($mime,['image/jpeg','image/png','image/webp'],true)) { http_response_code(404); exit; }
header('Content-Type: '.$mime);
header('Cache-Control: private, no-store');
readfile($path);
