<?php

/**
 * 后台联系我们程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-20
 */
require_once('purview.php'); // 后台安全权限文件
require_once('../include/function.php'); // 调用函数库
require_once('page.system.php'); // 调用分页类
require_once('../include/uploadfile.class.php'); // 调用上传类
require_once('round.php'); // 调用分页类


/**
 +-------------------------------------------------------------------
 * 主体处理程序 $act
 +-------------------------------------------------------------------
 * list  数据列表
 * view  详细资料
 * create  创建联系我们
 * createsave  创建联系我们提交
 * edit  编辑列表
 * editsave  编辑联系我们提交
 * groupconfirm 批量处理确认
 * group 批量处理
 * delconfirm 确认删除
 * del 正式删除
 +-------------------------------------------------------------------
 */
$act = empty($_GET['act']) ? 'list' : $_GET['act'];


function rounds(){
global $db,$prefix;
$str_tmp="<?php\r\n"; //得到php的起始符。$str_tmp将累加
$str_end="?>"; //php结束符
$re1s = $db->query("SELECT * FROM {$prefix}_priceset ORDER BY pricemin asc");
$str_tmp.='function getrond($price,$isopen){';
$str_tmp.="\r\n";

$str_tmp.='if(empty($isopen)) return 0;';
$str_tmp.="\r\n";
$str_tmp.='switch($price) {';
$str_tmp.="\r\n";

while($re1r = $db->getarray($re1s)) {
  $str_tmp.='case $price>='.$re1r['pricemin'].' && $price<='.$re1r['pricemax'].':';
  $str_tmp.="\r\n";
  $str_tmp.="return ".$re1r['addprice'].'+$price;';
  $str_tmp.="\r\n";
  $str_tmp.="break;";
  $str_tmp.="\r\n";
}



$str_tmp.='default:';$str_tmp.="\r\n";
$str_tmp.='return 0;';$str_tmp.="\r\n";
$str_tmp.="break;";$str_tmp.="\r\n";




$str_tmp.="}";
$str_tmp.="\r\n";
$str_tmp.="}";
$str_tmp.="\r\n";
$str_tmp.=$str_end; //加入结束符
$fp=fopen("round.php","w"); //写方式打开文件
fwrite($fp,$str_tmp); //存入内容
fclose($fp); //关闭文件
}



$sf="cache.php"; //文件名
if(!file_exists($sf) or date("Ymd",time()) > date("Ymd",filemtime($sf))){
 $re1s = $db->query("SELECT supply, Count(id) as count FROM {$prefix}_mobiles where supply!='' GROUP BY supply");

while($re1r = $db->getarray($re1s)) {
 $suplist[] = smarrayall($re1r);
}
$suplize=serialize($suplist);

$str_tmp="<?php\r\n"; //得到php的起始符。$str_tmp将累加
$str_end="?>"; //php结束符
$str_tmp.="return '".$suplize."';";
$str_tmp.="\r\n";
$str_tmp.=$str_end; //加入结束符
$fp=fopen($sf,"w"); //写方式打开文件
fwrite($fp,$str_tmp); //存入内容
fclose($fp); //关闭文件 
}else{
 $suplize=include_once($sf);
}

$pet = unserialize($suplize);
$smarty->assign('pet', $pet);



switch($act) {

case 'setadd':
 	 	 mysql_query("update {$prefix}_setup set setadd=".$_POST['setadd']." where id = 1");
 	 	 $res['code']=0;
	 	 $res['msg']='设置成功';
		 exit(json_encode($res));
break;
case 'priceset':
 if($_POST){
   foreach ($_POST as $key => $val) {
    if(!is_numeric($val) and $key!='field' and $key!='model'){
	 	 $res['code']=1;
	 	 $res['msg']='失败了：请输入数字型';
		 exit(json_encode($res));
	}
   }
   
  if($_POST['id']>0){
   if($_POST['model']=='del'){
         mysql_query("delete from {$prefix}_priceset where id =".$_POST['id']);
         $res['code']=0;
	 	 $res['msg']='删除成功';
		 rounds();
		 exit(json_encode($res));
   }
   if($_POST['model']=='edit'){
    mysql_query("update {$prefix}_priceset set pricemin=".$_POST['pricemin'].",pricemax=".$_POST['pricemax'].",addprice=".$_POST['addprice']." where id = ".$_POST['id']);
	rounds();
   }
  }else{
    mysql_query("insert into {$prefix}_priceset SET pricemin=".$_POST['pricemin'].",pricemax=".$_POST['pricemax'].",addprice=".$_POST['addprice']);
	rounds();
  }
	 	 $res['code']=0;
	 	 $res['msg']='操作成功';
		 exit(json_encode($res));
 }







break;
case 'priceget':


	 
	 
	 $res['code']=0;
	 $res['msg']='';
	 $res['data'][0]['id']=0;
	 $res['data'][0]['pricemin']="";
	 $res['data'][0]['pricemax']="";
	 $res['data'][0]['addprice']="";
		$re1s = $db->query("select * from {$prefix}_priceset order by pricemin asc");
		while($re1r = $db->getarray($re1s)) {
		    $res['data'][]=$re1r;
		}
exit(json_encode($res));
break;
   case 'areacount':
   $msg="";
    if($_GET['getdata']==1){
	 $page =empty($_GET['page'])?1:$_GET['page'];
	 $perpage = empty($_GET['limit'])?20:$_GET['limit'];
	 $area=$_GET['area'];
	 $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数
if(empty($area)){
$dupsql="SELECT province as area, Count(id) as count FROM {$prefix}_mobiles  GROUP BY area";
$tal     = $db->getarray($db->query("select COUNT(area) as total from ($dupsql) as dup"));
}else{
$dupsql="SELECT city as area, Count(id) as count FROM {$prefix}_mobiles where province='".$area."' GROUP BY area";
$tal     = $db->getarray($db->query("select COUNT(area) as total from ($dupsql) as dup"));
}
$total   = $tal['total'];
        $re1s = $db->query("$dupsql order by count desc limit $pbegin, $perpage");
		$i=0;
		while($re1r = $db->getarray($re1s)){
		 if($area){$msg.='<tr><td>'.$re1r['area'].'</td><td>'.$re1r['count'].'</td></tr>';}
           $res['data'][$i]['area']=$re1r['area'];
		   $res['data'][$i]['count']=$re1r['count'];
		   $i++;
}
		

if($area){
$msg='<div class="layui-card-body"><table class="layui-table"><colgroup><col><col></colgroup><thead><tr><th>城市名称</th><th>统计数量</th></tr></thead><tbody>'.$msg.'</tbody></table></div>';
echo $msg;
exit();
}	
			 

	 $res['code']=0;
	 $res['count']=$total;
	 $res['msg']='';
	 exit(json_encode($res));
	}
   break;



	case 'deldup':
	
	
	


//select * from php_mobiles a where (a.mobile) in (select mobile from php_mobiles group by mobile having count(*) > 1)
$dupsql="SELECT COUNT(*) as repetitions, id,mobile from {$prefix}_mobiles GROUP BY mobile HAVING repetitions > 1";

if($_GET['mod']=='process'){


	   

	   
	   
	   

$delsql="select t.id from (select id from {$prefix}_mobiles where mobile in(select mobile from tmp_uidall) and id not in(select id from tmp_uid)) t";


mysql_query("create TEMPORARY TABLE tmp_uid as (select id,mobile,min(price1) as price1 from (select id,mobile,price1 from {$prefix}_mobiles order by price1 asc) b group by mobile having count(id) > 1);");
mysql_query("create TEMPORARY TABLE tmp_uidall as (select mobile from {$prefix}_mobiles group by mobile having count(mobile) > 1)");
mysql_query("delete from {$prefix}_tiny_mobiles where id in($delsql)");
mysql_query("delete from {$prefix}_mobiles where id in($delsql)");



//create TEMPORARY TABLE tmp_uid as (select id,mobile,min(price1) as price1 from php_mobiles group by mobile having count(id) > 1);
//create TEMPORARY TABLE tmp_uidall as (select mobile from php_mobiles group by mobile having count(id) > 1);
//select id from php_mobiles where mobile in(select mobile from tmp_uidall) and price1 not in(select price1 from tmp_uid);
//
//
//
//select * FROM php_mobiles WHERE mobile IN (SELECT mobile FROM (SELECT mobile FROM php_mobiles GROUP BY mobile HAVING COUNT(mobile)>1) e)
// AND price1 NOT IN (SELECT price1 FROM (SELECT MIN(price1) AS price1 FROM php_mobiles GROUP BY mobile HAVING COUNT(mobile)>1) t)
// 
// 
// 
//select id,mobile,min(price1) as price1 from php_mobiles group by mobile HAVING COUNT(mobile)>1;




//echo $db->del("");
//echo $db->del("");
//
//echo "delete from {$prefix}_tiny_mobiles where id in($delsql)";


	   
	   
		$message = '重复号码删除，正在返回.';
		$jumpurl = 'mobile.php?act=deldup'; // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
}else{
	 if($_POST){
$tal     = $db->getarray($db->query("select COUNT(id) as total from ($dupsql) as dup"));
$total   = $tal['total'];
	 $time_end = get_microtime();
     $ptime = $time_end - $time_start;
	  die("花费 ".sprintf("%.2f", $ptime)." 秒执行完毕，共有".$total."个号码重复");
	 }
}

	break;
	
	
	
	
	case 'records':

$id=$_GET['id'];
if($id>0){
		$re1s = $db->query("select * from {$prefix}_csv_records where id = '$id'");
		$re1r = $db->getarray($re1s);
		die($re1r['failinfo']);
}

        $perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数
		$page    = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数
		$pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据
		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_csv_records order by id desc")); // 总记录条数
		$total   = $tal['total'];

		// - 输出列表

		$re1s = $db->query("select * from {$prefix}_csv_records order by id desc limit $pbegin,$perpage");
		while($re1r = $db->getarray($re1s)) {
		    $re1r['addtime']=date("Y-m-d H:i:s",$re1r['addtime']);
			$records_list[] = smarrayall($re1r);
		}
		$smarty->assign('records_list', $records_list);

		// - 分页

		$fpage = new page(array('total'=>$total, 'perpage'=>$perpage)); // 调用分页
		$smarty->assign('page', $fpage->show(2)); // 输出分页
		$smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回




	break;
	
	case 'recordsdel':
      $moderate  = $_POST['moderate'];

		
		foreach ($moderate as $val) {
		
		$re1s = $db->query("select * from {$prefix}_csv_records where id = '$val'");
		$re1r = $db->getarray($re1s);
		if($re1r['file']) unlink('../upload/system/csv/'.$re1r['file']);
        
		
		$db->del("delete from {$prefix}_csv_records where id='$val'");
		

		
		$db->del("delete from {$prefix}_tiny_mobiles where id in( select id from (select id from php_mobiles where csvid='$val') a)");
		$db->del("delete from {$prefix}_mobiles where id in( select id from (select id from php_mobiles where csvid='$val') b)");
		}
		
		
		$message = '上传日志删除成功，正在返回.';
		$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();
	break;
	case 'excle':








	
mysql_query("insert into {$prefix}_mobiles SET ".implode($sqltext,","));
	 

	 if($_POST){

$filename=$_POST['filename'];

if($filename){
$recid=$_POST['id'];
$offset=$_POST['offset'];
$pagesize=10000;

$data = HELPER::csv_get_lines($filename, $pagesize, $offset);

if(empty(sizeof($data))){
$msg['code']=1;
$msg['msg']="已经完成所有数据导入";
exit(json_encode($msg));
}


$x=0;
$sql="";
$success=0;
$fail=0;
$failinfo="";
$b=array("mobile","price1","price2","price3","price4","detail","init","bewrite","supply","batch");

$data=array_filter($data); 

$curid     = $db->getarray($db->query("select auto_increment from information_schema.tables where table_schema='{$db_database}' and table_name='{$prefix}_mobiles'"));
$curid   = $curid['auto_increment'];



foreach($data as $key=>$value){

if(HELPER::not_mobile($value[0])){
$k=$curid+$key;
 foreach($value as $key_1=>$value_1){
  if($b[$key_1]) $sqltext[$k][$key_1]="'".HELPER::retcoding($value_1)."'";
 }

 $sqltext[$k]['1']=is_numeric($value['1'])?$value['1']:getrond($value['2'],$setup['setadd']);
 $sqltext[$k]['addtime']=time();
 $sqltext[$k]['id']=$k;
 $sqltext[$k]['csvid']=$recid;
//mysql_query("insert into {$prefix}_mobiles SET ".implode($sqltext,","));
$value=$value[0];
$tiny[$k]['id']=$k;
$tiny[$k]['d1']=substr($value, 0,1);
$tiny[$k]['d2']=substr($value, 1,1);
$tiny[$k]['d3']=substr($value, 2,1);
$tiny[$k]['d4']=substr($value, 3,1);
$tiny[$k]['d5']=substr($value, 4,1);
$tiny[$k]['d6']=substr($value, 5,1);
$tiny[$k]['d7']=substr($value, 6,1);
$tiny[$k]['d8']=substr($value, 7,1);
$tiny[$k]['d9']=substr($value, 8,1);
$tiny[$k]['d10']=substr($value, 9,1);
$tiny[$k]['d11']=substr($value, 10,1);
//$db->insert_list("{$prefix}_tiny_mobiles", $_POST, '|id|d1|d2|d3|d4|d5|d6|d7|d8|d9|d10|d11');
$success++;
}else{
$fail++;
$failinfo.="第".($offset+$key)."行[".$value[0]."]号段暂不支持<Br>";
}
$x++;
}




foreach($sqltext as $key=>$value){
 $mainsql=$mainsql."(".implode($value,",")."),";
}
$mainsql=rtrim($mainsql,",");

foreach($tiny as $key=>$value){
 $tinysql=$tinysql."(".implode($value,",")."),";
}
$tinysql=rtrim($tinysql,",");



mysql_query("insert into {$prefix}_mobiles(mobile,price1,price2,price3,price4,detail,init,bewrite,supply,batch,addtime,id,csvid) VALUES ".$mainsql);
mysql_query("insert into {$prefix}_tiny_mobiles(id,d1,d2,d3,d4,d5,d6,d7,d8,d9,d10,d11) VALUES ".$tinysql);




$time_end = get_microtime();
$ptime = $time_end - $time_start;
$db->update("update {$prefix}_csv_records set success=success+$success,fail=fail+$fail,usetime=usetime+".sprintf("%.5f", $ptime).",total=total+".$x.",failinfo=failinfo+'".$failinfo."' where id = $recid");

mysql_close($db->link);
$msg['code']=0;
$msg['msg']="";
$msg['data']['src']=$filename;
$msg['data']['id']=$recid;
$msg['data']['x']=$x;
$msg['data']['offset']=$offset+$pagesize;
exit(json_encode($msg));
}

	  set_time_limit(0);//防止超时
      ini_set("memory_limit", "512M");//防止内存溢出
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('csv'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/csv/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

$_POST['file']  = $uploadList['file'];
$_POST['addtime']  = time();
$db->insert_list("{$prefix}_csv_records", $_POST, '|file|addtime');
$id=$db->getid();
$msg['code']=0;
$msg['msg']="";
$msg['data']['id']=$id;
$fp = file($upload->savePath.$uploadList['file'],FILE_SKIP_EMPTY_LINES); 
$msg['data']['lines']=count($fp)-3-1;
$msg['data']['src']=$upload->savePath.$uploadList['file'];
exit(json_encode($msg));
} else {
 $message = $upload->getErrorMsg();
}
unlink($sf);




$smarty->assign('message', "导入成功，正在转向计算运属，请稍候..."); // 跳转消息
$smarty->assign('jumpurl', "mobile.php?act=apilist"); // 跳转url
$smarty->assign('jumptime', 2); // 跳转时间
$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
exit();


	 }
	break;


	case 'getdata':

require_once('../include/patten.php');
//exit($addsql);

	 $page =empty($_GET['page'])?1:$_GET['page'];
	 $perpage = empty($_GET['limit'])?20:$_GET['limit'];
	 $pbegin  = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

if($parttensql){
//die("select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql order by t.id desc limit $pbegin, $perpage");
 if(empty($_REQUEST['mod'])){
	 $re1s = $db->query("select m.* from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql order by t.id desc limit $pbegin, $perpage");
 }else{$upsql="select m.id from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql";}
	 $tal     = $db->getarray($db->query("select COUNT(t.id) as total from {$prefix}_tiny_mobiles t inner join {$prefix}_mobiles m on t.id=m.id where ($parttensql) $addsql")); // 总记录条数
}else{
 if(empty($_REQUEST['mod'])){
	 $re1s = $db->query("select m.*,from_unixtime(m.addtime,'%Y-%m-%d') as addtime, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql order by m.id desc limit $pbegin, $perpage");
 }else{$upsql="select m.id, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql";}
	 $tal     = $db->getarray($db->query("select COUNT(m.id) as total from {$prefix}_mobiles m  $addsql")); // 总记录条数
}



	 $total   = $tal['total'];
	 



 
 
 
	 
	 
if($_REQUEST['mod']=="modall"){
 if($_REQUEST['action']=="detail"){
   $detail=$_REQUEST['detail'];
   $db->update("UPDATE php_mobiles SET detail = '".$detail."' WHERE id IN (SELECT id FROM (".$upsql.") t1)");
 }elseif($_REQUEST['action']=="pricebtn"){
   $price=$_REQUEST['price'];
   $PriceOperator=$_REQUEST['PriceOperator'];
   $db->update("UPDATE php_mobiles SET price1 = price1 ".$PriceOperator.$price." WHERE id IN (SELECT id FROM (".$upsql.") t1)");
 }elseif($_REQUEST['action']=="supplybtn"){
   $supplytext=$_REQUEST['supplytext'];
   $db->update("UPDATE php_mobiles SET supply = '".$supplytext."' WHERE id IN (SELECT id FROM (".$upsql.") t1)");
   unlink($sf);
 }
 elseif($_REQUEST['action']=="supplydel"){
// echo "delete from {$prefix}_tiny_mobiles WHERE id IN (SELECT id FROM (".$upsql.") t1)";
// exit();
   $db->del("delete from {$prefix}_tiny_mobiles WHERE id IN (SELECT id FROM (".$upsql.") t1)");
   $db->del("delete from {$prefix}_mobiles WHERE id IN (SELECT id FROM (".$upsql.") t1)");

   unlink($sf);
 }
 
 exit('共有 <span style="font-size:2em;" class="layui-text-red"><strong id="modnum">'.$total.'</strong></span> 符合上述查询条件，你可以接着执行下列指操作');
}






unset($res);
	 while($re1r = $db->getarray($re1s)) {
	  $re1r['mobile']=HELPER::fix_mobile($re1r['mobile']);
	  //"<h3><span class='layui-text-red'>".$re1r['mobile']."</span></h3>";
	  $res['data'][]=$re1r;
	 }
	 $res['code']=0;
	 $res['count']=$total;
	 $res['msg']='';
	 exit(json_encode($res));
	break;
	
case 'batch':
 $mod=$_POST['mod'];
 $id=$_POST['id'];
if(empty($mod) or empty($id)) die();
$id=implode(",",$id);
switch($mod){
 case 'del':
   $db->del("delete from {$prefix}_mobiles where id in($id)");
   $db->del("delete from {$prefix}_tiny_mobiles where id in($id)");
 break;
 case 'sale':
   $db->update("update {$prefix}_mobiles set issale=1 where id in($id)");
 break;
 case 'nosale':
   $db->update("update {$prefix}_mobiles set issale=0 where id in($id)");
 break;
 case 'recom':
   $db->update("update {$prefix}_mobiles set isrecom=1 where id in($id)");
 break;
 case 'norecom':
   $db->update("update {$prefix}_mobiles set isrecom=0 where id in($id)");
 break;
}
$msg['code']=0;
$msg['msg']='操作成功';
exit(json_encode($msg));
 
break;

	case 'apilist':

if($_POST){
$perpage=10;
$client = new GuzzleHttp\Client();
$re1s = $db->query("select * from {$prefix}_mobiles where company='' or province='' order by id desc limit 0,$perpage");
while($re1r = $db->getarray($re1s)) {
$mobile[$re1r['id']]=$client->getAsync('http://apis.juhe.cn/mobile/get?phone='.trim($re1r['mobile']).'&key=64ed7a1c13116be1ea29241908adfcfb');
}



// 等待所有请求完成
$promises=$mobile;
$results = GuzzleHttp\Promise\unwrap($promises);

// 查看请求结果
$i=0;
foreach($mobile as $key=>$value)
{
$company=$province='未知';
$i++;
 $res=$results[$key];
 
 if($res->getStatusCode()==200){
  
  $r=$res->getBody();
  
  $r=json_decode($r,true);

  
  $r=$r['result'];
  
  $r['company']=empty($r['company'])?$company:$r['company'];
  $r['province']=empty($r['province'])?$province:$r['province'];
  
  if($r['company']!='移动' and $r['company']!='联通' and $r['company']!='电信' and $r['company']!='未知') $r['company']='虚商';
  
  $db->update("update {$prefix}_mobiles set company='".$r['company']."',province='".$r['province']."',city='".$r['city']."' where id=".$key);
 }
}

$msg['code']=0;
$msg['msg']='';
$msg['i']=$i;
exit(json_encode($msg));


}else{

if($_GET['unknown']){
$db->query("update {$prefix}_mobiles set company='',province='' where company='未知' or province='未知'");
}


 $tal = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where company='' or province=''"));
 $total   = $tal['total'];
 $smarty->assign('total', $total);
}
		

		break;
		

		
		
	case 'list':




		$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_mobiles")); // 总记录条数
		$total   = $tal['total'];
        $smarty->assign('total', $total);
		




		$taled     = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where company='未知' or province='未知' or company='' or province=''"));

		$totaled   = $taled['total'];
		$smarty->assign('totaled', $totaled);
		
		
		break;

	case 'dopost':

$id=$_GET['id'];
if($id>0){
 		$re1s = $db->query("select * from {$prefix}_mobiles where id = '$id'");
		$re1r = $db->getarray($re1s);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

}

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		break;

case 'checkmob':

$str="";
$res['code']=0;
$res['msg']="";
$mobile = $_POST['mobile'];
$mobile = explode("\n", $mobile);
$mobile=array_filter($mobile);
//$mobile = explode(PHP_EOL, $mobile);


$unique_arr = array_unique ($mobile);
    // 获取重复数据的数组   
$repeat_arr = array_diff_assoc( $mobile, $unique_arr );
$repeat_arr = array_unique($repeat_arr);
$repeat_arr = array_values($repeat_arr);

if(sizeof($repeat_arr)>0){
 $str="以下手机号码重复了：".implode(" , ",$repeat_arr);
 $res['code']=1;
 $res['msg']=$str;
exit(json_encode($res));
}


	
foreach ($mobile as $key => $value) {
 if(!HELPER::not_mobile($value)){
  $str=$str.$value." . ";
 }
}

if($str){
 $str="不是有效的电话号码：".$str;
 $res['code']=1;
 $res['msg']=$str;
}

exit(json_encode($res));



break;

	case 'dopostsave':
//13751713244
//13751713241
//13751713242
//13751713243

$id=$_POST['id'];
if($id>0){
$condition = 'id='.$id; // 条件
$db->update_list("{$prefix}_mobiles", $_POST, $condition, '|mobile|price1|price2|price3|price4|detail|init|bewrite|supply|batch|company|province|city');
$jumpurl="mobile.php?act=list";
}else{
$_POST['addtime'] = time();
$mobile = $_POST['mobile'];
$mobile = explode("\n", $mobile);
$mobile=array_filter($mobile);
foreach ($mobile as $key => $value) {
$_POST['mobile']=trim($value);
$_POST['price1']=is_numeric($_POST['price1'])?$_POST['price1']:getrond($_POST['price2'],$setup['setadd']);
$db->insert_list("{$prefix}_mobiles", $_POST, '|mobile|price1|price2|price3|price4|detail|init|bewrite|supply|batch|addtime');
$_POST['id']=$db->getid();
$_POST['d1']=substr($value, 0,1);
$_POST['d2']=substr($value, 1,1);
$_POST['d3']=substr($value, 2,1);
$_POST['d4']=substr($value, 3,1);
$_POST['d5']=substr($value, 4,1);
$_POST['d6']=substr($value, 5,1);
$_POST['d7']=substr($value, 6,1);
$_POST['d8']=substr($value, 7,1);
$_POST['d9']=substr($value, 8,1);
$_POST['d10']=substr($value, 9,1);
$_POST['d11']=substr($value, 10,1);
$db->insert_list("{$prefix}_tiny_mobiles", $_POST, '|id|d1|d2|d3|d4|d5|d6|d7|d8|d9|d10|d11');
}
$jumpurl="mobile.php?act=apilist";
}
unlink($sf);
		$smarty->assign('message', "手机号码录入成功"); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		
		
		

exit();


		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'contact.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

		// - 设定参数
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

				// - 插入数据表
				$db->insert_list("{$prefix}_contact", $_POST, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_pic|tk_pic|en_pic|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');
				$message = $cn_title.'已经添加成功,正在返回联系我们列表!';
				$jumpurl = 'contact.php?act=list'; // 成功后跳转回
			} else {
				$message = $upload->getErrorMsg();
			}
		}
		// 跳转
		
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'edit':

		// - 安全检查、变量设置

		$id   = f_int($_GET['id']);
		$url = $_GET['url'];
		$smarty->assign('id', $id); // 定义显示url
		$smarty->assign('url', $url); // 定义显示url

		$cn   = $_POST['tj']==1 ? $_POST['cn'] : $_SESSION['cn'];
		$tk   = $_POST['tj']==1 ? $_POST['tk'] : $_SESSION['tk'];
		$en   = $_POST['tj']==1 ? $_POST['en'] : $_SESSION['en'];
		$html = $_POST['tj']==1 ? $_POST['html'] : $_SESSION['html'];

		$smarty->assign('cn', $cn); // 简
		$smarty->assign('tk', $tk); // 繁
		$smarty->assign('en', $en); // 英
		$smarty->assign('html', $html); // 用来控制可视化编辑器

		// - 输出编辑列表
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['timed'] = date("Y-m-d",$re1r[time]);
		$re1r['timet'] = date("H:i:s",$re1r[time]);
		$editlist = smarrayall($re1r);
		$smarty->assign('edit', $editlist); // 定义显示数组

		break;

	case 'editsave':

		// - 安全检查、变量设置
		$id       = f_int($_POST['id']);
		$cn_title = $_POST['cn_title']; // 简体标题
		$tk_title = $_POST['tk_title']; // 繁体标题
		$en_title = $_POST['en_title']; // 英文标题
		$jumpurl = 'contact.php?act=create'; // 跳转链接，默认返回
		if (empty($cn_title) && empty($tk_title) && empty($en_title)) {
			$message = '标题不能为空';
		} else {

			// - 上传文件
			$upload = new UploadFile();
			$up = 1; // 上传状态 1 成功 0 失败
			$upload->maxSize  = -1 ; // 设置上传文件大小
			$upload->allowExts  = array('gif','jpg','png','jpeg'); // 设置上传文件类型
			$upload->savePath =  '../upload/system/'; // 设置附件上传目录
			$upload->saveRule =  'create_guid'; // 上传文件命名规则

			// - 执行上传操作
			if (!$upload->upload()) { // 捕获上传异常
				if ($upload->nerror!=4) { // 上传文件如果不为空
					$up = 0; // 上传状态 1 成功 0 失败
				}
			} else {
				$uploadList = $upload->getUploadFileInfo();	// 取得成功上传的文件信息
			}

			if($up == 1) { // 如果上传成功

				// - 设定参数
				$_POST['time'] = time();
				$condition = 'id='.$id; // 条件
				
				
				// - 编辑数据
				$db->update_list("{$prefix}_contact", $_POST, $condition, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');
				$message = $cn_title.'已经编辑成功,正在返回!';
				$jumpurl = base64_decode($_GET['url']); // 成功后跳转回

			} else {
				$message = $upload->getErrorMsg();
			}

		}
		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'view':

		// - 安全检查
		$id = f_int($_GET['id']);

		// - 输出列表
		$re1s = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r = $db->getarray($re1s);
		$re1r['time'] = date("Y-m-d H:s" ,$re1r['time']);
		$viewlist = smarrayall($re1r);
		$smarty->assign('view', $viewlist); // 定义显示数组

		break;

	case 'groupconfirm':

		// - 设定参数
		$url       = $_GET['url'];
		$operation = $_POST['operation'];
		$moderate  = $_POST['moderate'];
		if ($operation == 'available') {
			$operationtxt = '<font color=#0066ff>显示</font>';
		} elseif ($operation == 'del') {
			$operationtxt = '<font color=#FF5B5B>删除</font>';
		}
		if (empty($moderate)) {
			$smarty->assign('message', '您没有选择任选项,请返回重新选择!'); // 跳转消息
			$smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url
			$smarty->assign('jumptime', 2); // 跳转时间
			$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
			exit();
		}
		foreach ($moderate as $val) {
			$moderatelist = $moderatelist.$val.',';
			$re1s         = $db->query("select * from {$prefix}_contact where id = '$val'");
			$re1r         = $db->getarray($re1s);
			$message     .= '确认要'.$operationtxt.$re1r['cn_title'].'吗..<br>';
		}
		$moderatelist = substr($moderatelist, 0, -1);

		$action  = 'contact.php?act=group&operation='.$operation.'&moderatelist='.$moderatelist.'&url='.$url;

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'group':

		// - 设定参数
		$operation    = $_GET['operation'];
		$moderatelist = $_GET[moderatelist];
		$moderate     = explode(",",$moderatelist);

		// - 操作
		if ($operation == 'available') { // 选择可用操作
			$operationtxt = '<font color=#0066ff>显示</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_contact where id = '$val'");
				$re1r = $db->getarray($re1s);
				if ($re1r['available'] == 0) {
					$db->update("update {$prefix}_contact set available=1 where id='$val'");
				} else {
					$db->update("update {$prefix}_contact set available=0 where id='$val'");
				}
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		} elseif ($operation == 'del') { // 选择删除操作
			$operationtxt = '<font color=#FF5B5B>删除</font>';
			foreach ($moderate as $val) {
				$re1s = $db->query("select * from {$prefix}_contact where id = '$val'");
				$re1r = $db->getarray($re1s);
				$db->del("delete from {$prefix}_contact where id='$val'");
				$message .= $re1r['cn_title'].'已经'.$operationtxt.'操作成功..<br>';
			}
		}

		// 跳转
		$jumpurl = base64_decode($_GET['url']); // 跳转回路径
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;

	case 'delconfirm':

		$id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$action  = 'contact.php?act=del&id='.$id.'&page='.$page.'&url='.$url;
		$message = '确认要删除'.$re1r['cn_title'].'吗';

		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('action', $action); // 跳转url
		$smarty->display('skins/'.$b_skins.'/zt_confirm.html');
		exit();

		break;

	case 'del':

		// 提交示例contact.php?act=del&id=5
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_contact where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['cn_title'].'已经被删除,正在返回!';
		$jumpurl = base64_decode($_GET['url']);
		// 删除操作
		$db->del("delete from {$prefix}_contact where id='$id'");

		// 跳转
		$smarty->assign('message', $message); // 跳转消息
		$smarty->assign('jumpurl', $jumpurl); // 跳转url
		$smarty->assign('jumptime', 2); // 跳转时间
		$smarty->display('skins/'.$b_skins.'/zt_messjump.html');
		exit();

		break;
}

/**
 +-------------------------------------------------------------------
 * 调用联系我们文件
 +-------------------------------------------------------------------
 */
// 程序结束时间
$smarty->assign('ptime', ptime($time_start));
$smarty->assign('act', $act);
$smarty->display('skins/'.$b_skins.'/zt_mobile.html');
?>