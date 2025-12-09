<?php
namespace LaneWeChat\Core;
/**
 * 处理请求
 * Created by Lane.
 * User: lane
 * Date: 13-12-19
 * Time: 下午11:04
 * Mail: lixuan868686@163.com
 * Website: http://www.lanecn.com
 */

class WechatRequest{
    /**

     * @descrpition 分发请求
     * @param $request
     * @return array|string
     */
	 
public static function DeleteHtml($str) 
{ 
$str = trim($str); 
//$str = strip_tags($str,""); 
$str = ereg_replace("\t","",$str); 
$str = ereg_replace("\r\n","",$str); 
$str = ereg_replace("\r","",$str); 
$str = ereg_replace("\n","",$str); 
$str = ereg_replace(" "," ",$str); 
return trim($str); 
}
	 
    public static function switchType(&$request){
	
        $data = array();
        switch ($request['msgtype']) {
            //事件
            case 'event':
                $request['event'] = strtolower($request['event']);
                switch ($request['event']) {
                    //关注
                    case 'subscribe':
					
$fromusername=$request['fromusername'];


$res=UserManage::getUserInfo($fromusername);


//   $url = __DIR__.'/log.txt';
//   $dir_name=dirname($url); //目录不存在就创建
//   if(!file_exists($dir_name)) {
//    $res = mkdir(iconv("UTF-8", "GBK", $dir_name),0755,true);
//   }
//   $d="INSERT INTO ".PREFIX."_weixin_user (`subscribe`,`openid`,`nickname`,`sex`,`language`,`city`,`province`,`country`,`headimgurl`,`subscribe_time`,`remark`,`groupid`) VALUES ('".$res['subscribe']."','".$res['openid']."','".$res['nickname']."','".$res['sex']."','".$res['language']."','".$res['city']."','".$res['province']."','".$res['country']."','".$res['headimgurl']."','".$res['subscribe_time']."','".$res['remark']."','".$res['groupid']."') ON DUPLICATE KEY UPDATE subscribe='".$res['subscribe']."',nickname='".$res['nickname']."',sex='".$res['sex']."',language='".$res['language']."',city='".$res['city']."',province='".$res['province']."',country='".$res['country']."',headimgurl='".$res['headimgurl']."',subscribe_time='".$res['subscribe_time']."',remark='".$res['remark']."',groupid='".$res['groupid']."'";
//   file_put_contents($url, $d, FILE_APPEND);
//   


Mysql::query("INSERT INTO ".PREFIX."_weixin_user (`subscribe`,`openid`,`nickname`,`sex`,`language`,`city`,`province`,`country`,`headimgurl`,`subscribe_time`,`remark`,`groupid`) VALUES ('".$res['subscribe']."','".$res['openid']."','".$res['nickname']."','".$res['sex']."','".$res['language']."','".$res['city']."','".$res['province']."','".$res['country']."','".$res['headimgurl']."','".$res['subscribe_time']."','".$res['remark']."','".$res['groupid']."') ON DUPLICATE KEY UPDATE subscribe='".$res['subscribe']."',nickname='".$res['nickname']."',sex='".$res['sex']."',language='".$res['language']."',city='".$res['city']."',province='".$res['province']."',country='".$res['country']."',headimgurl='".$res['headimgurl']."',subscribe_time='".$res['subscribe_time']."',remark='".$res['remark']."',groupid='".$res['groupid']."'");



//   $url = __DIR__.'/log.txt';
//   $dir_name=dirname($url); //目录不存在就创建
//   if(!file_exists($dir_name)) {
//    $res = mkdir(iconv("UTF-8", "GBK", $dir_name),0755,true);
//   }
//   file_put_contents($url, $d, FILE_APPEND);
//   
   
   
                        //二维码关注
                        if(isset($request['eventkey']) && isset($request['ticket'])){
                            $data = self::eventQrsceneSubscribe($request);
                        //普通关注
                        }else{
                            $data = self::eventSubscribe($request);
                        }
						
						

   
   
   
					//	Mysql::query("update ".PREFIX."_weixin_user set subscribe=0 where openid='".$request['fromusername']."'");
                        break;
                    //扫描二维码
                    case 'scan':
                        $data = self::eventScan($request);
                        break;
                    //地理位置
                    case 'location':
                        $data = self::eventLocation($request);
                        break;
                    //自定义菜单 - 点击菜单拉取消息时的事件推送
                    case 'click':
                        $data = self::eventClick($request);
                        break;
                    //自定义菜单 - 点击菜单跳转链接时的事件推送
                    case 'view':
                        $data = self::eventView($request);
                        break;
                    //自定义菜单 - 扫码推事件的事件推送
                    case 'scancode_push':
                        $data = self::eventScancodePush($request);
                        break;
                    //自定义菜单 - 扫码推事件且弹出“消息接收中”提示框的事件推送
                    case 'scancode_waitmsg':
                        $data = self::eventScancodeWaitMsg($request);
                        break;
                    //自定义菜单 - 弹出系统拍照发图的事件推送
                    case 'pic_sysphoto':
                        $data = self::eventPicSysPhoto($request);
                        break;
                    //自定义菜单 - 弹出拍照或者相册发图的事件推送
                    case 'pic_photo_or_album':
                        $data = self::eventPicPhotoOrAlbum($request);
                        break;
                    //自定义菜单 - 弹出微信相册发图器的事件推送
                    case 'pic_weixin':
                        $data = self::eventPicWeixin($request);
                        break;
                    //自定义菜单 - 弹出地理位置选择器的事件推送
                    case 'location_select':
                        $data = self::eventLocationSelect($request);
                        break;
                    //取消关注
                    case 'unsubscribe':
                        $data = self::eventUnsubscribe($request);
                        break;
                    //群发接口完成后推送的结果
                    case 'masssendjobfinish':
                        $data = self::eventMassSendJobFinish($request);
                        break;
                    //模板消息完成后推送的结果
                    case 'templatesendjobfinish':
                        $data = self::eventTemplateSendJobFinish($request);
                        break;
                    default:
                        return Msg::returnErrMsg(MsgConstant::ERROR_UNKNOW_TYPE, '收到了未知类型的消息', $request);
                        break;
                }
                break;
            //文本
            case 'text':
                $data = self::text($request);
                break;
            //图像
            case 'image':
                $data = self::image($request);
                break;
            //语音
            case 'voice':
                $data = self::voice($request);
                break;
            //视频
            case 'video':
                $data = self::video($request);
                break;
            //小视频
            case 'shortvideo':
                $data = self::shortvideo($request);
                break;
            //位置
            case 'location':
                $data = self::location($request);
                break;
            //链接
            case 'link':
                $data = self::link($request);
                break;
            default:
                return ResponsePassive::text($request['fromusername'], $request['tousername'], '收到未知的消息，我不知道怎么处理');
                break;
        }
        return $data;
    }


public static function is_https() {
    if ( !empty($_SERVER['HTTPS']) && strtolower($_SERVER['HTTPS']) !== 'off') {
        return "https://";
    } elseif ( isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https' ) {
        return "https://";
    } elseif ( !empty($_SERVER['HTTP_FRONT_END_HTTPS']) && strtolower($_SERVER['HTTP_FRONT_END_HTTPS']) !== 'off') {
        return "https://";
    }
    return "http://";
}



    /**
     * @descrpition 文本
     * @param $request
     * @return array
     */
    public static function text(&$request){
$actdel=0;
$keyword=trim(mysql_real_escape_string(rawurldecode($request['content'])));

if(substr($keyword, -1)=="#"){
$keyword=rtrim($keyword,"#");
$actdel=1;
}

//   $url = __DIR__.'/log.txt';
//   $dir_name=dirname($url); //目录不存在就创建
//   if(!file_exists($dir_name)) {
//    $res = mkdir(iconv("UTF-8", "GBK", $dir_name),0755,true);
//   }
//   file_put_contents($url, $keyword, FILE_APPEND);
   

if(preg_match("/^1[3456789]\d{9}$/", $keyword)){
 $re1s = Mysql::query("select * from ".PREFIX."_weixin_user where subscribe=1 and checkmob>0 and openid='".$request['fromusername']."'");
 $re1r = Mysql::getarray($re1s);




 
 if($re1r){
if($re1r['checkmob']!=1) $actdel=0;
$start_time=strtotime(date("Y-m-d",time()));
if($re1r['nums']>0 and $actdel==0){

$re0s = Mysql::query("select COUNT(*) as total from ".PREFIX."_weixin_query where isdel=0 and wid=".$re1r['id']." and addtime>".$start_time);
$re0r = Mysql::getarray($re0s);
if($re0r['total']>=$re1r['nums']){
 $msg="今天查询次数已达上限，请明天重试！";
 return ResponsePassive::text($request['fromusername'], $request['tousername'], $msg);
 exit();
}
}

if($re1r['delnums']>0 and $actdel==1){
$re20s = Mysql::query("select COUNT(*) as total from ".PREFIX."_weixin_query where  isdel=1 and wid=".$re1r['id']." and addtime>".$start_time);
$re20r = Mysql::getarray($re20s);
if($re20r['total']>=$re1r['delnums']){
 $msg="今天删除次数已达上限，请明天重试！";
 return ResponsePassive::text($request['fromusername'], $request['tousername'], $msg);
 exit();
}
}


  $re2s = Mysql::query("select * from ".PREFIX."_mobiles where mobile='".$keyword."' order by id desc");
  $re2r = Mysql::getarray($re2s);
  if($re2r){

if($actdel==1){
Mysql::query("delete from ".PREFIX."_mobiles where mobile='".$keyword."'");
$msg="号码删除成功。";
}else{
  $re10s = Mysql::query("select agentprice from ".PREFIX."_priceset where pricemin<=".$re2r['price2']." and pricemax>=".$re2r['price2']." order by id desc");
  $re10r = Mysql::getarray($re10s);
  if($re10r['agentprice']>0) $agentprice="
一级代理价：".($re2r['price2']+$re10r['agentprice']);

if($re1r['checkmob']==1){
$agentstuff="
底价：".$re2r['price2']."
供应商：".$re2r['supply'];
}

$msg="号码：".$re2r['mobile']."
归属地：".$re2r['province'].$re2r['city']."
运营商：".$re2r['company']."
话费：".$re2r['price3']."
售价：".$re2r['price1']."
上架时间：".date("Y-m-d H:i:s",$re2r['addtime']).
$agentprice."
初始套餐：".$re2r['init']."
预存话费：".$re2r['price4']."
详情：".strip_tags($re2r['detail']).
$agentstuff."

<a href='".self::is_https().$_SERVER['HTTP_HOST']."/mob.php?id=".$re2r['id'].""."'>查看详情</a>

<a href='".self::is_https().$_SERVER['HTTP_HOST']."/"."'>点此进入网站选号</a>";

//

}

$_POST['wid']=$re1r['id'];
$_POST['mobile']=$keyword;
$_POST['addtime']=time();
$_POST['isdel']=$actdel;

Mysql::insert_list(PREFIX."_weixin_query", $_POST, '|wid|mobile|addtime|isdel');
Mysql::query("update ".PREFIX."_weixin_user set lasttime='".time()."' where id='".$re1r['id']."'");
//



  }else{
$msg="此号码未找到
<a href='".self::is_https().$_SERVER['HTTP_HOST']."/"."'>点此进入网站选号</a>";
  }



   return ResponsePassive::text($request['fromusername'], $request['tousername'], $msg);
 }

}
exit();


//
//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['content'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid');



$re1s = Mysql::query("select * from ".PREFIX."_weixin_onclick where ctrler LIKE '%".$keyword."%' ORDER BY RAND() LIMIT 1");
$re1r = Mysql::getarray($re1s);
$type=$re1r['type'];
$inner_id=$re1r['tid'];


if($type=="article"){
$tuwenList = array();
$re2s = Mysql::query("select * from ".PREFIX."_weixin_article where media_id!='' and wx_path!='' and  (id=$inner_id or did=$inner_id) order by compositor asc");
while($re2r = Mysql::getarray($re2s)) {
$title=$re2r['title'];
$description=$re2r['bewrite'];
$pic_url=ROOT."/upload/system/".$re2r['pic'];
$url=ROOT."/app.php?id=".$re2r['id'];
 $tuwenList[] = array(
  "title" => "$title",
  "description" => "$description",
  "pic_url" => "$pic_url",
  "url" => "$url",
 );
}

$len=sizeof($tuwenList);
if(empty($len)){
$content="文章已被删除，或官方未发布！";
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
$item = array();
foreach($tuwenList as $tuwen){
$item[] = ResponsePassive::newsItem($tuwen['title'], $tuwen['description'], $tuwen['pic_url'], $tuwen['url']);
}
return ResponsePassive::news($request['fromusername'], $request['tousername'], $item);
}


}


if($type=="short"){
$re2s = Mysql::query("select * from ".PREFIX."_weixin_short where id=$inner_id");
$re2r = Mysql::getarray($re2s);
$re2r['short']=str_replace('"',"'",$re2r['short']);
$re2r['short']=self::DeleteHtml($re2r['short']);
$content=str_replace("<br>","\n",$re2r['short']);
$content=str_replace("<br/>","\n",$content);
$content=str_replace("<br />","\n",$content);
$content=str_replace("<p>","",$content);
$content=str_replace("</p>","\n\n",$content);
$content=rtrim($content, "\n");
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}



$content = '收到文本';
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 图像
     * @param $request
     * @return array
     */
    public static function image(&$request){

//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['picurl'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid');

$content = '收到图片';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 语音
     * @param $request
     * @return array
     */
    public static function voice(&$request){
	
//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['mediaid'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid');


        if(!isset($request['recognition'])){
            $content = '收到语音';
            return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
        }else{
            $content = '收到语音';
            return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
        }




    }

    /**
     * @descrpition 视频
     * @param $request
     * @return array
     */
    public static function video(&$request){
	
//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['mediaid'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//$_POST['thumbmediaid']=$request['thumbmediaid'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid|thumbmediaid');



        $content = '收到视频';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 视频
     * @param $request
     * @return array
     */
    public static function shortvideo(&$request){
	
//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['mediaid'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//$_POST['thumbmediaid']=$request['thumbmediaid'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid|thumbmediaid');



        $content = '收到小视频';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 地理
     * @param $request
     * @return array
     */
    public static function location(&$request){
	
//$_POST['openid']=$request['fromusername'];
//$_POST['content']=$request['label'];
//$_POST['time']=$request['createtime'];
//$_POST['isred']=0;
//$_POST['msgtype']=$request['msgtype'];
//$_POST['msgid']=$request['msgid'];
//$_POST['location_x']=$request['location_x'];
//$_POST['location_y']=$request['location_y'];
//$_POST['scale']=$request['scale'];
//Mysql::insert_list(PREFIX."_weixin_dialog", $_POST, '|openid|content|time|isread|msgtype|msgid|location_x|location_y|scale');
        $content = '收到上报的地理位置';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 链接
     * @param $request
     * @return array
     */
    public static function link(&$request){
        $content = '收到连接';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 关注
     * @param $request
     * @return array
     */
    public static function eventSubscribe(&$request){

$re1s = Mysql::query("select * from ".PREFIX."_weixin_menu where id=19");
$re1r = Mysql::getarray($re1s);
$name=$re1r['name'];
$event=$re1r['event'];
$type=$re1r['type'];
$inner_id=$re1r['inner_id'];

if($type=="tuwen"){
$tuwenList = array();
$re2s = Mysql::query("select * from ".PREFIX."_weixin_article where media_id!='' and wx_path!='' and (id=$inner_id or did=$inner_id) order by compositor asc");
while($re2r = Mysql::getarray($re2s)) {
$title=$re2r['title'];
$description=$re2r['bewrite'];
$pic_url=ROOT."/upload/system/".$re2r['pic'];
$url=ROOT."/app.php?id=".$re2r['id'];
 $tuwenList[] = array(
  "title" => "$title",
  "description" => "$description",
  "pic_url" => "$pic_url",
  "url" => "$url",
 );
}
$len=sizeof($tuwenList);
if(empty($len)){
$content="文章已被删除，或官方未发布！";
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
$item = array();
foreach($tuwenList as $tuwen){
$item[] = ResponsePassive::newsItem($tuwen['title'], $tuwen['description'], $tuwen['pic_url'], $tuwen['url']);
}
return ResponsePassive::news($request['fromusername'], $request['tousername'], $item);
}
}elseif($type=="short"){
$re2s = Mysql::query("select * from ".PREFIX."_weixin_short where id=$inner_id");
$re2r = Mysql::getarray($re2s);
$re2r['short']=str_replace('"',"'",$re2r['short']);
$re2r['short']=self::DeleteHtml($re2r['short']);
$content=str_replace("<br>","\n",$re2r['short']);
$content=str_replace("<br/>","\n",$content);
$content=str_replace("<br />","\n",$content);
$content=str_replace("<p>","",$content);
$content=str_replace("</p>","\n\n",$content);
$content=rtrim($content, "\n");
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
 $content = '欢迎您关注我们的微信，将为您竭诚服务';
 return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}

}

    /**
     * @descrpition 扫描二维码关注（未关注时）
     * @param $request
     * @return array
     */
    public static function eventQrsceneSubscribe(&$request){
       


$re1s = Mysql::query("select * from ".PREFIX."_weixin_menu where id=19");
$re1r = Mysql::getarray($re1s);
$name=$re1r['name'];
$event=$re1r['event'];
$type=$re1r['type'];
$inner_id=$re1r['inner_id'];

if($type=="tuwen"){
$tuwenList = array();
$re2s = Mysql::query("select * from ".PREFIX."_weixin_article where media_id!='' and wx_path!='' and (id=$inner_id or did=$inner_id) order by compositor asc");
while($re2r = Mysql::getarray($re2s)) {
$title=$re2r['title'];
$description=$re2r['bewrite'];
$pic_url=ROOT."/upload/system/".$re2r['pic'];
$url=ROOT."/app.php?id=".$re2r['id'];
 $tuwenList[] = array(
  "title" => "$title",
  "description" => "$description",
  "pic_url" => "$pic_url",
  "url" => "$url",
 );
}
$len=sizeof($tuwenList);
if(empty($len)){
$content="文章已被删除，或官方未发布！";
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
$item = array();
foreach($tuwenList as $tuwen){
$item[] = ResponsePassive::newsItem($tuwen['title'], $tuwen['description'], $tuwen['pic_url'], $tuwen['url']);
}
return ResponsePassive::news($request['fromusername'], $request['tousername'], $item);
}
}elseif($type=="short"){
$re2s = Mysql::query("select * from ".PREFIX."_weixin_short where id=$inner_id");
$re2r = Mysql::getarray($re2s);
$re2r['short']=str_replace('"',"'",$re2r['short']);
$re2r['short']=self::DeleteHtml($re2r['short']);
$content=str_replace("<br>","\n",$re2r['short']);
$content=str_replace("<br/>","\n",$content);
$content=str_replace("<br />","\n",$content);
$content=str_replace("<p>","",$content);
$content=str_replace("</p>","\n\n",$content);
$content=rtrim($content, "\n");
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
 $content = '欢迎您关注我们的微信，将为您竭诚服务';
 return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}
}

    /**
     * @descrpition 取消关注
     * @param $request
     * @return array
     */
    public static function eventUnsubscribe(&$request){
        $content = '为什么不理我了？';
		Mysql::query("update ".PREFIX."_weixin_user set subscribe=0 where openid='".$request['fromusername']."'");
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }


    /**
     * @descrpition 扫描二维码（已关注时）
     * @param $request
     * @return array
     */
    public static function eventScan(&$request){
        $content = '您已经关注了哦～';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 上报地理位置
     * @param $request
     * @return array
     */
    public static function eventLocation(&$request){
        $content = '收到上报的地理位置';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 点击菜单拉取消息时的事件推送
     * @param $request
     * @return array
     */
    public static function eventClick(&$request){
		//获取该分类的信息
        $eventKey = $request['eventkey'];
		$eventKey=str_replace("key_","",$eventKey);		

		$re1s = Mysql::query("select * from ".PREFIX."_weixin_menu where id=$eventKey");
		$re1r = Mysql::getarray($re1s);
		$name=$re1r['name'];
		$event=$re1r['event'];
		$type=$re1r['type'];
		$inner_id=$re1r['inner_id'];

        $content = '收到点击菜单事件，您设置的key是' . $name.$event.$type.$inner_id;
		


if($type=="tuwen"){
$tuwenList = array();

$re2s = Mysql::query("select * from ".PREFIX."_weixin_article where media_id!='' and wx_path!='' and (id=$inner_id or did=$inner_id) order by compositor asc");
while($re2r = Mysql::getarray($re2s)) {
$title=$re2r['title'];
$description=$re2r['bewrite'];
$pic_url=ROOT."/upload/system/".$re2r['pic'];
$url=ROOT."/app.php?id=".$re2r['id'];
 $tuwenList[] = array(
  "title" => "$title",
  "description" => "$description",
  "pic_url" => "$pic_url",
  "url" => "$url",
 );
}

$len=sizeof($tuwenList);
if(empty($len)){
$content="文章已被删除，或官方未发布！";
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}else{
$item = array();
foreach($tuwenList as $tuwen){
$item[] = ResponsePassive::newsItem($tuwen['title'], $tuwen['description'], $tuwen['pic_url'], $tuwen['url']);
}
return ResponsePassive::news($request['fromusername'], $request['tousername'], $item);
}



}


if($type=="short"){
$re2s = Mysql::query("select * from ".PREFIX."_weixin_short where id=$inner_id");
$re2r = Mysql::getarray($re2s);
$re2r['short']=str_replace('"',"'",$re2r['short']);
$re2r['short']=self::DeleteHtml($re2r['short']);
$content=str_replace("<br>","\n",$re2r['short']);
$content=str_replace("<br/>","\n",$content);
$content=str_replace("<br />","\n",$content);
$content=str_replace("<p>","",$content);
$content=str_replace("</p>","\n\n",$content);
$content=rtrim($content, "\n");
return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}

		
///return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
}

    /**
     * @descrpition 自定义菜单 - 点击菜单跳转链接时的事件推送
     * @param $request
     * @return array
     */
    public static function eventView(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到跳转链接事件，您设置的key是' . $eventKey;
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 扫码推事件的事件推送
     * @param $request
     * @return array
     */
    public static function eventScancodePush(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到扫码推事件的事件，您设置的key是' . $eventKey;
        $content .= '。扫描信息：'.$request['scancodeinfo'];
        $content .= '。扫描类型(一般是qrcode)：'.$request['scantype'];
        $content .= '。扫描结果(二维码对应的字符串信息)：'.$request['scanresult'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 扫码推事件且弹出“消息接收中”提示框的事件推送
     * @param $request
     * @return array
     */
    public static function eventScancodeWaitMsg(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到扫码推事件且弹出“消息接收中”提示框的事件，您设置的key是' . $eventKey;
        $content .= '。扫描信息：'.$request['scancodeinfo'];
        $content .= '。扫描类型(一般是qrcode)：'.$request['scantype'];
        $content .= '。扫描结果(二维码对应的字符串信息)：'.$request['scanresult'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 弹出系统拍照发图的事件推送
     * @param $request
     * @return array
     */
    public static function eventPicSysPhoto(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到弹出系统拍照发图的事件，您设置的key是' . $eventKey;
        $content .= '。发送的图片信息：'.$request['sendpicsinfo'];
        $content .= '。发送的图片数量：'.$request['count'];
        $content .= '。图片列表：'.$request['piclist'];
        $content .= '。图片的MD5值，开发者若需要，可用于验证接收到图片：'.$request['picmd5sum'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 弹出拍照或者相册发图的事件推送
     * @param $request
     * @return array
     */
    public static function eventPicPhotoOrAlbum(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到弹出拍照或者相册发图的事件，您设置的key是' . $eventKey;
        $content .= '。发送的图片信息：'.$request['sendpicsinfo'];
        $content .= '。发送的图片数量：'.$request['count'];
        $content .= '。图片列表：'.$request['piclist'];
        $content .= '。图片的MD5值，开发者若需要，可用于验证接收到图片：'.$request['picmd5sum'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 弹出微信相册发图器的事件推送
     * @param $request
     * @return array
     */
    public static function eventPicWeixin(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到弹出微信相册发图器的事件，您设置的key是' . $eventKey;
        $content .= '。发送的图片信息：'.$request['sendpicsinfo'];
        $content .= '。发送的图片数量：'.$request['count'];
        $content .= '。图片列表：'.$request['piclist'];
        $content .= '。图片的MD5值，开发者若需要，可用于验证接收到图片：'.$request['picmd5sum'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * @descrpition 自定义菜单 - 弹出地理位置选择器的事件推送
     * @param $request
     * @return array
     */
    public static function eventLocationSelect(&$request){
        //获取该分类的信息
        $eventKey = $request['eventkey'];
        $content = '收到点击跳转事件，您设置的key是' . $eventKey;
        $content .= '。发送的位置信息：'.$request['sendlocationinfo'];
        $content .= '。X坐标信息：'.$request['location_x'];
        $content .= '。Y坐标信息：'.$request['location_y'];
        $content .= '。精度(可理解为精度或者比例尺、越精细的话 scale越高)：'.$request['scale'];
        $content .= '。地理位置的字符串信息：'.$request['label'];
        $content .= '。朋友圈POI的名字，可能为空：'.$request['poiname'];
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }

    /**
     * 群发接口完成后推送的结果
     *
     * 本消息有公众号群发助手的微信号“mphelper”推送的消息
     * @param $request
     */
	 
    public static function eventMassSendJobFinish(&$request){
        //发送状态，为“send success”或“send fail”或“err(num)”。但send success时，也有可能因用户拒收公众号的消息、系统错误等原因造成少量用户接收失败。err(num)是审核失败的具体原因，可能的情况如下：err(10001), //涉嫌广告 err(20001), //涉嫌政治 err(20004), //涉嫌社会 err(20002), //涉嫌色情 err(20006), //涉嫌违法犯罪 err(20008), //涉嫌欺诈 err(20013), //涉嫌版权 err(22000), //涉嫌互推(互相宣传) err(21000), //涉嫌其他
        $status = $request['status'];
        //计划发送的总粉丝数。group_id下粉丝数；或者openid_list中的粉丝数
        $totalCount = $request['totalcount'];
        //过滤（过滤是指特定地区、性别的过滤、用户设置拒收的过滤，用户接收已超4条的过滤）后，准备发送的粉丝数，原则上，FilterCount = SentCount + ErrorCount
        $filterCount = $request['filtercount'];
        //发送成功的粉丝数
        $sentCount = $request['sentcount'];
        //发送失败的粉丝数
        $errorCount = $request['errorcount'];
        $content = '发送完成，状态是'.$status.'。计划发送总粉丝数为'.$totalCount.'。发送成功'.$sentCount.'人，发送失败'.$errorCount.'人。';
        return ResponsePassive::text($request['fromusername'], $request['tousername'], $content);
    }
	 
    
	
	
//ERROR
//	public static function eventMassSendJobFinish(&$request){
//        //发送状态，为“send success”或“send fail”或“err(num)”。但send success时，也有可能因用户拒收公众号的消息、系统错误等原因造成少量用户接收失败。err(num)是审核失败的具体原因，可能的情况如下：err(10001), //涉嫌广告 err(20001), //涉嫌政治 err(20004), //涉嫌社会 err(20002), //涉嫌色情 err(20006), //涉嫌违法犯罪 err(20008), //涉嫌欺诈 err(20013), //涉嫌版权 err(22000), //涉嫌互推(互相宣传) err(21000), //涉嫌其他
//	
//        //计划发送的总粉丝数。group_id下粉丝数；或者openid_list中的粉丝数
//        $totalCount = $request['totalCount'];
//        //过滤（过滤是指特定地区、性别的过滤、用户设置拒收的过滤，用户接收已超4条的过滤）后，准备发送的粉丝数，原则上，FilterCount = SentCount + ErrorCount
//        $filterCount = $request['filterCount'];
//        //发送成功的粉丝数
//        $sentCount = $request['sentCount'];
//        //发送失败的粉丝数
//        $errorCount = $request['errorCount'];	
//		$msgid = $request['MsgID'];
//		$createtime = $request['createtime'];
//
//
//foreach ($request as $k=>$v) {
//$c=$c.'key=' . $k . ', value=' . $v.';';
//}
//
//
////$status = $request['status'];
////if($status=='send success'){
////$c=$c.'群发成功，';
////$c=$c.'计划发送'.$filterCount."人，成功(".$sentCount.")人，失败(".$errorCount.")人";
////}elseif($status=='send fail'){
//// $c=$c.'群发失败，';
////}else{
////$c=$c.$status .'。';
////}
////
////
////
////$_POST['msg_id']=$msgid;
////$_POST['time']=$createtime;
////$_POST['message']=$c;
////$condition = 'msg_id='.$msgid; // 条件
////
////Mysql::update_list(PREFIX."_weixin_sender", $_POST, $condition, '|time|message');
//
//
//
//
//
//
//
//
//        $content = '发送完成，状态是'.$status.'。计划发送总粉丝数为'.$totalCount.'。发送成功'.$sentCount.'人，发送失败'.$errorCount.'人。';
//		
//       //return ResponsePassive::text($request['fromusername'], $request['tousername'], $c);
//		return ResponsePassive::text($request['fromusername'], 'oelbjv5ZOUF6I1jHAcY9RIKn5iP8', $c);
//		
//    }

//ERROR END



    /**
     * 群发接口完成后推送的结果
     *
     * 本消息有公众号群发助手的微信号“mphelper”推送的消息
     * @param $request
     */
    public static function eventTemplateSendJobFinish(&$request){
        //发送状态，成功success，用户拒收failed:user block，其他原因发送失败failed: system failed
        $status = $request['status'];
        if($status == 'success'){
            //发送成功
        }else if($status == 'failed:user block'){
            //因为用户拒收而发送失败
        }else if($status == 'failed: system failed'){
            //其他原因发送失败
        }
        return true;
    }


    public static function test(){
        // 第三方发送消息给公众平台
        $encodingAesKey = "abcdefghijklmnopqrstuvwxyz0123456789ABCDEFG";
        $token = "pamtest";
        $timeStamp = "1409304348";
        $nonce = "xxxxxx";
        $appId = "wxb11529c136998cb6";
        $text = "<xml><ToUserName><![CDATA[oia2Tj我是中文jewbmiOUlr6X-1crbLOvLw]]></ToUserName><FromUserName><![CDATA[gh_7f083739789a]]></FromUserName><CreateTime>1407743423</CreateTime><MsgType><![CDATA[video]]></MsgType><Video><MediaId><![CDATA[eYJ1MbwPRJtOvIEabaxHs7TX2D-HV71s79GUxqdUkjm6Gs2Ed1KF3ulAOA9H1xG0]]></MediaId><Title><![CDATA[testCallBackReplyVideo]]></Title><Description><![CDATA[testCallBackReplyVideo]]></Description></Video></xml>";


        $pc = new Aes\WXBizMsgCrypt($token, $encodingAesKey, $appId);
        $encryptMsg = '';
        $errCode = $pc->encryptMsg($text, $timeStamp, $nonce, $encryptMsg);
        if ($errCode == 0) {
            print("加密后: " . $encryptMsg . "\n");
        } else {
            print($errCode . "\n");
        }

        $xml_tree = new \DOMDocument();
        $xml_tree->loadXML($encryptMsg);
        $array_e = $xml_tree->getElementsByTagName('Encrypt');
        $array_s = $xml_tree->getElementsByTagName('MsgSignature');
        $encrypt = $array_e->item(0)->nodeValue;
        $msg_sign = $array_s->item(0)->nodeValue;

        $format = "<xml><ToUserName><![CDATA[toUser]]></ToUserName><Encrypt><![CDATA[%s]]></Encrypt></xml>";
        $from_xml = sprintf($format, $encrypt);

// 第三方收到公众号平台发送的消息
        $msg = '';
        $errCode = $pc->decryptMsg($msg_sign, $timeStamp, $nonce, $from_xml, $msg);
        if ($errCode == 0) {
            print("解密后: " . $msg . "\n");
        } else {
            print($errCode . "\n");
        }
    }

}
