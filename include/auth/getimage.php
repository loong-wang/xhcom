<?php
/**
 * 这个页面用于生成验证码图像 高度为30像素，主要用于后台登录验证* 
 */
@session_start();
header("Cache-Control: no-cache, must-revalidate");


$height=empty($_GET['height'])?20:$_GET['height'];
$width=empty($_GET['width'])?80:$_GET['width'];
if (version_compare( phpversion(), "5.0.0", ">=")) {
    include("AuthCode.class.php5");
} else {
    include("AuthCode.class.php");
}

$auth_code_obj = new AuthCode();

// 定义验证码信息
$arr['code'] = array(
    'characters' => '1-9', 
    'length' => 4,
    'deflect' => true,
    'multicolor' => false
);
$auth_code_obj->setCode($arr['code']);

// 定义干扰信息
$arr['molestation'] = array(
    'type' => 'both', 
    'density' => 'normal'
);
$auth_code_obj->setMolestation($arr['molestation']);

// 定义图像信息. 设置图象类型请确认您的服务器是否支持您需要的类型
$arr['image'] = array(
    'type' => 'png', 
    'width' => $width, 
    'height' => $height
);
$auth_code_obj->setImage($arr['image']);

// 定义字体信息
$arr['font'] = array(
    'space' => 5, 
    'size' => 15, 
    'file' => 'arail.ttf'
);
$auth_code_obj->setFont($arr['font']);

// 定义背景色
$arr['bg'] = array(
    'r' => 255, 
    'g' => 255, 
    'b' => 255
);
$auth_code_obj->setBgColor($arr['bg']);

// 输出到浏览器
$auth_code_obj->paint();

// 输出到文件, 文件名中不需要扩展名
//$auth_code->paint('./test');
?>