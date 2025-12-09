<?php
/**
 * 前台关于我们页面主文件
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author 梨子 http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v4.0 2007-06-10
 */
include(dirname(__FILE__)."/ftp.php");
include(dirname(__FILE__)."/config.php");
if($usemirror==1){
$ftp = new class_ftp($ftp['host'],21,$ftp['user'],$ftp['pwd']); // 打开FTP连接
}
function imagetoftp($content){
$content = stripslashes($content);
global $ftp,$imagefolder,$imagehost;
$start_imagefolder=$imagefolder;
//preg_match_all("/\<img.*?src\=\"|'| ]{0,}(http:\/\/(.*)\.(gif|jpg|jpeg|bmp|png))/isU", $content, $match);
//preg_match_all("/(src|SRC)=[\"|'| ]{0,}(http:\/\/(.*)\.(gif|jpg|jpeg|bmp|png))/isU",$content,$match);
//preg_match_all("'<img\s+.*?src\s*=\s*([\"\'])?(?(1) (.*?)\\1 | ([^\s\>]+)).*?alt\s*=\s*([\"\'])?(?(4) (.*?)\\4 | ([^\s\>]+))'isx",$content,$match);
preg_match_all("/\<img.*?src\=\"(.*?)\"[^>]*>/i", $content, $match);
if(sizeof($match)==0) return;
$match=$match[1];
$cns_tmp_time= date("Y",time())."/".date("m", time()) ."/";
$start_imagefolder=$start_imagefolder.$cns_tmp_time;
//echo $start_imagefolder;
$ftp->dir_mkdirs($start_imagefolder);
foreach ($match as $key => $value) {
$filename = explode('.', $value);
$rand=time().mt_rand();
$content=str_replace($value,$imagehost.$start_imagefolder.$rand. '.'.$filename[sizeof($filename)-1],$content);
if(!stristr($value,"http://")) $value=$_SERVER['DOCUMENT_ROOT']."/".$value;
$ftp->up_file($value,$start_imagefolder.$rand. '.'.$filename[sizeof($filename)-1]); // 上传文件
}
return $content;
}





function GrabImage($url,$filename="") { 
if($url==""):return false;endif; 
if($filename=="") { 
$ext=strrchr($url,"."); 
if($ext!=".gif" && $ext!=".jpg"):return false;endif; 
$filename=date("dMYHis").$ext; 
} 
ob_start(); 
readfile($url); 
$img = ob_get_contents(); 
ob_end_clean(); 
$size = strlen($img); 
$fp2=@fopen($filename, "a"); 
fwrite($fp2,$img); 
fclose($fp2); 
return $filename; 
} 

function create_folders($dir){
return is_dir($dir) or (create_folders(dirname($dir)) and mkdir($dir, 0777));
}
function inputcontent($content){
$content = stripslashes($content);
global $htmlediturl;
$start_imagefolder=$htmlediturl;
preg_match_all("/\<img.*?src\=\"(.*?)\"[^>]*>/i", $content, $match);
if(sizeof($match)==0) return;
$match=$match[1];
$cns_tmp_time= date("Y",time())."/".date("m", time()) ."/";
$start_imagefolder=$start_imagefolder.$cns_tmp_time;
create_folders($_SERVER['DOCUMENT_ROOT']."/".$htmlediturl.$cns_tmp_time);
foreach ($match as $key => $value) {
$filename = explode('.', $value);
$rand=time().mt_rand();

if(!stristr($value,"http://")){
//$value=$_SERVER['DOCUMENT_ROOT']."/".$value;
}else{
//$ftp->up_file($value,$start_imagefolder.$rand. '.'.$filename[sizeof($filename)-1]); // 上传文件
$content=str_replace($value,$htmlediturl.$cns_tmp_time.$rand. '.'.$filename[sizeof($filename)-1],$content);
$img = file_get_contents($value); 
file_put_contents($_SERVER['DOCUMENT_ROOT']."/".$start_imagefolder.$rand. '.'.$filename[sizeof($filename)-1],$img); 
}
}
return $content;
}


//$str ='<p><img height="60" width="153" alt="" src="http://www.google.cn/images/nav_logo7.png" />1、什么是在线编辑器 2、fckeditor配置 3、fckeditor的应用 4、fckeditor结合数据库应用</p>';
//$str ='<p><img height=\"60\" width=\"153\" src=\"http://www.google.cn/images/nav_logo7.png\" alt=\"\" />1、什么是在线编辑器 2、fckeditor配置 3、fckeditor的应用 4、fckeditor结合数据库应用</p>';
//echo imagetoftp($str);

function user3part(){
global $usemirror,$ftp,$uploadList;
if($usemirror==1){
$_POST['cn_content'] =imagetoftp($_POST['cn_content']);
$_POST['tk_content'] =imagetoftp($_POST['tk_content']);
$_POST['en_content'] =imagetoftp($_POST['en_content']);
if(empty($uploadList)) return;
foreach ($uploadList as $key => $value) {
$ftp->up_file($_SERVER['DOCUMENT_ROOT']."/upload/system/".$value,"upload/system/".$value); // 上传文件
}
$ftp->close();
}else{
$_POST['cn_content'] =inputcontent($_POST['cn_content']);
$_POST['tk_content'] =inputcontent($_POST['tk_content']);
$_POST['en_content'] =inputcontent($_POST['en_content']);
}

}
?>