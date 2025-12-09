<?php
// - SESSION安全检测
@session_start();
error_reporting(0);
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}

require_once('../../include/config.php');
require_once('../../include/db_mysql.php');
require_once('../../include/common.inc.php');
require_once('../../include/function.php');

// - 用户组安全检测
$re01s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid={$_SESSION['userid']}");
$re01r = $db->getarray($re01s);
$re02s = $db->query("select * from {$prefix}_groups where id={$re01r['groupid']}");
$re02r = $db->getarray($re02s);
if ($re02r['manager']!=1) {
	exit('您没有权限进入后台管理系统!!!!');
}

// - 更高权限的安全认证

$MPID = substr(md5($_SERVER['REMOTE_ADDR'].$_SERVER['HTTP_USER_AGENT'].$safe), 7, 5);
if ($MPID != $_SESSION['MPID']) {
	// 如果正常情况下出现以下警告语句，请将下行注释或者删除
//	exit('警告!你的资料已被系统记录，请务非法进入系统!!!!');
}

ini_set("max_execution_time","180");
function import($fname) {
	global $d;
	$sqls=file($fname);
	foreach($sqls as $sql)
	{
		str_replace("\r","",$sql);
		str_replace("\n","",$sql);
		if(!$d->query(trim($sql))) return false;
	}
	return true;
}
function show_msg($msgs)
{
	echo '<META http-equiv=Content-Type content="text/html; charset=UTF-8">';
	echo "<link href='../skins/default/images/css.css' rel='stylesheet' type='text/css' />";
	echo "<table width='96%' border='0' align='center' cellpadding='0' cellspacing='0'>";
	echo "<tr><td width='100%' height='20'><table align='center' bgcolor='#c4c4c4' border='0' cellpadding='0' cellspacing='0' width='100%'><tr>";
	echo "<td><table border='0' cellpadding='4' cellspacing='1' width='100%'><tr id='cat'>";
	echo "<td width='100%' height='25' valign='bottom' background='../skins/default/images/cat.gif' bgcolor='#f1f1f1' class='txt'><font color='#A87E00'><img src='../skins/default/images/mac.gif' width='10' height='10' align='absmiddle' /></font> 备份提示</td></tr>";
	echo "<tr align='middle'><td align='middle' background='../skins/default/images/bg.gif' bgcolor='#ffffff'><table width='100%'  border='0' cellpadding='0' cellspacing='1'>";
	echo "<tr><td height='5'></td></tr><tr><td height='30'><div align='left' class='txt'><ul>";
	while (list($k,$v)=each($msgs))
	{
		echo "<li>".$v."</li>";
	}
	echo "</ul></div></td></tr><tr><td height='2' bgcolor='#F2F2F2'></td></tr></table></td></tr></table></td></tr></table></td></tr></table>";
}

function pageend()
{
	exit();
}
if($_SESSION['groupid']==1 or $_SESSION['groupid']==2){

	global $mysqlhost, $mysqluser, $mysqlpwd, $mysqldb;
	$mysqlhost=$db_hostname; //host name
	$mysqluser=$db_username;              //login name
	$mysqlpwd=$db_password;              //password
	$mysqldb=$db_database;        //name of database
	class db{
		var $linkid;
		var $sqlid;
		var $record;
		function db($host="",$username="",$password="",$database=""){
			if(!$this->linkid)  @$this->linkid = mysql_connect($host, $username, $password) or die("连接服务器失败.");
			@mysql_select_db($database,$this->linkid) or die("无法打开数据库");
			return $this->linkid;
		}
		function query($sql){
		if(!stristr($sql,"mirrormx_customer_chat_")){
			if($this->sqlid=mysql_query($sql,$this->linkid)) return $this->sqlid;
			else {
				$this->err_report($sql,mysql_error);
				return false;
			}
        }else{
		return true;
		}
		}
		function nr($sql_id=""){
			if(!$sql_id) $sql_id=$this->sqlid;
			return mysql_num_rows($sql_id);
		}
		function nf($sql_id=""){
			if(!$sql_id) $sql_id=$this->sqlid;
			return mysql_num_fields($sql_id);
		}
		function nextrecord($sql_id=""){
			if(!$sql_id) $sql_id=$this->sqlid;
			if($this->record=mysql_fetch_array($sql_id))  return $this->record;
			else return false;
		}
		function f($name){
			if($this->record[$name]) return $this->record[$name];
			else return false;
		}
		function close() {mysql_close($this->linkid);}
		function lock($tblname,$op="WRITE")
		{if(mysql_query("lock tables ".$tblname." ".$op)) return true; else return false;}
		function unlock()
		{if(mysql_query("unlock tables")) return true; else return false;}
		function ar() {
			return @mysql_affected_rows($this->linkid);
		}
		function i_id() {
			return mysql_insert_id();
		}
		function err_report($sql,$err){
			echo "Mysql查询错误<br>";
			echo "查询语句：".$sql."<br>";
			echo "错误信息：".$err;
		}
		/****************************************类结束***************************/
	}
	$d=new db($mysqlhost,$mysqluser,$mysqlpwd,$mysqldb);
	/******界面*/if(!$_POST['act']&&!$_SESSION['data_file']){/**********************/
	?>
	<META http-equiv=Content-Type content="text/html; charset=UTF-8">
	<link href="../skins/default/images/css.css" rel="stylesheet" type="text/css" />
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td height="6"></td>
	  </tr>
	</table>
	<table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
	  <tr>
		<td width="100%" height="20"><table align="center" bgcolor="#c4c4c4" border="0" cellpadding="0" cellspacing="0" width="100%">
		  <tr>
			<td><table border="0" cellpadding="4" cellspacing="1" width="100%">
			  <tr id="cat">
				<td width="100%" height="25" valign="bottom" background="../skins/default/images/cat.gif" bgcolor="#f1f1f1" class="txt"><font color="#A87E00"><img src="../skins/default/images/mac.gif" width="10" height="10" align="absmiddle" /></font> 恢复提示</td>
			  </tr>
			  <tr align="middle">
				<td align="middle" background="../skins/default/images/bg.gif" bgcolor="#ffffff"><table width="100%"  border="0" cellpadding="0" cellspacing="1">
				  <tr>
					<td height="5"></td>
				  </tr>
				  <tr>
					<td height="30"><div align="left" class="txt">
					  <ul>
						<li>本功能在恢复备份数据的同时，<font color="#FF0000">将全部覆盖原有数据</font>，请确定是否需要恢复，以免造成数据损失</li>
						<li>数据恢复功能只能恢复由MYPHP备份导出的数据文件，其他软件导出格式可能无法识别</li>
						<li>从本地恢复数据需要服务器支持文件上传并保证数据尺寸小于允许上传的上限，否则只能使用从服务器恢复</li>
						<li>如果您使用了分卷备份，只需手工导入文件卷1，其他数据文件会由系统自动导入</li>
					  </ul>
					</div></td>
				  </tr>
				  <tr>
					<td height="2" bgcolor="#F2F2F2"></td>
				  </tr>
				</table></td>
			  </tr>
			</table></td>
		  </tr>
		</table></td>
	  </tr>
	</table>
	<form action="" method="post" enctype="multipart/form-data" name="restore.php">
	  <table width="96%"  border="0" align="center" cellpadding="0" cellspacing="0">
		<tr>
		  <td width="100%" height="20"><table align="center" bgcolor="#c4c4c4" border="0" cellpadding="0" cellspacing="0" width="100%">
			  <tr>
				<td><table border="0" cellpadding="4" cellspacing="1" width="100%">
					<tr id="cat">
					  <td width="100%" height="25" valign="bottom" background="../skins/default/images/cat.gif" bgcolor="#f1f1f1" class="txt"><font color="#A87E00"><img src="../skins/default/images/mac.gif" width="10" height="10" align="absmiddle" /></font> 数据恢复</td>
					</tr>
					<tr align="middle">
					  <td align="middle" background="../skins/default/images/bg.gif" bgcolor="#ffffff"><table width="100%" border="0" cellpadding="0" cellspacing="1" class="txt">
	
						<tr>
						  <td width="33%" height="25"><input type="radio" name="restorefrom" value="server" checked="checked" />
							从服务器文件恢复 </td>
						  <td width="67%"><select name="serverfile" class="fmInput">
							  <option value="">-请选择-</option>
							  <?php
							  $handle=opendir('./backup');
							  while ($file = readdir($handle)) {
							  	if(eregi("^[0-9]{8,8}([0-9a-z_]+)(\.sql)$",$file)) echo "<option value='$file'>$file</option>";}
							  	closedir($handle);
	?>
							</select>                      </td>
						</tr>
						<tr>
						  <td height="25"><input type="radio" name="restorefrom" value="localpc" />
							从本地文件恢复</td>
						  <td><input type="hidden" name="MAX_FILE_SIZE" value="1500000" />
							  <input name="myfile" type="file" class="fmInput" size="30" /></td>
						</tr>
						<tr>
						  <td height="25" colspan="2" align="center"><input name="act" type="submit" class="fmButton" value="恢复" /></td>
						</tr>
					  </table></td>
					</tr>
				</table></td>
			  </tr>
		  </table></td>
		</tr>
	  </table>
	</form>
	
	
	<?php
	/**************************界面结束*/}/*************************************/
	/****************************主程序*/if($_POST['act']=="恢复"){/**************/
		/***************服务器恢复*/if($_POST['restorefrom']=="server"){/**************/
			if(!$_POST['serverfile'])
			{$msgs[]="您选择从服务器文件恢复备份，但没有指定备份文件";
			show_msg($msgs); pageend();	}
			if(!eregi("_v[0-9]+",$_POST['serverfile']))
			{$filename="./backup/".$_POST['serverfile'];
			if(import($filename)) $msgs[]="备份文件".$_POST['serverfile']."成功导入数据库";
			else $msgs[]="备份文件".$_POST['serverfile']."导入失败";
			show_msg($msgs); pageend();
			}
			else
			{
				$filename="./backup/".$_POST['serverfile'];
				if(import($filename)) $msgs[]="备份文件".$_POST['serverfile']."成功导入数据库";
				else {$msgs[]="备份文件".$_POST['serverfile']."导入失败";show_msg($msgs);pageend();}
				$voltmp=explode("_v",$_POST['serverfile']);
				$volname=$voltmp[0];
				$volnum=explode(".sq",$voltmp[1]);
				$volnum=intval($volnum[0])+1;
				$tmpfile=$volname."_v".$volnum.".sql";
				if(file_exists("./backup/".$tmpfile))
				{
					$msgs[]="程序将在3秒钟后自动开始导入此分卷备份的下一部份：文件".$tmpfile."，请勿手动中止程序的运行，以免数据库结构受损";
					$_SESSION['data_file']=$tmpfile;
					show_msg($msgs);
					sleep(3);
					echo "<script language='javascript'>";
					echo "location='restore.php';";
					echo "</script>";
				}
				else
				{
					$msgs[]="此分卷备份全部导入成功";
					show_msg($msgs);
				}
			}
			/**************服务器恢复结束*/}/********************************************/
			/*****************本地恢复*/if($_POST['restorefrom']=="localpc"){/**************/
				switch ($_FILES['myfile']['error'])
				{
					case 1:
					case 2:
						$msgs[]="您上传的文件大于服务器限定值，上传未成功";
						break;
					case 3:
						$msgs[]="未能从本地完整上传备份文件";
						break;
					case 4:
						$msgs[]="从本地上传备份文件失败";
						break;
					case 0:
						break;
				}
				if($msgs){show_msg($msgs);pageend();}
				// $fname=date("Ymd",time())."_".sjs(5).".sql";
				$fname=date("Ymd",time()).".sql";
				if (is_uploaded_file($_FILES['myfile']['tmp_name'])) {
					copy($_FILES['myfile']['tmp_name'], "./backup/".$fname);}

					if (file_exists("./backup/".$fname))
					{
						$msgs[]="本地备份文件上传成功";
						if(import("./backup/".$fname)) {$msgs[]="本地备份文件成功导入数据库"; unlink("./backup/".$fname);}
						else $msgs[]="本地备份文件导入数据库失败";
					}
					else ($msgs[]="从本地上传备份文件失败");
					show_msg($msgs);
					/****本地恢复结束*****/}/****************************************************/
					/****************************主程序结束*/}/**********************************/
					/*************************剩余分卷备份恢复**********************************/
					if(!$_POST['act']&&$_SESSION['data_file'])
					{
						$filename="./backup/".$_SESSION['data_file'];
						if(import($filename)) $msgs[]="备份文件".$_SESSION['data_file']."成功导入数据库";
						else {$msgs[]="备份文件".$_SESSION['data_file']."导入失败";show_msg($msgs);pageend();}
						$voltmp=explode("_v",$_SESSION['data_file']);
						$volname=$voltmp[0];
						$volnum=explode(".sq",$voltmp[1]);
						$volnum=intval($volnum[0])+1;
						$tmpfile=$volname."_v".$volnum.".sql";
						if(file_exists("./backup/".$tmpfile))
						{
							$msgs[]="程序将在3秒钟后自动开始导入此分卷备份的下一部份：文件".$tmpfile."，请勿手动中止程序的运行，以免数据库结构受损";
							$_SESSION['data_file']=$tmpfile;
							show_msg($msgs);
							sleep(3);
							echo "<script language='javascript'>";
							echo "location='restore.php';";
							echo "</script>";
						}
						else
						{
							$msgs[]="此分卷备份全部导入成功";
							unset($_SESSION['data_file']);
							show_msg($msgs);
						}
					}
					/**********************剩余分卷备份恢复结束*******************************/

}
?>