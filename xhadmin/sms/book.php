<?php
/**
 * 后台配置程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-05-22
 */
//error_reporting(0);

function checkMob($str){
global $b_skins,$smarty;
$str=str_replace("\t","",$str);
if(!preg_match("/^1[34578]\d{9}$/", $str)){
showMsg($str."：不是有效的手机号码，请重新复核。",$_SERVER['HTTP_REFERER'],$jumptime=2);
}
}



switch($act) {
	case 'list':
	  $re1s = $db->query("select * from {$prefix}_sms_phone_dir order by time desc");
      while($re1r=$db->getarray($re1s)){
	   $re1r['num']=$db->getcount("select id from {$prefix}_sms_phone where did=".$re1r['id']);
	   $book_list[] = smarrayall($re1r);
	  }
	  $smarty->assign("book_list", $book_list);
	break;
	
	case 'excle';
$id=$_GET['id'];
$re1s = $db->query("select * from {$prefix}_sms_phone where did=$id order by id asc");
while($re1r = $db->getarray($re1s)) {
$phone=iconv('utf-8','gb2312',$re1r['phone'])."\t";
$str .= $phone."\n";
}

$re1s = $db->query("select title from {$prefix}_sms_phone_dir where id=$id");
$re1r = $db->getarray($re1s);
$filename = $re1r['title'].'.csv'; //设置文件名   
export_csv($filename,$str); //导出
exit();
	break;
	
	case 'ctrl':
	 $id=$_GET['id'];
	 if(!empty($id)){
      $re1s = $db->query("select * from {$prefix}_sms_phone_dir where id=$id");
      $re1r = $db->getarray($re1s);
	  $edit = smarrayall($re1r);
	  $smarty->assign("edit", $edit);
	  
	  $re1s = $db->query("select * from {$prefix}_sms_phone where did=$id");
	  while($re1r=$db->getarray($re1s)){
	   $tel_list[] = smarrayall($re1r);
	  }
	  $smarty->assign("tel_list", $tel_list);
	  

$tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_sms_phone where did=".$id));
$e   = $tal['total'];
$smarty->assign("e", $e);
			   
	  
	 }
	break;
	
	case 'ctrlsave':
	 $id=$_POST['id'];
     if(empty($_POST['title'])){
	 Header("Location: sms.php?model=book");
	 exit();
	 }

	  if(empty($id)){
	  $fname = $_FILES['MyFile']['name'];
	   if($fname){
	   $filedir="files/".time().".csv";
	   $newfile=dirname(__FILE__)."/".$filedir;
	   $do = copy($_FILES['MyFile']['tmp_name'],$newfile);
	   $handle=fopen("$newfile","r");
       $ckfile=fopen("$newfile","r");
	   $i=0;
	   while($ck=fgetcsv($ckfile,10000,",")){checkMob($ck[0]);$i++;}
	   fclose($ckfile);
	   }
	   if($i>200) showMsg("录入失败，原因：单个通讯录最多录入200个电话号码");
	  
	   $_POST['time']=time();
	   $db->insert_list("{$prefix}_sms_phone_dir", $_POST, '|title|bewrite|time');
	   $did=$db->getid();
	   $_POST['did']=$did;
	   
	   
	   if($fname){
	   while($data=fgetcsv($handle,10000,",")){
	   $phone=str_replace("\t","",$data[0]);
	   $_POST['phone']=$phone;
	   $db->insert_list("{$prefix}_sms_phone", $_POST, '|did|phone');  
	   }
	   fclose($handle);
       @unlink("sms/".$filedir);
	   }
		$message='添加通讯录成功，正在返回';
        $jumpurl='sms.php?model=book';		
	  }else{
	  
	  $isadd=$_POST['isadd'];
	  $condition = 'id='.$id;
	  
	  
       $fname = $_FILES['MyFile']['name'];
	   if($fname){
	   $filedir="files/".time().".csv";
	   $newfile=dirname(__FILE__)."/".$filedir;
	   $do = copy($_FILES['MyFile']['tmp_name'],$newfile);
	   $handle=fopen("$newfile","r");
	   
	   $ckfile=fopen("$newfile","r");
	   $allphone=array();
	   $r=0;
	   $i=0;
	   while($ck=fgetcsv($ckfile,10000,",")){
	   checkMob($ck[0]);
	   $allphone[$r]=str_replace("\t","",$ck[0]);
	   $r++;
	   $i++;
	   }
	   if($i>200) showMsg("录入失败，原因：单个通讯录最多录入200个电话号码");
	   fclose($ckfile);
	   }
	  


	  if(empty($isadd)){
	   if(sizeof($allphone)>0){
	  	  $re1s = $db->query('select * from '.$prefix.'_sms_phone where did='.$id.' and phone in('.implode(",",$allphone).')');
            while($re1r=$db->getarray($re1s)){
            $dupstr=$dupstr.$re1r['phone']."<Br>";
			$e++;
	  	    }
		  if($dupstr) showMsg("以下号码已经存在：<Br>".$dupstr."添加失败，请重新审核文档。");
		       $tal     = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_sms_phone where did=".$id));
		       $e   = $tal['total'];
		       $numb=$e+$i;
		       if(($numb)>200) showMsg("录入失败，原因：单个通讯录最多录入200个电话号码");
		}
	  }
	  else{
      $db->del("delete from {$prefix}_sms_phone where did='$id'");
	  }
      $db->update_list("{$prefix}_sms_phone_dir", $_POST, $condition, '|title|bewrite');
	  $_POST['did']=$id;
	  
       if($fname){
	   while($data=fgetcsv($handle,10000,",")){
	   $phone=str_replace("\t","",$data[0]);
	   $_POST['phone']=$phone;
	   $db->insert_list("{$prefix}_sms_phone", $_POST, '|did|phone');  
	   }
	   fclose($handle);
       @unlink("sms/".$filedir);
	   }
        $message='修改成功，正在返回';
        $jumpurl='sms.php?model=book';	
	  }
	  
	  showMsg($message,$jumpurl);
	break;
	
	case 'delconfirm':
        $id      = f_int($_GET['id']);
		$url     = $_GET['url'];
		$re1s    = $db->query("select * from {$prefix}_sms_phone_dir where id = '$id'");
		$re1r    = $db->getarray($re1s);
	
		$action  = 'sms.php?model=book&act=del&id='.$id;
		$message = '确认要删除'.$re1r['title'].'吗';
		showMsg($message,$action,2,'confirm');
		
		
		
	break;
	
	
	case 'del':
		$id      = f_int($_GET['id']);
		$re1s    = $db->query("select * from {$prefix}_sms_phone_dir where id = '$id'");
		$re1r    = $db->getarray($re1s);
		$message = $re1r['title'].'已经被删除,正在返回!';
		$jumpurl = 'sms.php?model=book';
		$db->del("delete from {$prefix}_sms_phone_dir where id='$id'");
		$db->del("delete from {$prefix}_sms_phone where did='$id'");
		showMsg($message,$jumpurl);
		

	break;
		
		
	
	
}





$smarty->display('sms/skins/book.html');
?>