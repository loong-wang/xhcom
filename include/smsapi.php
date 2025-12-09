<?php
header("Content-Type: text/html; charset=UTF-8");

$roundstr = round(microtime(true) * 1000);
$routeurl="http://www.020jt.com/sms/api.php?roundstr=".$roundstr."&token=";
define("SMSURL",$routeurl);


function regular_domain($domain) 

{
	if (substr ( $domain, 0, 7 ) == 'http://') {
		$domain = substr ( $domain, 7 );
	}
	if (strpos ( $domain, '/' ) !== false) {
		$domain = substr ( $domain, 0, strpos ( $domain, '/' ) );
	}
	return strtolower ( $domain );
}

class SensitiveFilter{
    public static $wordArr = array();
    public static $content = "";
    /**
     * 处理内容
     * @param $content
     *
     * @return bool
     */
    public static function filter($content){
        if($content=="") return false;
        self::$content = $content;
		global $WA;
		self::$wordArr=$WA;

        foreach ( self::$wordArr as $row){
            if (false !== strstr(self::$content,$row)) return $row;
        }
        return true;
    }

}



function top_domain($domain) {
	$domain = regular_domain ( $domain );
	$iana_root = array (
			'ac',
			'ad',
			'ae',
			'aero',
			'af',
			'ag',
			'ai',
			'al',
			'am',
			'an',
			'ao',
			'aq',
			'ar',
			'arpa',
			'as',
			'asia',
			'at',
			'au',
			'aw',
			'ax',
			'az',
			'ba',
			'bb',
			'bd',
			'be',
			'bf',
			'bg',
			'bh',
			'bi',
			'biz',
			'bj',
			'bl',
			'bm',
			'bn',
			'bo',
			'bq',
			'br',
			'bs',
			'bt',
			'bv',
			'bw',
			'by',
			'bz',
			'ca',
			'cat',
			'cc',
			'cd',
			'cf',
			'cg',
			'ch',
			'ci',
			'ck',
			'cl',
			'cm',
			'cn',
			'co',
			'com',
			'coop',
			'cr',
			'cu',
			'cv',
			'cw',
			'cx',
			'cy',
			'cz',
			'de',
			'dj',
			'dk',
			'dm',
			'do',
			'dz',
			'ec',
			'edu',
			'ee',
			'eg',
			'eh',
			'er',
			'es',
			'et',
			'eu',
			'fi',
			'fj',
			'fk',
			'fm',
			'fo',
			'fr',
			'ga',
			'gb',
			'gd',
			'ge',
			'gf',
			'gg',
			'gh',
			'gi',
			'gl',
			'gm',
			'gn',
			'gov',
			'gp',
			'gq',
			'gr',
			'gs',
			'gt',
			'gu',
			'gw',
			'gy',
			'hk',
			'hm',
			'hn',
			'hr',
			'ht',
			'hu',
			'id',
			'ie',
			'il',
			'im',
			'in',
			'info',
			'int',
			'io',
			'iq',
			'ir',
			'is',
			'it',
			'je',
			'jm',
			'jo',
			'jobs',
			'jp',
			'ke',
			'kg',
			'kh',
			'ki',
			'km',
			'kn',
			'kp',
			'kr',
			'kw',
			'ky',
			'kz',
			'la',
			'lb',
			'lc',
			'li',
			'lk',
			'lr',
			'ls',
			'lt',
			'lu',
			'lv',
			'ly',
			'ma',
			'mc',
			'md',
			'me',
			'mf',
			'mg',
			'mh',
			'mil',
			'mk',
			'ml',
			'mm',
			'mn',
			'mo',
			'mobi',
			'mp',
			'mq',
			'mr',
			'ms',
			'mt',
			'mu',
			'museum',
			'mv',
			'mw',
			'mx',
			'my',
			'mz',
			'na',
			'name',
			'nc',
			'ne',
			'net',
			'nf',
			'ng',
			'ni',
			'nl',
			'no',
			'np',
			'nr',
			'nu',
			'nz',
			'om',
			'org',
			'pa',
			'pe',
			'pf',
			'pg',
			'ph',
			'pk',
			'pl',
			'pm',
			'pn',
			'pr',
			'pro',
			'ps',
			'pt',
			'pw',
			'py',
			'qa',
			're',
			'ro',
			'rs',
			'ru',
			'rw',
			'sa',
			'sb',
			'sc',
			'sd',
			'se',
			'sg',
			'sh',
			'si',
			'sj',
			'sk',
			'sl',
			'sm',
			'sn',
			'so',
			'sr',
			'ss',
			'st',
			'su',
			'sv',
			'sx',
			'sy',
			'sz',
			'tc',
			'td',
			'tel',
			'tf',
			'tg',
			'th',
			'tj',
			'tk',
			'tl',
			'tm',
			'tn',
			'to',
			'tp',
			'tr',
			'travel',
			'tt',
			'tv',
			'tw',
			'tz',
			'ua',
			'ug',
			'uk',
			'um',
			'us',
			'uy',
			'uz',
			'va',
			'vc',
			've',
			'vg',
			'vi',
			'vn',
			'vu',
			'wf',
			'ws',
			'xxx',
			'ye',
			'yt',
			'za',
			'zm',
			'zw' 
	);
	$sub_domain = explode ( '.', $domain );
	$top_domain = '';
	$top_domain_count = 0;
	for($i = count ( $sub_domain ) - 1; $i >= 0; $i --) {
		if ($i == 0) {
			// just in case of something like NAME.COM
			break;
		}
		if (in_array ( $sub_domain [$i], $iana_root )) {
			$top_domain_count ++;
			$top_domain = '.' . $sub_domain [$i] . $top_domain;
			if ($top_domain_count >= 2) {
				break;
			}
		}
	}
	$top_domain = $sub_domain [count ( $sub_domain ) - $top_domain_count - 1] . $top_domain;
	return strtolower($top_domain);
}




function sendsms($tel,$signid,$mobanid,$parm,$time=120){

if(isset($_SESSION['expiretime'])) {
    if($_SESSION['expiretime'] > time()) {
     	return;
	}
}

is_numeric($tel) or exit();
is_numeric($signid) or exit();
is_numeric($mobanid) or exit();
if(!preg_match("/^1[34578]\d{9}$/", $tel)) exit();
if(!is_array($parm)) exit();
$textstr=implode($parm,",");
global $WA;
$WA = include $_SERVER['DOCUMENT_ROOT']."/include/filter.php";
$ret=SensitiveFilter::filter($textstr);
if(gettype($ret)==string){
 return false();
}
$token_file=dirname(__FILE__)."/../sms_token";
file_exists($token_file) or exit();
$handle = fopen($token_file, "r");;
$sms_token = fread($handle, filesize($token_file));
fclose($handle);
if(empty($sms_token)) exit();
$url=SMSURL.$sms_token;
$new_message = array('type'=>'websend','tel'=>$tel,'signid'=>$signid,'mobanid'=>$mobanid,'parm'=>$parm);
$jsonStr=json_encode($new_message);
	$ch = curl_init();
	curl_setopt($ch, CURLOPT_POST, 1);
	curl_setopt($ch, CURLOPT_URL, $url);
	curl_setopt($ch, CURLOPT_REFERER,top_domain($_SERVER['HTTP_HOST']));
	curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonStr);
	curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
	curl_setopt($ch, CURLOPT_HTTPHEADER, array(
			'Content-Type: application/json; charset=utf-8',
			'Content-Length: ' . strlen($jsonStr)
		)
	);
	$actcode=$response = curl_exec($ch);
	$httpCode=curl_getinfo($ch, CURLINFO_HTTP_CODE);
	curl_close($ch);
	if($httpCode==200){}else{exit();}
	$_SESSION['expiretime'] = time() + $time;
}

?>