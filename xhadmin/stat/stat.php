<?
// - SESSION安全检测
@session_start();
if (empty($_SESSION['userid'])) {
	exit('您没有权限进入该页面!!!!');
}

// - 调用配置文件
require_once('../../include/config.php'); // 调用配置文件
require_once('../../include/db_mysql.php'); // 调用数据库类
require_once('../../include/common.inc.php'); // 调用公共配置文件
require_once('../../include/colib/Smarty.class.php'); // 调用Smarty模板处理程序
require_once("../../include/smarty_adminc_con.php"); // 调用smarty配置文件

// - 用户组安全检测
$re01s = $db->query("select uid,username,password,groupid from {$prefix}_members where uid={$_SESSION['userid']}");
$re01r = $db->getarray($re01s);
$re02s = $db->query("select * from {$prefix}_groups where id={$re01r['groupid']}");
$re02r = $db->getarray($re02s);
if ($re02r['manager']!=1) {
	exit('您没有权限进入后台管理系统!!!!');
}

$prefixsql = $prefix."_stat";
$prefixsql2 = $prefix."_stath";
$prefixsql3 = $prefix."_statd";
$prefixsql4 = $prefix."_statip";
$prefixsql5 = $prefix."_statt";
$prefixsql6 = $prefix."_stat_ipk";
$prefixsql7 = $prefix."_stat_site";
$prefixsql8 = $prefix."_stat_acc";
$prefixsql9 = $prefix."_stat_ser";
$prefixsql10 = $prefix."_stat_serkey";
//#################每小时统计#############

$re1s=$db->query("SELECT * FROM $prefixsql order by time desc limit 0,1");				
$re1r=$db->getarray($re1s);
$time=getdate($re1r[time]);
if(!empty($re1r[time])){
	$nyear=date(Y);
	$nmon=date(m);
	$nday=date(d);
	$nhours=date(H);
	
	$oyear=$time[year];
	$omon=$time[mon];
	$oday=$time[mday];
	$ohours=$time[hours];
	
	
	if($nyear!=$oyear or $nmon!=$omon or $nday!=$oday or $nhours!=$ohours){	
		$re5s=$db->query("SELECT * FROM $prefixsql2 where myear='$oyear' and mon='$omon' and mday='$oday' and hours='$ohours' order by myear desc limit 0,1");				
		$re5r=$db->getarray($re5s);
		if(empty($re5r[myear])){
			$re6s=$db->query("SELECT * FROM $prefixsql5 where id=2");				
			$re6r=$db->getarray($re6s);
			if($re6r[nu]==0){
				$db->update("update $prefixsql5 set nu=1 where id=2");	
				$year=$oyear;
				$mon=$omon;
				$mday=$oday;
				$hours=$ohours;
				$time=time();
//				$time2=mktime($ohours,0,0,$omon,$oday,$oyear);
				$time2 = strtotime($oyear.'-'.$omon.'-'.$oday.' '.$ohours);
				$time3=$time2+3600;
				//ip、流量
				$ip=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' order by id");						
				$pv=$db->getcount("SELECT * FROM $prefixsql where time>='$time2' and time<='$time3' order by id");				
				//操作系统
				
				$win2000=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 2000' order by id");						
				$winxp=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows XP' order by id");						
				$win2003=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 2003' order by id");						
				$winnt=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows NT' order by id");						
				$win98=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 98' order by id");
				$unix=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Unix' order by id");
				$linux=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Linux' order by id");
				$sunos=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='SunOS' order by id");
				$freebsd=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='FreeBSD' order by id");
				$mac=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Mac' order by id");
				$osother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Other' order by id");
					
			//浏览器
			
				$netcaptor=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='NetCaptor' order by id");				
				$msie6=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='MSIE 6.x' order by id");				
				$msie5=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='MSIE 5.x' order by id");	
				$netscape=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Netscape' order by id");	
				$firefox=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Firefox' order by id");	
				$opera=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Opera' order by id");	
				$exother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Other' order by id");	
						
			//像素		
				
				$pix1=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1024*768' order by id");
				$pix2=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='800*600' order by id");
				$pix3=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1280*1024' order by id");
				$pix4=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1024*800' order by id");
				$pix5=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1152*864' order by id");
				$pix6=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='640*480' order by id");
				$pix7=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1280*960' order by id");
				$pix8=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1400*1050' order by id");
				$pix9=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1600*1200' order by id");
				$pix10=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='*' order by id");				
				
			//色深
				
				$c32=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='32' order by id");	
				$c16=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='16' order by id");
				$c24=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='24' order by id");
				$c8=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='8' order by id");	
				$cother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='' order by id");				
		
					
			//插入小时统计信息
				$db->insert("insert into $prefixsql2 (myear,mon,mday,hours,mtime,ip,pv,win2000,winxp,win2003,winnt,win98,unix,linux,sunos,freebsd,mac,osother,netcaptor,msie6,msie5,msie4,netscape,firefox,opera,exother,pix1,pix2,pix3,pix4,pix5,pix6,pix7,pix8,pix9,pix10,c32,c16,c24,c8,cother) values 
													('$year','$mon','$mday','$hours','$time','$ip','$pv','$win2000','$winxp','$win2003','$winnt','$win98','$unix','$linux','$sunos','$freebsd','$mac','$osother','$netcaptor','$msie6','$msie5','$msie4','$netscape','$firefox','$opera','$exother','$pix1','$pix2','$pix3','$pix4','$pix5','$pix6','$pix7','$pix8','$pix9','$pix10','$c32','$c16','$c24','$c8','$cother')");	
				$db->update("update $prefixsql5 set nu=0 where id=2");
			}
		}
	}
}

//############################################################
//####################### 每天统计 ###########################
//############################################################


//##############
$re1s=$db->query("SELECT * FROM $prefixsql order by time desc limit 0,1");				
$re1r=$db->getarray($re1s);
$time=getdate($re1r[time]);
if(!empty($re1r[time])){
	$nyear=date(Y);
	$nmon=date(m);
	$nday=date(d);
	$nhours=date(H);
	
	//$nyear=2005;
	//$nmon=5;
	//$nday=30;
	//$nhours=2;
	
	$oyear=$time[year];
	$omon=$time[mon];
	$oday=$time[mday];
	$ohours=$time[hours];
	$oweek=$time[wday];
	
	if($nyear!=$oyear or $nmon!=$omon or $nday!=$oday){	
		$re5s=$db->query("SELECT * FROM $prefixsql3 where myear='$oyear' and mon='$omon' and mday='$oday' order by myear desc limit 0,1");				
		$re5r=$db->getarray($re5s);
		if(empty($re5r[myear])){
			$re6s=$db->query("SELECT * FROM $prefixsql5 where id=1");				
			$re6r=$db->getarray($re6s);
			if($re6r[nu]==0){
				$db->update("update $prefixsql5 set nu=1 where id=1");		
				$year=$oyear;
				$mon=$omon;
				$mday=$oday;
				$mweek=$oweek;
				$time=time();
				//$time2=mktime(0,0,0,$omon,$oday,$oyear);
				$time2 = strtotime($oyear.'-'.$omon.'-'.$oday);
				$time3=$time2+86400;
				//ip、流量
				$ip=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' order by id");						
				$pv=$db->getcount("SELECT * FROM $prefixsql where time>='$time2' and time<='$time3' order by id");				
				//操作系统
				
				$win2000=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 2000' order by id");						
				$winxp=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows XP' order by id");						
				$win2003=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 2003' order by id");						
				$winnt=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows NT' order by id");						
				$win98=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Windows 98' order by id");
				$unix=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Unix' order by id");
				$linux=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Linux' order by id");
				$sunos=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='SunOS' order by id");
				$freebsd=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='FreeBSD' order by id");
				$mac=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Mac' order by id");
				$osother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and os='Other' order by id");
					
			//浏览器
			
				$netcaptor=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='NetCaptor' order by id");				
				$msie6=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='MSIE 6.x' order by id");				
				$msie5=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='MSIE 5.x' order by id");	
				$netscape=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Netscape' order by id");	
				$firefox=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Firefox' order by id");	
				$opera=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Opera' order by id");	
				$exother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and explorer='Other' order by id");	
						
			//像素		
				
				$pix1=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1024*768' order by id");
				$pix2=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='800*600' order by id");
				$pix3=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1280*1024' order by id");
				$pix4=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1024*800' order by id");
				$pix5=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1152*864' order by id");
				$pix6=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='640*480' order by id");
				$pix7=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1280*960' order by id");
				$pix8=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1400*1050' order by id");
				$pix9=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='1600*1200' order by id");
				$pix10=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and pix='*' order by id");				
				
			//色深
				
				$c32=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='32' order by id");	
				$c16=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='16' order by id");
				$c24=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='24' order by id");
				$c8=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='8' order by id");	
				$cother=$db->getcount("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3' and color='' order by id");				
	
					
			//插入天统计信息
				$re5s=$db->query("SELECT * FROM $prefixsql3 where myear='$oyear' and mon='$omon' and mday='$oday' order by myear desc limit 0,1");				
				$re5r=$db->getarray($re5s);
				if(empty($re5r[myear])){
					$db->insert("insert into $prefixsql3 (myear,mon,mday,mtime,mweek,ip,pv,win2000,winxp,win2003,winnt,win98,unix,linux,sunos,freebsd,mac,osother,netcaptor,msie6,msie5,msie4,netscape,firefox,opera,exother,pix1,pix2,pix3,pix4,pix5,pix6,pix7,pix8,pix9,pix10,c32,c16,c24,c8,cother) values 
														('$year','$mon','$mday','$time','$mweek','$ip','$pv','$win2000','$winxp','$win2003','$winnt','$win98','$unix','$linux','$sunos','$freebsd','$mac','$osother','$netcaptor','$msie6','$msie5','$msie4','$netscape','$firefox','$opera','$exother','$pix1','$pix2','$pix3','$pix4','$pix5','$pix6','$pix7','$pix8','$pix9','$pix10','$c32','$c16','$c24','$c8','$cother')");	
						
			//######## 天ip统计 ########
			//######## hits统计 ########
				
					$re12s=$db->query("SELECT DISTINCT ip FROM $prefixsql where time>='$time2' and time<='$time3'");				
					while($re12r=$db->getarray($re12s)){	
						$re13s=$db->query("SELECT * FROM $prefixsql4 where ip='$re12r[ip]'");				
						$re13r=$db->getarray($re13s);	
						if(empty($re13r[ip])){
							$ip=$re12r[ip];
							//获取ip地址
							//$ip2=explode(".", $ip);
							//$ipn=($ip2[0]*256*256*256)+($ip2[1]*256*256)+($ip2[2]*256)+$ip2[3];
							//$re16s=$db->query("SELECT * FROM $prefixsql6 where ip1<='$ipn' and ip2> order by ip1 desc limit 0,1");				
							//$re16r=$db->getarray($re16s);
							//if($re16r[city]=="myphp.cn"){
								//$city="";
							//}else{
								//$city=$re16r[city];
							//}
							//$come=$re16r[country].$city;
							//###################
							$come="";
							$hits=1;
							$pv=0;
							
							$db->insert("insert into $prefixsql4 (ip,come,hits,pv) values ('$ip','$come','$hits','$pv')");	
						}else{		
							$db->update("update $prefixsql4 set hits=hits+1 where ip='$re13r[ip]'");		
						}
					}
					
					//########### pv统计 #########
	
					$re12s=$db->query("SELECT ip,count(ip) as countip FROM $prefixsql where time>='$time2' and time<='$time3' group by ip");				
					while($re12r=$db->getarray($re12s)){					
						$tip=$re12r[countip];
						$db->update("update $prefixsql4 set pv=pv+".$tip." where ip='$re12r[ip]'");		
					}	
					
					
			//####################################
			//############# 来访地址统计 #############
				
					$re12s=$db->query("SELECT DISTINCT referer2 FROM $prefixsql where time>='$time2' and time<='$time3' and referer2<>''");				
					while($re12r=$db->getarray($re12s)){	
						$re13s=$db->query("SELECT * FROM $prefixsql7 where site='$re12r[referer2]'");				
						$re13r=$db->getarray($re13s);
						if(empty($re13r[site])){
							$site=$re12r[referer2];
							$hits=0;												
							$db->insert("insert into $prefixsql7 (site,hits) values ('$site','$hits')");	
						}
					}				
					//########### hits统计 #########
	
					$re12s=$db->query("SELECT referer2,count(referer2) as countreferer2 FROM $prefixsql where time>='$time2' and time<='$time3' and referer2<>'' group by referer2");				
					while($re12r=$db->getarray($re12s)){					
						$treferer2=$re12r[countreferer2];
						$db->update("update $prefixsql7 set hits=hits+".$treferer2." where site='$re12r[referer2]'");		
					}	
					
			//####################################
			//############# 被访页面统计 #############
				
					$re12s=$db->query("SELECT DISTINCT weburl2 FROM $prefixsql where time>='$time2' and time<='$time3' and weburl2<>''");				
					while($re12r=$db->getarray($re12s)){	
						$re13s=$db->query("SELECT * FROM $prefixsql8 where page='$re12r[weburl2]'");				
						$re13r=$db->getarray($re13s);
						if(empty($re13r[page])){
							$page=$re12r[weburl2];
							$hits=0;												
							$db->insert("insert into $prefixsql8 (page,hits) values ('$page','$hits')");	
						}
					}				
					//########### hits统计 #########
	
					$re12s=$db->query("SELECT weburl2,count(weburl2) as countweburl2 FROM $prefixsql where time>='$time2' and time<='$time3' and referer2<>'' group by weburl2");				
					while($re12r=$db->getarray($re12s)){					
						$tweburl2=$re12r[countweburl2];
						$db->update("update $prefixsql8 set hits=hits+".$tweburl2." where page='$re12r[weburl2]'");		
					}	
					
			//####################################
			//############# 搜索引擎统计 #############
				
					$re12s=$db->query("SELECT DISTINCT sser FROM $prefixsql where time>='$time2' and time<='$time3' and sser<>''");				
					while($re12r=$db->getarray($re12s)){	
						$re13s=$db->query("SELECT * FROM $prefixsql9 where ser='$re12r[sser]'");				
						$re13r=$db->getarray($re13s);
						if(empty($re13r[ser])){
							$ser=$re12r[sser];
							$hits=0;												
							$db->insert("insert into $prefixsql9 (ser,hits) values ('$ser','$hits')");	
						}
					}				
					//########### hits统计 #########
	
					$re12s=$db->query("SELECT sser,count(sser) as countsser FROM $prefixsql where time>='$time2' and time<='$time3' and sser<>'' group by sser");				
					while($re12r=$db->getarray($re12s)){					
						$tsser=$re12r[countsser];
						$db->update("update $prefixsql9 set hits=hits+".$tsser." where ser='$re12r[sser]'");		
					}	
					
			//####################################
			//############# 搜索引擎关键字统计 #############
				
					$re12s=$db->query("SELECT DISTINCT skey FROM $prefixsql where time>='$time2' and time<='$time3' and skey<>''");				
					while($re12r=$db->getarray($re12s)){	
						$re13s=$db->query("SELECT * FROM $prefixsql10 where serkey='$re12r[skey]'");				
						$re13r=$db->getarray($re13s);
						if(empty($re13r[serkey])){
							$serkey=$re12r[skey];
							$hits=0;												
							$db->insert("insert into $prefixsql10 (serkey,hits) values ('$serkey','$hits')");	
						}
					}				
					//########### hits统计 #########
	
					$re12s=$db->query("SELECT skey,count(skey) as countskey FROM $prefixsql where time>='$time2' and time<='$time3' and skey<>'' group by skey");				
					while($re12r=$db->getarray($re12s)){					
						$tskey=$re12r[countskey];
						$db->update("update $prefixsql10 set hits=hits+".$tskey." where serkey='$re12r[skey]'");		
					}	
		//####################################
		//程序结束
					$db->update("delete from $prefixsql where time>='$time2' and time<='$time3'");
					$db->update("update $prefixsql5 set nu=0 where id=1");
				}
			}	
		}
	}
}

//#################获得操作系统及浏览器#############

$os=$_SERVER["HTTP_USER_AGENT"];      // 浏览者操作系统及浏览器

//分析浏览器
 if(strpos($os,"NetCaptor")) $explorer="NetCaptor";
 elseif(strpos($os,"MSIE 6")) $explorer="MSIE 6.x";
 elseif(strpos($os,"MSIE 5")) $explorer="MSIE 5.x";
 elseif(strpos($os,"MSIE 4")) $explorer="MSIE 4.x";
 elseif(strpos($os,"Netscape")) $explorer="Netscape";
 elseif(strpos($os,"Firefox")) $explorer="Firefox";
 elseif(strpos($os,"Opera")) $explorer="Opera";
 else $explorer="Other";

 
 // 分析操作系统
 if(strpos($os,"Windows NT 5.0")) $os="Windows 2000";
 elseif(strpos($os,"Windows NT 5.1")) $os="Windows XP";
 elseif(strpos($os,"Windows NT 5.2")) $os="Windows 2003";
 elseif(strpos($os,"Windows NT")) $os="Windows NT";
 elseif(strpos($os,"Windows 9")) $os="Windows 98";
 elseif(strpos($os,"unix")) $os="Unix";
 elseif(strpos($os,"linux")) $os="Linux";
 elseif(strpos($os,"SunOS")) $os="SunOS";
 elseif(strpos($os,"BSD")) $os="FreeBSD";
 elseif(strpos($os,"Mac")) $os="Mac";
 else $os="Other";

//#################获得ip#############

if($_SERVER['HTTP_CLIENT_IP']){
     $ip=$_SERVER['HTTP_CLIENT_IP'];
} else if($_SERVER['HTTP_X_FORWARDED_FOR']){
     $ip=$_SERVER['HTTP_X_FORWARDED_FOR'];
} else{
     $ip=$_SERVER['REMOTE_ADDR'];
}

//#################将获得的数据加入数据库#############


$ip=$ip;//获得ip地址
$os=$os;//获得操作系统
$explorer=$explorer;//获得浏览器
$referer=$_REQUEST[html_referer];//获取来访路径
$url1=explode("?", $referer);
$referer2=$url1[0];
if($referer==""){
	$referer="直接输入地址或未知来路";
}
if($referer2==""){
	$referer2="直接输入地址或未知来路";
}
$weburl=$_REQUEST[html_url];//获取地址栏
$url2=explode("?", $weburl);
$weburl2=$url2[0];

//判断搜索引擎及关键字
if($referer2=="http://www.google.com/search"){
	$tt=$url1[1];
	$ser="q=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$ser4=rawurldecode($ser3[0]);
	if(!function_exists('iconv')) {
		$skey="GOOGLE关键字!";
	}else{
		$skey=iconv("UTF-8","GB2312",$ser4);
	}
	$sser="GOOGLE";
}elseif($referer2=="http://www.baidu.com/s"){
	$tt=$url1[1];
	$ser="wd=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
		if($skey==""){
		$tt=$url1[1];
		$ser="word=";
		$ser2=explode($ser, $tt);
		$ser3=explode("&", $ser2[1]);
		$skey=rawurldecode($ser3[0]);
	}
	$sser="百度";
}elseif($referer2=="http://seek.3721.com/right.htm"){
	$tt=$url1[1];
	$ser="p=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	if($skey==""){
		$tt=$url1[1];
		$ser="name=";
		$ser2=explode($ser, $tt);
		$ser3=explode("&", $ser2[1]);
		$skey=rawurldecode($ser3[0]);
	}
	$sser="3721";
}elseif($referer2=="tp://nmsearch.3721.com/right.htm"){
	$tt=$url1[1];
	$ser="p=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="3721";
}elseif($referer2=="http://www.yisou.com/search"){
	$tt=$url1[1];
	$ser="p=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="一搜";
}elseif($referer2=="http://search.sina.com.cn/cgi-bin/search/search.cgi"){
	$tt=$url1[1];
	$ser="_searchkey=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="新浪";
}elseif($referer2=="http://search.tom.com/search.php"){
	$tt=$url1[1];
	$ser="word=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="TOM";
}elseif($referer2=="http://www.sogou.com/web"){
	$tt=$url1[1];
	$ser="query=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="搜狗";
}elseif($referer2=="http://search.sohu.com/web"){
	$tt=$url1[1];
	$ser="query=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="搜狐";
}elseif($referer2=="http://so.qq.com/cgi-bin/search"){
	$tt=$url1[1];
	$ser="word=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="QQ";
}elseif($referer2=="http://cn.websearch.yahoo.com/search/web_cn"){
	$tt=$url1[1];
	$ser="p=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="中文雅虎";
}elseif($referer2=="http://cha.so.163.com/so.php"){
	$tt=$url1[1];
	$ser="q=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="网易";
}elseif($referer2=="http://page.zhongsou.com/zspage.cgi"){
	$tt=$url1[1];
	$ser="word=";
	$ser2=explode($ser, $tt);
	$ser3=explode("&", $ser2[1]);
	$skey=rawurldecode($ser3[0]);
	$sser="中国搜索";
}else{
	$skey="";
	$sser="";
}

$pix=$_REQUEST[pix1]."*".$_REQUEST[pix2];
$color=$_REQUEST[color];
//插入统计信息
$time=time();
$db->insert("insert into $prefixsql (time,ip,referer,weburl,referer2,weburl2,os,explorer,pix,color,sser,skey) values 
									('$time','$ip','$referer','$weburl','$referer2','$weburl2','$os','$explorer','$pix','$color','$sser','$skey')");

?>