<?php    

$PNG_TEMP_DIR = dirname(__FILE__).DIRECTORY_SEPARATOR.'temp'.DIRECTORY_SEPARATOR;
    
    //html PNG location prefix
$PNG_WEB_DIR = 'temp/';

include dirname(__FILE__)."/qrlib.php";    
    
//ofcourse we need rights to create temp dir
if (!file_exists($PNG_TEMP_DIR))
mkdir($PNG_TEMP_DIR);
    
    
$filename = $PNG_TEMP_DIR.'test.png';
    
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
 QRcode::png("http://".$_SERVER['HTTP_HOST'], $filename, $errorCorrectionLevel, $matrixPointSize, 2);
        
    //display generated file
echo "<img src='/phpqrcode/".$PNG_WEB_DIR.basename($filename)."'>";

    