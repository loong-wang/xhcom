<?php

/**
 * 前台首页文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
header("Content-type: text/css");


function get_extension($file)
{
$info = pathinfo($file);
return $info['extension'];
}



$_GET['tar'] or exit();
(get_extension($_GET['tar'])=='scss') or exit();



$tar=$_GET['tar'];
$file=explode("/",$tar);
$scssfile=end($file);
$cssfile=str_replace(".scss",".css",$scssfile);

require "scssphp/scss.inc.php";
$scss = new scssc();
$scss->setImportPaths($_SERVER["DOCUMENT_ROOT"]."/".str_replace($scssfile,"",$tar));



$scssdir=$_SERVER["DOCUMENT_ROOT"]."/".str_replace($scssfile,"",$tar) . $scssfile;
$cssdir=$_SERVER["DOCUMENT_ROOT"]."/".str_replace("scss","css",str_replace($scssfile,"",$tar)) . $cssfile;



if (!file_exists($scssdir) || (@filemtime($scssdir) > @filemtime($cssdir))) {

	$txt = $scss->compile('@import "'.$scssfile.'"');
	$file_pointer = fopen($cssdir,"w+");       
	fwrite($file_pointer,$txt);
	fclose($file_pointer);
}


@readfile($cssdir);





//SassCompiler::run("../webse/scss/index.scss", "../webse/css/abc.css");


?>