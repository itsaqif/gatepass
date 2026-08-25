<?php
require __DIR__ . '/../config/db.php';
header('Content-Type: application/json');
if($_SERVER['REQUEST_METHOD']!=='POST' || empty($_FILES['slip_image'])){http_response_code(400);echo json_encode(['ok'=>false,'message'=>'Please provide an image.']);exit;}
$f=$_FILES['slip_image'];
if($f['error']!==UPLOAD_ERR_OK){http_response_code(400);echo json_encode(['ok'=>false,'message'=>'Image upload failed.']);exit;}
$allowed=['image/jpeg','image/png','image/webp'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
if(!in_array($mime,$allowed,true)){http_response_code(415);echo json_encode(['ok'=>false,'message'=>'Only JPG, PNG or WebP images are allowed.']);exit;}
if($f['size']>8*1024*1024){http_response_code(413);echo json_encode(['ok'=>false,'message'=>'Image is too large. Maximum 8 MB.']);exit;}
$ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime];$name=bin2hex(random_bytes(12)).'.'.$ext;$dir=__DIR__.'/../uploads';if(!is_dir($dir))mkdir($dir,0755,true);move_uploaded_file($f['tmp_name'],$dir.'/'.$name);
$text='';$tesseract=trim((string)shell_exec('command -v tesseract 2>/dev/null'));
if($tesseract){$base=$dir.'/ocr_'.bin2hex(random_bytes(8));$cmd=escapeshellarg($tesseract).' '.escapeshellarg($dir.'/'.$name).' '.escapeshellarg($base).' 2>/dev/null';shell_exec($cmd);$txt=$base.'.txt';if(is_file($txt)){$text=file_get_contents($txt);@unlink($txt);}}
// Lightweight label/value extraction. Review fields before saving; OCR quality varies by slip.
$patterns=[
 'gate_pass_number'=>['/gate\s*pass(?:\s*(?:no|number))?\s*[:#-]?\s*([A-Z0-9][A-Z0-9\/-]{2,})/i','/\bGP[-\s]?([0-9]{3,})\b/i'],
 'po_number'=>['/\bP\.?\s*O\.?\s*(?:NO|NUMBER)?\s*[:#-]?\s*([A-Z0-9][A-Z0-9\/-]{2,})/i'],
 'number_of_suits'=>['/(?:number\s*of\s*)?(?:suits|suit)\s*[:#-]?\s*([0-9]+(?:\.[0-9]+)?)/i'],
 'number_of_meters'=>['(?:number\s*of\s*)?(?:meters|metres|meter|metre)\s*[:#-]?\s*([0-9]+(?:\.[0-9]+)?)/i']
];$out=[];foreach($patterns as $key=>$ps){$out[$key]='';foreach($ps as $p){if(preg_match($p,$text,$m)){ $out[$key]=end($m);break;}}}
echo json_encode(['ok'=>true,'ocr_available'=>(bool)$tesseract,'ocr_text'=>$text,'image_path'=>'uploads/'.$name,'fields'=>$out,'message'=>$tesseract?'OCR completed. Please review the extracted values before saving.':'Image uploaded. Tesseract is not installed on this server, so enter/review the fields manually.']);
