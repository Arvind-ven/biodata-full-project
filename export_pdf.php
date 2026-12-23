<?php
require __DIR__.'/config.php'; require_login();
$b = current_biodata();
if (!$b) redirect('dashboard.php');
// Install Composer dependency first: composer require dompdf/dompdf
if (!is_file(__DIR__.'/vendor/autoload.php')) {
    page_header('PDF setup');
    echo '<section class="card"><h1>One-time PDF setup needed</h1><p>In this project folder, run <code>composer require dompdf/dompdf</code>.</p><p>Until then, open <a href="preview.php">Preview</a> and use Print &gt; Save as PDF.</p></section>';
    page_footer(); exit;
}
require __DIR__.'/vendor/autoload.php';
$font = valid_font($b['font_style']);
$color = valid_color($b['theme_color']);
$size = max(13,min(22,(int)$b['font_size']));
$layout = valid_layout($b['layout_style']);
$photo = '';
if ($b['photo_path'] && is_file(__DIR__.'/uploads/'.basename($b['photo_path']))) {
    $path = __DIR__.'/uploads/'.basename($b['photo_path']);
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($path);
    if (in_array($mime,['image/jpeg','image/png','image/webp'],true)) {
        $photo = '<img style="width:105px;height:105px;object-fit:cover;border-radius:8px" src="data:'.$mime.';base64,'.base64_encode(file_get_contents($path)).'">';
    }
}
$alignment = $layout === 'classic' ? 'center' : 'left';
$padding = $layout === 'compact' ? '18px' : '35px';
$html = '<!doctype html><html><head><meta charset="UTF-8"><style>body{font-family:'.($font==='Times New Roman'?'Times New Roman':$font).';font-size:'.$size.'px;color:#233046;padding:'.$padding.'}h1,h2{color:'.$color.'}h1{text-align:'.$alignment.';border-bottom:3px solid '.$color.';padding-bottom:10px}p{white-space:pre-wrap;line-height:1.5}</style></head><body>';
$html .= '<h1>'.h($b['full_name']).'</h1><p>'.h($b['headline']).'</p>'.$photo;
foreach (['Contact'=>$b['phone']."\n".$b['address'],'Education'=>$b['education'],'Skills'=>$b['skills'],'About me'=>$b['about_me']] as $title=>$text) {
    $html .= '<h2>'.h($title).'</h2><p>'.h($text).'</p>';
}
$html .= '</body></html>';
$options = new Dompdf\Options();
$options->set('isRemoteEnabled', false);
$pdf = new Dompdf\Dompdf($options);
$pdf->loadHtml($html);
$pdf->setPaper('A4');
$pdf->render();
$pdf->stream('my_biodata.pdf', ['Attachment'=>true]);
