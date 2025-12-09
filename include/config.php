<?php



error_reporting(0);



header('X-Frame-Options: SAMEORIGIN');



// 如果网站遇到以下情况请取消以下4句php语句注释(去除前面的"// ")



// 页面提交之后更新的内容在跳转后并没有在页面上没有显示出来,需要按下刷新键才能显示



// 页面经常出现以前的样子,需刷新后才能解决



// 正常情况下并不需要开启,开启后会解决以上问题,但会使用户打开页面的速度稍慢..



// header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");



// header("Last-Modified: " . gmdate("D, d M Y H:i:s") . "GMT");



// header("Cache-Control: no-cache, must-revalidate");



// header("Pragma: no-cache");



// header("Content-Type: text/html; charset=utf-8"); // 强制将编码设为utf-8



global $db_hostname,$db_username,$db_password,$db_database,$redis_ip,$redis_port,$redis_auth;









//$db_hostname   = 'rm-2zey10ec8e138b729.mysql.rds.aliyuncs.com'; // 服务器地址,正常情况下值是"localh

$db_hostname   = 'rm-2zeb9y42gr3u4r003.mysql.rds.aliyuncs.com'; // 服务器地址,正常情况下值是"localhos



$db_username   = 'xuanhao_f'; // 连接数据库的用户名



$db_password   = 'Ei8BemezXJsNXpyR'; // 连接数据库的密码



$db_database   = 'xuanhao'; // 数据库名



$prefix        = 'php'; // 数据表前缀,程序正式使用后尽可能不要修改



$redis_ip="127.0.0.1";

$redis_port="6379";

$redis_auth="PNTb8jLNSc";



$htmlediturl   = '/upload/userfile/'; // 可视化编辑器上传路径



$safe          = 'T!28$'; // 安全码,可以随意设置，比如 S1$t8|安全码abc|897864|T飞s!|M6TDQ3T9HT 等



$filepass      = '020jtcom'; // 后台插件-网站管理登录密码



$compart       = '┊'; // 顶部菜单分隔符,可以自已替换



$auth          = 1; // 1 启证验证码 0 关闭验证码(如果不支持GD库,可以将值设为0,关闭验证码)



$utf8          = 1; // 1 启用强制数据库编码为utf8 0 关闭强编码,如果程序报错"Unknown system variable 'NAMES'"可以将参数设为0



$error         = 1; // 1 错误输出开启 0 关闭错误输出



$mysql_error   = 1; // 1 开启mysql错误输出 0 关闭输出



$openwx=1;



$opensms=1;



$admin=1;



$upload_by_csv=1;



// - 设置默认时区



if(PHP_VERSION > '5.1') {



	@date_default_timezone_set("Etc/GMT-8"); // 默认时区北京时间为 Etc/GMT-8，可以根据需要调整后面的数字



}











//以下$surl1和$surl2为Localhost和127.0.0.1的域名验证码，以方便用户在本地调试



//将获取的域名验证字符串放到以下$surl1,$surl2,$surl3,$surl4,$surl5任意一个中







$surl1 = 'NTVlYTY2MmQxYWY4OTMxODA0MjVlOGU5ZDE3NWFiYTVkNmQwMTZkOWFhNzUw';



$surl2 = 'ZTU2ODE1OTQ2MWExOTIwMmNjMjI4ZTVkNTZkZWQxYTJmOGIxZjAxYWI1MGZm';



$surl3 = '';



$surl4 = '';



$surl5 = '';















include_once(dirname(__FILE__).'/image.php');



include_once(dirname(__FILE__).'/parms.php');



include_once(dirname(__FILE__).'/extend.php');



include_once(dirname(__FILE__).'/smsapi.php');

include_once(dirname(__FILE__).'/../adminset.php');



?>