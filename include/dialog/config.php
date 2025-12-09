<?php


$cfg_basedir=$_SERVER['DOCUMENT_ROOT'];
$activepath="/upload/system";










if ( ! function_exists('MyDate'))
{
    function MyDate($format='Y-m-d H:i:s', $timest=0)
    {
        global $cfg_cli_time;
        $addtime = $cfg_cli_time * 3600;
        if(empty($format))
        {
            $format = 'Y-m-d H:i:s';
        }
        return gmdate ($format, $timest+$addtime);
    }
}
function ShowMsg($msg, $gourl, $onlymsg=0, $limittime=0)
{
    if(empty($GLOBALS['cfg_plus_dir'])) $GLOBALS['cfg_plus_dir'] = '..';

    $htmlhead  = "<html>\r\n<head>\r\n<title>DedeCMS提示信息</title>\r\n<meta http-equiv=\"Content-Type\" content=\"text/html; charset=utf-8\" />\r\n";
    $htmlhead .= "<base target='_self'/>\r\n<style>div{line-height:160%;}</style></head>\r\n<body leftmargin='0' topmargin='0' bgcolor='#FFFFFF'>".(isset($GLOBALS['ucsynlogin']) ? $GLOBALS['ucsynlogin'] : '')."\r\n<center>\r\n<script>\r\n";
    $htmlfoot  = "</script>\r\n</center>\r\n</body>\r\n</html>\r\n";

    $litime = ($limittime==0 ? 1000 : $limittime);
    $func = '';

    if($gourl=='-1')
    {
        if($limittime==0) $litime = 5000;
        $gourl = "javascript:history.go(-1);";
    }

    if($gourl=='' || $onlymsg==1)
    {
        $msg = "<script>alert(\"".str_replace("\"","“",$msg)."\");</script>";
    }
    else
    {
        //当网址为:close::objname 时, 关闭父框架的id=objname元素
        if(preg_match('/close::/',$gourl))
        {
            $tgobj = trim(preg_replace('/close::/', '', $gourl));
            $gourl = 'javascript:;';
            $func .= "window.parent.document.getElementById('{$tgobj}').style.display='none';\r\n";
        }
        
        $func .= "      var pgo=0;
      function JumpUrl(){
        if(pgo==0){ location='$gourl'; pgo=1; }
      }\r\n";
        $rmsg = $func;
        $rmsg .= "document.write(\"<br /><div style='width:450px;padding:0px;border:1px solid #DADADA;'>";
        $rmsg .= "<div style='padding:6px;font-size:12px;border-bottom:1px solid #DADADA;background:#DBEEBD url({$GLOBALS['cfg_plus_dir']}/img/wbg.gif)';'><b>DedeCMS 提示信息！</b></div>\");\r\n";
        $rmsg .= "document.write(\"<div style='height:130px;font-size:10pt;background:#ffffff'><br />\");\r\n";
        $rmsg .= "document.write(\"".str_replace("\"","“",$msg)."\");\r\n";
        $rmsg .= "document.write(\"";
        
        if($onlymsg==0)
        {
            if( $gourl != 'javascript:;' && $gourl != '')
            {
                $rmsg .= "<br /><a href='{$gourl}'>如果你的浏览器没反应，请点击这里...</a>";
                $rmsg .= "<br/></div>\");\r\n";
                $rmsg .= "setTimeout('JumpUrl()',$litime);";
            }
            else
            {
                $rmsg .= "<br/></div>\");\r\n";
            }
        }
        else
        {
            $rmsg .= "<br/><br/></div>\");\r\n";
        }
        $msg  = $htmlhead.$rmsg.$htmlfoot;
    }
    echo $msg;
}


///**
// * 该页仅用于检测用户登录的情况，如要手工更改系统配置，请更改common.inc.php
// *
// * @version        $Id: config.php 1 9:43 2010年7月8日Z tianya $
// * @package        DedeCMS.Dialog
// * @copyright      Copyright (c) 2007 - 2010, DesDev, Inc.
// * @license        http://help.dedecms.com/usersguide/license.html
// * @link           http://www.dedecms.com
// */
//
////获得当前脚本名称，如果你的系统被禁用了$_SERVER变量，请自行更改这个选项
//$dedeNowurl   =  '';
//$s_scriptName = '';
//$isUrlOpen = @ini_get('allow_url_fopen');
//
//$dedeNowurl = GetCurUrl();
//$dedeNowurls = explode("?",$dedeNowurl);
//$s_scriptName = $dedeNowurls[0];
//
//
////检验用户登录状态
//$cuserLogin = new userLogin();
//
//if($cuserLogin->getUserID() <=0 )
//{
//    if(empty($adminDirHand))
//    {
//        ShowMsg("<b>提示：需输入后台管理目录才能登录</b><br /><form>请输入后台管理目录名：<input type='hidden' name='gotopage' value='".urlencode($dedeNowurl)."' /><input type='text' name='adminDirHand' value='dede' style='width:120px;' /><input style='width:80px;' type='submit' name='sbt' value='转入登录' /></form>", "javascript:;");
//        exit();
//    }
//    $gurl = "../../{$adminDirHand}/login.php?gotopage=".urlencode($dedeNowurl);
//    echo "<script language='javascript'>location='$gurl';</script>";
//    exit();
//}
//
////启用远程站点则创建FTP类
//if($cfg_remote_site=='Y')
//{
//    require_once(DEDEINC.'/ftp.class.php');
//    if(file_exists(DEDEDATA."/cache/inc_remote_config.php"))
//    {
//        require_once DEDEDATA."/cache/inc_remote_config.php";
//    }
//    if(empty($remoteuploads)) $remoteuploads = 0;
//    if(empty($remoteupUrl)) $remoteupUrl = '';
//    //初始化FTP配置
//    $ftpconfig = array(
//        'hostname'=>$rmhost, 
//        'port'=>$rmport,
//        'username'=>$rmname,
//        'password'=>$rmpwd
//
//    );
//    $ftp = new FTP; 
//    $ftp->connect($ftpconfig);
//}