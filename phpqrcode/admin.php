<?php    

$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
    
    //html PNG location prefix
$PNG_WEB_DIR = 'temp/';

include dirname(__FILE__)."/qrlib.php";    
    
//ofcourse we need rights to create temp dir
if (!file_exists($PNG_TEMP_DIR))
mkdir($PNG_TEMP_DIR);

$rename=empty($rename)?'login.png':$rename.'.png';
$filename = $PNG_TEMP_DIR.$rename;
    
    //processing form input
    //remember to sanitize user input in real-life solution !!!
    $errorCorrectionLevel = 'L';
    if (isset($_REQUEST['level']) && in_array($_REQUEST['level'], array('L','M','Q','H')))
        $errorCorrectionLevel = $_REQUEST['level'];    

    $matrixPointSize = 4;
    if (isset($_REQUEST['size']))
        $matrixPointSize = min(max((int)$_REQUEST['size'], 1), 10);

 $errorCorrectionLevel = 'M'; 
 $matrixPointSize =10;
 QRcode::png($adminurl, $filename, $errorCorrectionLevel, $matrixPointSize, 2);
        
    //display generated file
echo "<img width='210' height='210' src='/phpqrcode/".$PNG_WEB_DIR.basename($filename)."'>";

    