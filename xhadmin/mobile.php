<?php


/**
 * 后台联系我们程序
 * @copyright Copyright (c) 2003 - 2008 myphp.cn (www.myphp.cn)
 * @author lizi http://lizi.name QQ:335006 Mail:335006@gmail.com
 * @version v1.1 2007-04-20
 */

require_once('purview.php'); // 后台安全权限文件

require_once('../include/function.php'); // 调用函数库

require_once('page.system.php'); // 调用分页类f

require_once('../include/uploadfile.class.php'); // 调用上传类

require_once('round.php'); // 调用分页类

require_once('../include/dbpatten.php');


/**
 *
 * +-------------------------------------------------------------------
 * 主体处理程序 $act
 *
 * +-------------------------------------------------------------------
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
 *
 * +-------------------------------------------------------------------
 */


function showMessage($message, $jumper = "main_right_main.php")
{

    global $smarty, $b_skins;

    $smarty->assign('message', $message); // 跳转消息

    $smarty->assign('jumpurl', $jumper); // 跳转url

    $smarty->assign('jumptime', 2); // 跳转时间

    $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

    exit();

}


function isRedis()
{

    global $redis;

    if (empty(extension_loaded('redis'))) {

        showMessage("出错了！服务器还没有安装号段库扩展！");

    } else {

        try {

            /*建立连接后，在进行集合操作前，需要先进行auth验证*/

            $redis = new Redis();

            $ret = $redis->connect($GLOBALS["redis_ip"], $GLOBALS["redis_port"]);

            if ($ret === false) {

                showMessage($redis->getLastError());

            }


            $ret = $redis->auth($GLOBALS["redis_auth"]);

            if ($ret === false) {

                showMessage($redis->getLastError());

            }

        } catch (RedisException $e) {

            showMessage("Uncaught exception " . $e->getMessage());

        }

    }

    $redislong = $redis->hGetAll('percode_data');

    if (empty($redislong)) {

        showMessage("出错了！服务器还没有安装号段库数据！");

    }

}


//$client = new GuzzleHttp\Client(['headers' => ['Authorization' => 'APPCODE 8383a4a4d0a94a6d977122e8abe48ca0']]);

//

//$mobile[1]=$client->getAsync('http://ali-mobile.showapi.com/6-1?num=16235686789');

//$mobile[2]=$client->getAsync('http://ali-mobile.showapi.com/6-1?num=15813355344');

//$mobile[3]=$client->getAsync('http://ali-mobile.showapi.com/6-1?num=16235685678');

//$mobile[4]=$client->getAsync('http://ali-mobile.showapi.com/6-1?num=13751713244');

//

//// 等待所有请求完成

//$promises=$mobile;

////$results = GuzzleHttp\Promise\unwrap($promises);

//$results = GuzzleHttp\Promise\settle($promises)->wait();

//

//

//$i=0;

//foreach($mobile as $key=>$value)

//{

//$company=$province='未知';

// $i++;

// $res=$results[$key];

// if($res['state']=='fulfilled'){

//  echo $res['value']->getBody();

// // $r=$res->getBody();

//

// // $r=json_decode($r,true);

//

//

////  $r=$r['result'];

// // print_r($r);

//  }

//}

//

//exit();


$act = empty($_GET['act']) ? 'list' : $_GET['act'];


$y = 0;

foreach (HELPER::$qlrule as $key => $value) {

    $qlatt[$y] = array('qlid' => $key, 'qlvalue' => $value);

    $y++;

}

$smarty->assign('qlatt', $qlatt);


$y = 0;

foreach (HELPER::$srrule as $key => $value) {

    $sratt[$y] = array('srid' => $key, 'srvalue' => $value);

    $y++;

}


$smarty->assign('sratt', $sratt);


function getscan($str, $n = 0)
{

    global $n;

    $len = strlen($str);

    for ($i = 1; $i <= $len - $n; $i++) {

        if (strlen(substr($str, $n, $i)) >= 5 and strlen(substr($str, $n, $i)) < 11) $res .= substr($str, $n, $i) . " ";

    }

    $n++;

    if ($n < $len) $res .= getscan($str, $n);

    return rtrim($res, " ");

}


function rounds()
{

    global $db, $prefix;

    $str_tmp = "<?php\r\n"; //得到php的起始符。$str_tmp将累加

    $str_end = "?>"; //php结束符

    $re1s = $db->query("SELECT * FROM {$prefix}_priceset ORDER BY pricemin asc");

    $str_tmp .= 'function getrond($price,$isopen){';

    $str_tmp .= "\r\n";


    $str_tmp .= 'if(empty($isopen)) return 0;';

    $str_tmp .= "\r\n";

    $str_tmp .= '$price=round($price);';

    $str_tmp .= "\r\n";

    $str_tmp .= 'switch($price) {';

    $str_tmp .= "\r\n";


    while ($re1r = $db->getarray($re1s)) {

        if ($re1r['pricemin'] == 0) {

            $str_tmp .= 'case 0:';

            $str_tmp .= "\r\n";

            $str_tmp .= "return " . $re1r['addprice'] . ";";

            $str_tmp .= "\r\n";

            $str_tmp .= "break;";

            $str_tmp .= "\r\n";

        }


        $str_tmp .= 'case $price>=' . $re1r['pricemin'] . ' && $price<=' . $re1r['pricemax'] . ':';

        $str_tmp .= "\r\n";

        $str_tmp .= "return " . $re1r['addprice'] . '+$price;';

        $str_tmp .= "\r\n";

        $str_tmp .= "break;";

        $str_tmp .= "\r\n";

    }


    $str_tmp .= 'default:';
    $str_tmp .= "\r\n";

    $str_tmp .= 'return 0;';
    $str_tmp .= "\r\n";

    $str_tmp .= "break;";
    $str_tmp .= "\r\n";


    $str_tmp .= "}";

    $str_tmp .= "\r\n";

    $str_tmp .= "}";

    $str_tmp .= "\r\n";

    $str_tmp .= $str_end; //加入结束符

    $fp = fopen("round.php", "w"); //写方式打开文件

    fwrite($fp, $str_tmp); //存入内容

    fclose($fp); //关闭文件

}


//$sf="cache.php"; //文件名

//$suplize=include_once($sf);

//$pet = unserialize($suplize);

//$smarty->assign('pet', $pet);


$re1s = $db->query("SELECT id,name as supply,remark,count FROM {$prefix}_supply order by count desc");

while ($re1r = $db->getarray($re1s)) {

    $suplist[] = smarrayall($re1r);

}


$smarty->assign('pet', $suplist);


switch ($act) {


    case 'precode':

        isRedis();


        if ($_POST) {

            $mymod = $_REQUEST['mymod'];

            $precode = trim($_REQUEST['precode']);

            if (!is_numeric($precode) or !($precode > 1000000 and $precode < 1999999)) exit("请输入号码前7位数字");

            if ($mymod == 'checkup') {


                exit("<Br><strong>运营商</strong>：" . HELPER::fixdata($redis->hGet($precode, 'isp'), "company") . "<Br><strong>省份</strong>：" . HELPER::fixdata($redis->hGet($precode, 'province'), "province") . "<Br><strong>城市</strong>：" . HELPER::fixdata($redis->hGet($precode, 'city'), "city"));

            }


            if ($mymod == 'addsave') {

                $company = trim($_REQUEST['company']);

                $province = trim($_REQUEST['province']);

                $city = trim($_REQUEST['city']);

                if (empty($company)) die("请选择运营商");

                if (empty($province)) die("请选择省份");

                $onlycity = array("北京", "上海", "天津", "重庆");

                if (in_array($province, $onlycity)) $city = $province;

                if (empty($city)) die("请选择城市");


                $db->query("INSERT INTO {$prefix}_cus_precode (`precode`,`company`,`province`,`city`) VALUES ('" . $precode . "','" . $company . "','" . $province . "','" . $city . "') ON DUPLICATE KEY UPDATE company='" . $company . "',province='" . $province . "',city='" . $city . "'");


                $redis->hSet($precode, 'isp', $company);

                $redis->hSet($precode, 'province', $province);

                $redis->hSet($precode, 'city', $city);

                die("操作成功");

            }

            if ($mymod == 'delpre') {

                $db->del("delete from {$prefix}_cus_precode where precode=$precode");

                $redis->del($precode);

                die("删除成功");

            }


        } else {

            $smarty->assign('highestrow', $redis->hGet('percode_data', 'highestrow'));

            $smarty->assign('newdata', $redis->hGet('percode_data', 'newdata'));

            $smarty->assign('newinfo', $redis->hGet('percode_data', 'newinfo'));

            $re1s = $db->query("select * from {$prefix}_cus_precode");

            while ($re1r = $db->getarray($re1s)) {

                $cus_precode[] = smarrayall($re1r);

            }

            $smarty->assign('cus_precode', $cus_precode);


        }


        break;


    case 'supplyin':

        if ($_POST) {


            if ($_POST['id']) {

                $db->update("update {$prefix}_supply set remark='" . addslashes($_POST['remark']) . "' where id =" . $_POST['id']);

            } else {

                $re1s = $db->query("select t.supply,sum(count) as count,GROUP_CONCAT(csvid) as csvid from (SELECT supply, csvid, Count( id ) AS count FROM {$prefix}_mobiles WHERE supply != ''GROUP BY supply, csvid) t group by t.supply");

                $db->query("update {$prefix}_supply set process=1");

                while ($re1r = $db->getarray($re1s)) {

// $suplist[] = smarrayall($re1r);

                    $db->query("INSERT INTO {$prefix}_supply (`name`,`count`,`csvid`) VALUES ('" . $re1r['supply'] . "','" . $re1r['count'] . "','" . $re1r['csvid'] . "') ON DUPLICATE KEY UPDATE process=0,csvid='" . $re1r['csvid'] . "',count=" . $re1r['count'] . "");


                }

                $db->del("delete from {$prefix}_supply where process=1");

//$suplize=serialize($suplist);

//$str_tmp="<?php\r\n"; //得到php的起始符。$str_tmp将累加

//$str_end="?'>"; //php结束符

//$str_tmp.="return '".$suplize."';";

//$str_tmp.="\r\n";

//$str_tmp.=$str_end; //加入结束符

//$fp=fopen($sf,"w"); //写方式打开文件

//fwrite($fp,$str_tmp); //存入内容

//fclose($fp); //关闭文件

                die("供应商入库成功");

            }

        }

        break;


    case 'setadd':

        mysql_query("update {$prefix}_setup set setadd=" . $_POST['setadd'] . " where id = 1");

        $res['code'] = 0;

        $res['msg'] = '设置成功';

        exit(json_encode($res));

        break;

    case 'priceset':

        if ($_POST) {

            foreach ($_POST as $key => $val) {

                if (!is_numeric($val) and $key != 'field' and $key != 'model') {

                    $res['code'] = 1;

                    $res['msg'] = '失败了：请输入数字型';

                    exit(json_encode($res));

                }

            }


            if ($_POST['id'] > 0) {

                if ($_POST['model'] == 'del') {

                    mysql_query("delete from {$prefix}_priceset where id =" . $_POST['id']);

                    $res['code'] = 0;

                    $res['msg'] = '删除成功';

                    rounds();

                    exit(json_encode($res));

                }

                if ($_POST['model'] == 'edit') {


                    $re1s = $db->query("SELECT * FROM {$prefix}_priceset where id='" . $_POST['id'] . "'");

                    $re1r = $db->getarray($re1s);


                    mysql_query("update {$prefix}_priceset set pricemin=" . $_POST['pricemin'] . ",pricemax=" . $_POST['pricemax'] . ",addprice=" . $_POST['addprice'] . ",agentprice=" . $_POST['agentprice'] . " where id = " . $_POST['id']);

                    rounds();


                    $pricemin = $re1r['pricemin'];

                    $pricemax = $re1r['pricemax'];

                    $addprice = $re1r['addprice'];

                    if ($pricemin != $_POST['pricemin'] or $pricemax != $_POST['pricemax'] or $addprice != $_POST['addprice']) {

                        $db->query("UPDATE {$prefix}_mobiles m SET m.price1=m.price2+" . $_POST['addprice'] . " where m.iscoms=0 and m.price2>=" . $_POST['pricemin'] . " and m.price2<=" . $_POST['pricemax']);

                    }


                }

            } else {

                mysql_query("insert into {$prefix}_priceset SET pricemin=" . $_POST['pricemin'] . ",pricemax=" . $_POST['pricemax'] . ",addprice=" . $_POST['addprice'] . ",agentprice=" . $_POST['agentprice']);

                rounds();

            }

            $res['code'] = 0;

            $res['msg'] = '操作成功';

            exit(json_encode($res));

        }


        break;

    case 'priceget':


        $res['code'] = 0;

        $res['msg'] = '';

        $res['data'][0]['id'] = 0;

        $res['data'][0]['pricemin'] = "";

        $res['data'][0]['pricemax'] = "";

        $res['data'][0]['addprice'] = "";

        $res['data'][0]['agentprice'] = "";

        $re1s = $db->query("select * from {$prefix}_priceset order by pricemin asc");

        while ($re1r = $db->getarray($re1s)) {

            $res['data'][] = $re1r;

        }

        exit(json_encode($res));

        break;

    case 'areacount':

        $msg = "";

        if ($_GET['getdata'] == 1) {

            $page = empty($_GET['page']) ? 1 : $_GET['page'];

            $perpage = empty($_GET['limit']) ? 20 : $_GET['limit'];

            $area = $_GET['area'];

            $pbegin = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数

            if (empty($area)) {

                $dupsql = "SELECT * FROM {$prefix}_area_count where super=''";

                $tal = $db->getarray($db->query("select COUNT(area) as total from ($dupsql) as dup"));

            } else {

                $dupsql = "SELECT * FROM {$prefix}_area_count where super='" . $area . "'";

                $tal = $db->getarray($db->query("select COUNT(area) as total from ($dupsql) as dup"));

            }

            $total = $tal['total'];

            $re1s = $db->query("$dupsql order by count desc limit $pbegin, $perpage");

            $i = 0;

            while ($re1r = $db->getarray($re1s)) {

                $sum_1 = $sum_1 + $re1r['count'];

                $sum_2 = $sum_2 + $re1r['yd'];

                $sum_3 = $sum_3 + $re1r['lt'];

                $sum_4 = $sum_4 + $re1r['dx'];

                $sum_5 = $sum_5 + $re1r['xs'];

                if ($area) {
                    $msg .= '<tr><td>' . $re1r['area'] . '</td><td>' . $re1r['count'] . '</td><td>' . $re1r['yd'] . '</td><td>' . $re1r['lt'] . '</td><td>' . $re1r['dx'] . '</td><td>' . $re1r['xs'] . '</td></tr>';
                }

                $res['data'][$i]['area'] = $re1r['area'];

                $res['data'][$i]['count'] = $re1r['count'];

                $i++;

            }


            if ($area) {

                $msg = '<div class="layui-card-body"><table class="layui-table"><colgroup><col><col></colgroup><thead><tr><th>城市名称</th><th>统计数量</th><th>含移动</th><th>含联通</th><th>含电信</th><th>含虚商</th></tr></thead><tbody>' . $msg . '</tbody><thead><tr><th>共计</th><th>' . $sum_1 . '</th><th>' . $sum_2 . '</th><th>' . $sum_3 . '</th><th>' . $sum_4 . '</th><th>' . $sum_5 . '</th></tr></thead></table></div>';

                echo $msg;

                exit();

            }


            $res['code'] = 0;

            $res['count'] = $total;

            $res['msg'] = '';

            exit(json_encode($res));

        }

        break;


    case 'deldup':

        $cafile = "deling.txt";


        if ($_GET['mod'] == 'repear') {

            @unlink($cafile);

            $message = '已经修复成功，正在返回.';

            $jumpurl = 'mobile.php?act=deldup'; // 跳转回路径

            $smarty->assign('message', $message); // 跳转消息

            $smarty->assign('jumpurl', $_SERVER['HTTP_REFERER']); // 跳转url

            $smarty->assign('jumptime', 2); // 跳转时间

            $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

            exit();

        }


        $re1s = $db->query("select* from {$prefix}_autotri_res order by endtime desc limit 0,1");

        $re1r = $db->getarray($re1s);

        if (file_exists($cafile)) {

            if ($re1r['endtime'] >= filemtime($cafile)) {

                $db->update("update {$prefix}_autotri set starttime=" . filemtime($cafile) . " where id='" . $re1r['id'] . "'");


            } else {

                $smarty->assign('talcount', 1);

                $history_list[0]['starttime'] = filemtime($cafile);

                if (time() - filemtime($cafile) > 21600) $smarty->assign('candel', 1);

            }

        } else {


        }


        $re0s = $db->query('select * from  information_schema.processlist where db="' . $db_username . '" and Info like "%delete m from php_mobiles m inner join%"');


        $re0r = $db->getarray($re0s);

        if ($re0r) {

            $smarty->assign('usertime', $re0r['TIME']);

        }


        $re1s = $db->query("select a.id,a.starttime,r.endtime from {$prefix}_autotri a left join {$prefix}_autotri_res r on a.id=r.id order by a.id desc");

        while ($re1r = $db->getarray($re1s)) {

            $history_list[] = smarrayall($re1r);

        }

        $smarty->assign('history_list', $history_list);


//select * from php_mobiles a where (a.mobile) in (select mobile from php_mobiles group by mobile having count(*) > 1)

        $dupsql = "SELECT COUNT(*) as repetitions, id,mobile from {$prefix}_mobiles GROUP BY mobile HAVING repetitions > 1";


        if ($_GET['mod'] == 'process') {

            fopen($cafile, 'w');

            $_POST['starttime'] = time();

            $db->insert_list("{$prefix}_autotri", $_POST, '|starttime');


//$delsql="select COUNT(*) as repetitions, id,mobile,min(price1) as price1 from php_mobiles group by mobile HAVING repetitions > 1";

//$db->query("delete m from php_mobiles m inner join (".$delsql.") t on m.mobile=t.mobile and m.price1>t.price1");

//执行价格相同时，留最近上传那个。

//delete m from php_mobiles m inner join (select COUNT(*) as repetitions, max(id) as id,mobile,price1 from php_mobiles group by mobile HAVING repetitions > 1) t on m.mobile=t.mobile and m.id<>t.id


//$delsql="select t.id from (select id from {$prefix}_mobiles where mobile in(select mobile from tmp_uidall) and id not in(select id from tmp_uid)) t";

//

//

//mysql_query("create TEMPORARY TABLE tmp_uid as (select id,mobile,min(price1) as price1 from (select id,mobile,price1 from {$prefix}_mobiles order by price1 asc) b group by mobile having count(id) > 1);");

//mysql_query("create TEMPORARY TABLE tmp_uidall as (select mobile from {$prefix}_mobiles group by mobile having count(mobile) > 1)");

//mysql_query("delete from {$prefix}_mobiles where id in($delsql)");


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


            $message = '重复号码删除，正在返回.';

            $jumpurl = 'mobile.php?act=deldup'; // 跳转回路径

            $smarty->assign('message', $message); // 跳转消息

            $smarty->assign('jumpurl', $jumpurl); // 跳转url

            $smarty->assign('jumptime', 2); // 跳转时间

            $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

            exit();

        } else {

            if ($_POST) {

                $tal = $db->getarray($db->query("select COUNT(id) as total from ($dupsql) as dup"));

                $total = $tal['total'];

                $time_end = get_microtime();

                $ptime = $time_end - $time_start;

                die("花费 " . sprintf("%.2f", $ptime) . " 秒执行完毕，共有" . $total . "个号码重复");

            }

        }


        break;


    case 'records':


        $id = $_GET['id'];

        if ($id > 0) {

            $re1s = $db->query("select * from {$prefix}_csv_records where id = '$id'");

            $re1r = $db->getarray($re1s);

            die($re1r['failinfo']);

        }


        $perpage = empty($_GET['pe']) ? 20 : $_GET['pe']; // 每页显示记录条数

        $page = empty($_GET['page']) ? 1 : $_GET['page']; // 当页页数

        $pbegin = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据

        $tal = $db->getarray($db->query("select COUNT(*) as total from {$prefix}_csv_records order by id desc")); // 总记录条数

        $total = $tal['total'];


        // - 输出列表


        $re1s = $db->query("select * from {$prefix}_csv_records order by id desc limit $pbegin,$perpage");

        while ($re1r = $db->getarray($re1s)) {

            $re1r['addtime'] = date("Y-m-d H:i:s", $re1r['addtime']);

            $records_list[] = smarrayall($re1r);

        }

        $smarty->assign('records_list', $records_list);


        // - 分页


        $fpage = new page(array('total' => $total, 'perpage' => $perpage)); // 调用分页

        $smarty->assign('page', $fpage->show(2)); // 输出分页

        $smarty->assign('url', base64_encode($fpage->_get_url($page))); // 记住url，以便返回


        break;


    case 'recordsdel':

        $moderate = $_POST['moderate'];


        foreach ($moderate as $val) {


            $re1s = $db->query("select * from {$prefix}_csv_records where id = '$val'");

            $re1r = $db->getarray($re1s);

            if ($re1r['file'] and is_file('../upload/system/csv/' . $re1r['file'])) unlink('../upload/system/csv/' . $re1r['file']);
            $db->del("delete from {$prefix}_csv_records where id='$val'");
            $db->del("delete from {$prefix}_mobiles where id in( select id from (select id from php_mobiles where csvid='$val') b)");


//		$db->del("delete from {$prefix}_mobiles where csvid ='".$val."'");

//		$db->del("delete from {$prefix}_csv_records where id='$val'");


//        echo "DELETE t1,t2 from {$prefix}_mobiles t1 LEFT JOIN {$prefix}_csv_records t2 ON t1.csvid=t2.id WHERE t1.csvid='".$val."'";
//		exit();
//		$db->del("DELETE t1,t2 from {$prefix}_mobiles t1 LEFT JOIN {$prefix}_csv_records t2 ON t1.csvid=t2.id WHERE t1.csvid='".$val."'");


        }


        $message = '上传日志删除成功，正在返回.';

        $jumpurl = base64_decode($_GET['url']); // 跳转回路径

        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

        exit();

        break;

    case 'excle':

        isRedis();


//mysql_query("insert into {$prefix}_mobiles SET ".implode($sqltext,","));


        if ($_POST) {


            if (isset($_POST['supply'])) {


                $re1s = $db->query("SELECT csvid,id FROM {$prefix}_supply where name='" . $_POST['supply'] . "'");

                $re1r = $db->getarray($re1s);

                $csvid = $re1r['csvid'];

                $retarra = array();

                $p = 0;

                $re2s = $db->query("SELECT * FROM {$prefix}_csv_records where id in($csvid) and ignoreid not in(" . $re1r['id'] . ")");

                while ($re2r = $db->getarray($re2s)) {

                    $retarra[$p]['id'] = $re2r['id'];

                    $retarra[$p]['orgfile'] = $re2r['orgfile'];

                    $retarra[$p]['addtime'] = date("(Y-m-d H:i:s上传的)", $re2r['addtime']);

                    $p++;

                }

                if (sizeof($retarra)) {

                    exit(json_encode($retarra));

                } else {

                    $retarra[0]['id'] = 0;

                    $retarra[0]['orgfile'] = $_POST['supply'] . "全部数据";

                    $retarra[0]['addtime'] = '';

                    if ($_POST['supply']) {
                        exit(json_encode($retarra));
                    } else {
                        exit();
                    };

                }

            }


            $filename = $_POST['filename'];


            if ($filename) {

                $recid = $_POST['id'];

                $offset = $_POST['offset'];

                $pagesize = 3000;


                $data = HELPER::csv_get_lines($filename, $pagesize, $offset);


                if (empty(sizeof($data))) {


                    if ($_POST['typei'] == 1) {


                        $re1s = $db->query("SELECT * FROM {$prefix}_supply where name='" . $_POST['supname'] . "'");

                        $re1r = $db->getarray($re1s);

                        $csvid = $re1r['csvid'];

                        $idsup = $re1r['id'];

                        if (!empty($csvid)) $db->update("UPDATE {$prefix}_csv_records set ignoreid=CONCAT(ignoreid,IF(ignoreid='','',','),'" . $idsup . "') WHERE id in($csvid)");

                        if (!empty($idsup)) $db->update("UPDATE {$prefix}_supply set csvid=CONCAT(csvid,IF(csvid='','',','),'" . $recid . "') WHERE id =$idsup");

                        if (!empty($_POST['csvid'])) $csvidsql = " and csvid in(" . $_POST['csvid'] . ")";

                        $db->update("DELETE FROM php_mobiles WHERE process=1 and supply ='" . $_POST['supname'] . "'" . $csvidsql);

                    }


                    $msg['code'] = 1;

                    $msg['msg'] = "已经完成所有数据导入";

                    exit(json_encode($msg));

                }


                $x = 0;

                $sql = "";

                $success = 0;

                $fail = 0;

                $failinfo = "";

                $b = array("mobile", "price1", "price2", "price3", "init", "bewrite", "supply", "batch");


                $data = array_filter($data);


                $curid = $db->getarray($db->query("select auto_increment from information_schema.tables where table_schema='{$db_database}' and table_name='{$prefix}_mobiles'"));

                $curid = $curid['auto_increment'];


                $msg['data']['typei'] = 0;

                $msg['data']['supname'] = '';

                $msg['data']['csvid'] = '';

                if ($_POST['typei'] == 1) {

                    $msg['data']['typei'] = $_POST['typei'];

                    $msg['data']['supname'] = $_POST['supname'];

                    $msg['data']['csvid'] = $_POST['csvid'];

                    $forcesupply = "'" . $_POST['supname'] . "'";

                }


                foreach ($data as $key => $value) {


                    if (HELPER::not_mobile($value[0])) {

                        $k = $curid + $key;

                        foreach ($value as $key_1 => $value_1) {

                            if ($b[$key_1]) $sqltext[$k][$key_1] = "'" . HELPER::retcoding($value_1) . "'";

                        }


                        if ($forcesupply and empty($sqltext[$k]['8'])) $sqltext[$k]['8'] = $forcesupply;

                        $sqltext[$k]['1'] = is_numeric($value['1']) ? $value['1'] : getrond($value['2'], $setup['setadd']);

                        $sqltext[$k]['addtime'] = time();

                        $iscoms = is_numeric($value['1']) ? 1 : 0;


                        $sqltext[$k]['csvid'] = $recid;

//mysql_query("insert into {$prefix}_mobiles SET ".implode($sqltext,","));

                        $company = trim(HELPER::retcoding($value['10']));

                        $province = trim(HELPER::retcoding($value['11']));

                        $city = trim(HELPER::retcoding($value['12']));

                        $isrecom = ($value['8'] == 1) ? 1 : 0;


                        $face = ($value['9'] == 1) ? 1 : 0;

                        $contract = ($value['10'] == 1) ? 1 : 0;


                        $value = $value[0];

                        $n = 0;

                        $sqltext[$k]['fullarea'] = "'" . getscan($value) . "'";

//$a=HELPER::getru($value);

//$sqltext[$k]['cpreg_1']="'".$a['preg_1']."'";

//$sqltext[$k]['cpreg_2']="'".$a['preg_2']."'";

//$sqltext[$k]['cpreg_3']="'".$a['preg_3']."'";

//$a=HELPER::getru($value,1);

//$sqltext[$k]['lpreg_1']="'".$a['preg_1']."'";

//$sqltext[$k]['lpreg_2']="'".$a['preg_2']."'";

//$sqltext[$k]['lpreg_3']="'".$a['preg_3']."'";

                        $sqltext[$k]['fengshui'] = HELPER::fengshui($value);

                        $sqltext[$k]['rule'] = "'" . HELPER::getlast($value) . "'";


                        $precode = substr($value, 0, 7);


                        $sqltext[$k]['company'] = "'" . HELPER::fixdata($redis->hGet($precode, 'isp'), "company") . "'";

                        $sqltext[$k]['province'] = "'" . HELPER::fixdata($redis->hGet($precode, 'province'), "province") . "'";

                        $sqltext[$k]['city'] = "'" . HELPER::fixdata($redis->hGet($precode, 'city'), "city") . "'";


                        $sqltext[$k]['d1'] = "'" . substr($value, 0, 1) . "'";

                        $sqltext[$k]['d2'] = "'" . substr($value, 1, 1) . "'";

                        $sqltext[$k]['d3'] = "'" . substr($value, 2, 1) . "'";

                        $sqltext[$k]['d4'] = "'" . substr($value, 3, 1) . "'";

                        $sqltext[$k]['d5'] = "'" . substr($value, 4, 1) . "'";

                        $sqltext[$k]['d6'] = "'" . substr($value, 5, 1) . "'";

                        $sqltext[$k]['d7'] = "'" . substr($value, 6, 1) . "'";

                        $sqltext[$k]['d8'] = "'" . substr($value, 7, 1) . "'";

                        $sqltext[$k]['d9'] = "'" . substr($value, 8, 1) . "'";

                        $sqltext[$k]['d10'] = "'" . substr($value, 9, 1) . "'";

                        $sqltext[$k]['d11'] = "'" . substr($value, 10, 1) . "'";

                        $sqltext[$k]['precode'] = "'" . $precode . "'";

                        $sqltext[$k]['sr'] = "'" . HELPER::checkDateTime($value) . "'";

                        $sqltext[$k]['ql'] = "'" . HELPER::checkQL($value) . "'";

                        $sqltext[$k]['isrecom'] = "'" . $isrecom . "'";

                        $sqltext[$k]['face'] = "'" . $face . "'";

                        $sqltext[$k]['contract'] = "'" . $contract . "'";

                        $sqltext[$k]['iscoms'] = "'" . $iscoms . "'";

                        $sqltext[$k]['mulnum'] = "'" . HELPER::getmulnum($value) . "'";


                        $success++;

                    } else {

                        $fail++;

                        $failinfo .= "第" . ($offset + $key) . "行[" . $value[0] . "]号段暂不支持<Br>";

                    }

                    $x++;

                }


                foreach ($sqltext as $key => $value) {

                    $mainsql = $mainsql . "(" . implode($value, ",") . "),";

                }

                $mainsql = rtrim($mainsql, ",");


                mysql_query("INSERT INTO {$prefix}_mobiles (mobile,price1,price2,price3,init,bewrite,supply,batch,addtime,csvid,`fullarea`,fengshui,`rule`,`company`,`province`,`city`,`d1`,`d2`,`d3`,`d4`,`d5`,`d6`,`d7`,`d8`,`d9`,`d10`,`d11`,`precode`,`sr`,`ql`,`isrecom`,`face`,`contract`,`iscoms`,`mulnum`) VALUES " . $mainsql . " ON DUPLICATE KEY UPDATE mobile=VALUES(mobile), price1=VALUES(price1),price2=VALUES(price2), price3=VALUES(price3),init=VALUES(init), bewrite=VALUES(bewrite),supply=VALUES(supply), batch=VALUES(batch),addtime=VALUES(addtime), csvid=VALUES(csvid), fullarea=VALUES(fullarea),fengshui=VALUES(fengshui), rule=VALUES(rule),company=VALUES(company), province=VALUES(province),city=VALUES(city), d1=VALUES(d1),d2=VALUES(d2), d3=VALUES(d3),d4=VALUES(d4), d5=VALUES(d5),d6=VALUES(d6), d7=VALUES(d7),d8=VALUES(d8), d9=VALUES(d9), d10=VALUES(d10), d11=VALUES(d11),sr=VALUES(sr), ql=VALUES(ql),isrecom=VALUES(isrecom),face=VALUES(face),contract=VALUES(contract),iscoms=VALUES(iscoms),mulnum=VALUES(mulnum), process=0");


                $time_end = get_microtime();

                $ptime = $time_end - $time_start;

                $db->update("update {$prefix}_csv_records set success=success+$success,fail=fail+$fail,usetime=usetime+" . sprintf("%.5f", $ptime) . ",total=total+" . $x . ",failinfo=failinfo+'" . $failinfo . "' where id = $recid");


                mysql_close($db->link);

                $msg['code'] = 0;

                $msg['msg'] = "";

                $msg['data']['src'] = $filename;

                $msg['data']['id'] = $recid;

                $msg['data']['x'] = $x;

                $msg['data']['offset'] = $offset + $pagesize;


                exit(json_encode($msg));

            }


            set_time_limit(0);//防止超时

            ini_set("memory_limit", "512M");//防止内存溢出

            $upload = new UploadFile();

            $up = 1; // 上传状态 1 成功 0 失败

            $upload->maxSize = -1; // 设置上传文件大小

            $upload->allowExts = array('csv'); // 设置上传文件类型

            $upload->savePath = '../upload/system/csv/'; // 设置附件上传目录

            $upload->saveRule = 'create_guid'; // 上传文件命名规则


            // - 执行上传操作

            if (!$upload->upload()) { // 捕获上传异常

                if ($upload->nerror != 4) { // 上传文件如果不为空

                    $up = 0; // 上传状态 1 成功 0 失败

                }

            } else {

                $uploadList = $upload->getUploadFileInfo();    // 取得成功上传的文件信息

            }


            if ($up == 1) { // 如果上传成功


                $_POST['file'] = $uploadList['file'];

                $_POST['addtime'] = time();

                $_POST['orgfile'] = $_FILES['file']['name'];

                $db->insert_list("{$prefix}_csv_records", $_POST, '|file|addtime|orgfile');

                $id = $db->getid();

                $msg['code'] = 0;

                $msg['msg'] = "";

                $msg['data']['id'] = $id;


                $lines = 0;

                if ($fh = fopen($upload->savePath . $uploadList['file'], 'r')) {//打开文件

                    while (!feof($fh)) {//判断是否已经达到文件底部

                        if (fgets($fh)) {//读取一行内容

                            $lines++;

                        }

                    }

                }


                $msg['data']['typei'] = 0;

                $msg['data']['supname'] = '';

                $msg['data']['csvid'] = '';

                if ($_POST['typei'] == 1) {

                    $msg['data']['typei'] = $_POST['typei'];

                    $msg['data']['supname'] = $_POST['supname'];

                    $msg['data']['csvid'] = $_POST['csvid'];

                    if (!empty($_POST['csvid'])) {

                        $csvidsql = " and m.csvid in(" . $_POST['csvid'] . ")";

                    }

                    $db->update("UPDATE php_mobiles as m INNER JOIN php_mobiles as b ON m.id = b.id SET m.process=1 WHERE m.supply ='" . $_POST['supname'] . "'" . $csvidsql);

                }


                $msg['data']['lines'] = $lines - 3 - 1;

                $msg['data']['src'] = $upload->savePath . $uploadList['file'];

                exit(json_encode($msg));

            } else {

                $message = $upload->getErrorMsg();

            }

//unlink($sf);


            $smarty->assign('message', "导入成功，正在转向计算运属，请稍候..."); // 跳转消息

            $smarty->assign('jumpurl', "mobile.php?act=apilist"); // 跳转url

            $smarty->assign('jumptime', 2); // 跳转时间

            $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

            exit();


        }

        break;


    case 'getdata':


        require_once('../include/patten.php');

//exit($addsql);


        $page = empty($_GET['page']) ? 1 : $_GET['page'];

        $perpage = empty($_GET['limit']) ? 20 : $_GET['limit'];

        $pbegin = ($page * $perpage - $perpage) < 0 ? 0 : $page * $perpage - $perpage; // 起始数据


        if (empty($_REQUEST['mod'])) {

            $ordery = " order by m.id desc  ";


            $re1s = $db->query("select m.*,from_unixtime(m.addtime,'%Y-%m-%d') as addtime, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql $whereid $ordery limit $pbegin, $perpage");
            if (!is_numeric($pages)) $tal = $db->getarray($db->query("explain select * from {$prefix}_mobiles m  $addsql"));

        } elseif ($_REQUEST['action'] != 'modpro' and $_REQUEST['action'] != 'modcom') {
            $upsql = "select m.id, IF(m.city='',m.province,m.city) as listcity from {$prefix}_mobiles m $addsql";
            $tal = $db->getarray($db->query("select COUNT(m.id) as `rows` from {$prefix}_mobiles m  $addsql"));
        }


        $total = $tal['rows'];


        if ($_REQUEST['mod'] == "modall") {

            if ($_REQUEST['action'] == "detail") {

                $detail = $_REQUEST['detail'];

                $db->update("UPDATE php_mobiles SET detail = '" . $detail . "' WHERE id IN (SELECT id FROM (" . $upsql . ") t1)");

                exit();

            } elseif ($_REQUEST['action'] == "getcount") {


                $txt = "<div class='col-sm-12 col-xs-12'><table class='table table-bordered'><thead><tr><th>号段(未注归属地)</th><th>号码数量</th></tr>%s</thead><tbody></table>";


                //   $txt = sprintf("%s 每天有 %u 万人在访问！", $str, $number);

                $re1s = $db->query("select count(id) as count,precode from php_mobiles where province='未知' group by precode,province");

                while ($re1r = $db->getarray($re1s)) {

                    $pro .= "<tr><td>" . $re1r['precode'] . "</td><td>" . $re1r['count'] . "</td></tr>";

                }

                $txt = sprintf($txt, $pro);

                exit("$txt");


            } elseif ($_REQUEST['action'] == "pricebtn") {

                $price = $_REQUEST['price'];

                $PriceOperator = $_REQUEST['PriceOperator'];

                $db->update("UPDATE php_mobiles SET price1 = price1 " . $PriceOperator . $price . " WHERE id IN (SELECT id FROM (" . $upsql . ") t1)");

                exit();

            } elseif ($_REQUEST['action'] == "supplybtn") {

                $supplytext = $_REQUEST['supplytext'];

                $db->update("UPDATE ignore php_mobiles SET supply = '" . $supplytext . "' WHERE id IN (SELECT id FROM (" . $upsql . ") t1)");

                exit();

                //unlink($sf);


            } elseif ($_REQUEST['action'] == "modpro") {

                isRedis();

                $precode = trim($_REQUEST['precode_pro']);

                if (!is_numeric($precode) or !($precode > 1000000 and $precode < 1999999)) exit("请输入号码前7位数字");

                $_REQUEST['newcompany'] or exit("请选择运营商");

                $_REQUEST['newpro'] or exit("请选择省份");

                $onlycity = array("北京", "上海", "天津", "重庆");

                if (in_array($_REQUEST['newpro'], $onlycity)) $_REQUEST['newcity'] = $_REQUEST['newpro'];

                $_REQUEST['newcity'] or exit("请选择城市");


                if ($_REQUEST['proall'] == 0) {
                    $addall = " AND m.province ='未知' ";
                }


                $db->update("UPDATE php_mobiles as m INNER JOIN php_mobiles as b ON m.id = b.id SET m.company='" . $_REQUEST['newcompany'] . "',m.province='" . $_REQUEST['newpro'] . "',m.city='" . $_REQUEST['newcity'] . "' WHERE m.precode =" . $precode);


                $db->query("INSERT INTO {$prefix}_cus_precode (`precode`,`company`,`province`,`city`) VALUES ('" . $precode . "','" . $_REQUEST['newcompany'] . "','" . $_REQUEST['newpro'] . "','" . $_REQUEST['newcity'] . "') ON DUPLICATE KEY UPDATE company='" . $_REQUEST['newcompany'] . "',province='" . $_REQUEST['newpro'] . "',city='" . $_REQUEST['newcity'] . "'");


                $redis->hSet($precode, 'isp', $_REQUEST['newcompany']);

                $redis->hSet($precode, 'province', $_REQUEST['newpro']);

                $redis->hSet($precode, 'city', $_REQUEST['newcity']);


                exit("批量修改完成");


            } elseif ($_REQUEST['action'] == "supplydel") {


//   $db->del("delete from {$prefix}_mobiles WHERE id IN (SELECT id FROM (".$upsql.") t1)");

                if ($_POST['spemobile']) {

                    $spemobile = preg_split('/\s+/', trim($_POST['spemobile']));

                    $ret = "";

                    foreach ($spemobile as $key => $val) {

                        if (trim($val)) $ret = $ret . "`mobile` ='" . trim($val) . "' or ";

                    }

                    $ret = rtrim($ret, " or ");

                    $db->query("delete from php_mobiles where $ret");

                    exit();

                }


                if (empty(trim($_POST['supplysum'])) and empty(trim($_POST['supply']))) exit("失败了，批量删除必须针对某一个供应商。");


                $db->query("delete a from php_mobiles a inner join (" . $upsql . ") b on a.id=b.id");

                exit("批量删除完成");

                //unlink($sf);

            }


            exit('共有 <span style="font-size:2em;" class="layui-text-red"><strong id="modnum">' . $total . '</strong></span> 符合上述查询条件，你可以接着执行下列指操作');

        }


        unset($res);

        while ($re1r = $db->getarray($re1s)) {

            $re1r['mobile'] = HELPER::fix_mobile($re1r['mobile']);

            //"<h3><span class='layui-text-red'>".$re1r['mobile']."</span></h3>";

            $r = $res['data'][] = $re1r;

        }

        $res['code'] = 0;

        $res['count'] = $total;

        $res['msg'] = '';


        $res['pages'] = is_numeric($pages) ? $pages : ceil($total / $perpage);

        if (empty(sizeof($r))) $res['pages'] = 0;


        exit(json_encode($res));

        break;


    case 'batch':

        $mod = $_POST['mod'];

        $id = $_POST['id'];

        if (empty($mod) or empty($id)) die();

        $id = implode(",", $id);

        switch ($mod) {

            case 'del':

                $db->del("delete from {$prefix}_mobiles where id in($id)");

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

        $msg['code'] = 0;

        $msg['msg'] = '操作成功';

        exit(json_encode($msg));


        break;


    case 'apilist':


        if ($_POST) {

            $perpage = 10;

           // $apiaction = array('juhe', 'aliyun', 'icredit', 'szhc');

            //$api = in_array($_POST['api'], $apiaction) ? $_POST['api'] : 'juhe';  //阿里云此处语法报警

            switch ($_POST['api']) {
                case 'aliyun' :
                case 'icredit' :
                case 'szhc' :
                    $api = $_POST['api'];
                    break;
                default:
                    $api = 'juhe';
            }

            include_once("apifolder/" . $api . ".php");

            $msg['code'] = 0;

            $msg['msg'] = '';

            $msg['i'] = $i;

            exit(json_encode($msg));


        } else {


            if ($_GET['unknown']) {

                $db->query("update {$prefix}_mobiles set company='',province='',city='' where company='未知' or province='未知'");

            }


            $tal = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where company=''"));

// $tal     = $db->getarray($db->query("explain select * from {$prefix}_mobiles where company=''"));

            $total_1 = $tal['total'];


            $total = $total_1;


            $smarty->assign('total', $total);

        }


        break;


    case 'list':


        $re1s = $db->query("select allphone,nonephone from {$prefix}_setup where id =1");

        $re1r = $db->getarray($re1s);

        $smarty->assign('total', $re1r['allphone']);

        $smarty->assign('totaled', $re1r['nonephone']);


//        $tal     = $db->getarray($db->query("explain select * from {$prefix}_mobiles"));

//		$total   = $tal['rows'];

//        $smarty->assign('total', $total);

//

//	    $taled     = $db->getarray($db->query("select COUNT(id) as total from {$prefix}_mobiles where company=''"));

//		$totaled   = $taled['total'];

//		$smarty->assign('totaled', $totaled);


        break;


    case 'dopost':

        isRedis();

        $id = $_GET['id'];

        if ($id > 0) {

            $re1s = $db->query("select m.*,s.remark,c.orgfile,c.id as cid from {$prefix}_mobiles m left join {$prefix}_supply s on m.supply=s.name 

		 left join {$prefix}_csv_records c on m.csvid=c.id

		 where m.id = '$id'");

            $re1r = $db->getarray($re1s);

            $editlist = smarrayall($re1r);

            $smarty->assign('edit', $editlist); // 定义显示数组


        }


        $cn = $_POST['tj'] == 1 ? $_POST['cn'] : $_SESSION['cn'];

        $tk = $_POST['tj'] == 1 ? $_POST['tk'] : $_SESSION['tk'];

        $en = $_POST['tj'] == 1 ? $_POST['en'] : $_SESSION['en'];

        $html = $_POST['tj'] == 1 ? $_POST['html'] : $_SESSION['html'];


        $smarty->assign('cn', $cn); // 简

        $smarty->assign('tk', $tk); // 繁

        $smarty->assign('en', $en); // 英

        $smarty->assign('html', $html); // 用来控制可视化编辑器


        break;


    case 'checkmob':


        $str = "";

        $res['code'] = 0;

        $res['msg'] = "";

        $mobile = $_POST['mobile'];

        $mobile = explode("\n", $mobile);

        $mobile = array_filter($mobile);

//$mobile = explode(PHP_EOL, $mobile);


        $unique_arr = array_unique($mobile);

        // 获取重复数据的数组

        $repeat_arr = array_diff_assoc($mobile, $unique_arr);

        $repeat_arr = array_unique($repeat_arr);

        $repeat_arr = array_values($repeat_arr);


        if (sizeof($repeat_arr) > 0) {

            $str = "以下手机号码重复了：" . implode(" , ", $repeat_arr);

            $res['code'] = 1;

            $res['msg'] = $str;

            exit(json_encode($res));

        }


        foreach ($mobile as $key => $value) {

            if (!HELPER::not_mobile($value)) {

                $str = $str . $value . " . ";

            }

        }


        if ($str) {

            $str = "不是有效的电话号码：" . $str;

            $res['code'] = 1;

            $res['msg'] = $str;

        }


        exit(json_encode($res));


        break;


    case 'dopostsave':

        isRedis();

//13751713244

//13751713241

//13751713242

//13751713243


        $id = $_POST['id'];

        if ($id > 0) {

            $condition = 'id=' . $id; // 条件

//$db->update_list("{$prefix}_mobiles", $_POST, $condition, '|mobile|price1|price2|price3|price4|detail|init|bewrite|supply|batch|company|province|city');


            $re1s = $db->query("select * from {$prefix}_mobiles where id = '$id'");

            $re1r = $db->getarray($re1s);

            $_POST['mobile'] = $re1r['mobile'];

            $_POST['islease'] = $re1r['islease'];

            $_POST['issale'] = $re1r['issale'];

            $_POST['isrecom'] = $re1r['isrecom'];

            $_POST['addtime'] = $re1r['addtime'];

            $_POST['csvid'] = $re1r['csvid'];

            $_POST['fullarea'] = $re1r['isrecom'];

            $_POST['fengshui'] = $re1r['fengshui'];

            $_POST['rule'] = $re1r['rule'];

            $_POST['precode'] = $re1r['precode'];

            $_POST['d1'] = $re1r['d1'];

            $_POST['d2'] = $re1r['d2'];

            $_POST['d3'] = $re1r['d3'];

            $_POST['d4'] = $re1r['d4'];

            $_POST['d5'] = $re1r['d5'];

            $_POST['d6'] = $re1r['d6'];

            $_POST['d7'] = $re1r['d7'];

            $_POST['d8'] = $re1r['d8'];

            $_POST['d9'] = $re1r['d9'];

            $_POST['d10'] = $re1r['d10'];

            $_POST['d11'] = $re1r['d11'];

            $_POST['sr'] = HELPER::checkDateTime($_POST['mobile']);

            $_POST['ql'] = HELPER::checkQL($_POST['mobile']);

            $_POST['mulnum'] = HELPER::getmulnum($_POST['mobile']);

            $db->update_list("{$prefix}_mobiles", $_POST, $condition, '|mobile|price1|price2|price3|init|bewrite|supply|batch|company|province|city|isrecom|face|contract|mulnum');

//$db->del("delete from {$prefix}_mobiles where id='$id'");

//$db->query("INSERT INTO {$prefix}_mobiles (`id`,`mobile`,`company`,`province`,`city`,`price1`,`price2`,`price3`,`price4`,`detail`,`init`,`bewrite`,`supply`,`batch`,`addtime`,`fullarea`,`fengshui`,`rule`,`precode`,`d1`,`d2`,`d3`,`d4`,`d5`,`d6`,`d7`,`d8`,`d9`,`d10`,`d11`,`sr`,`ql`) VALUES ($id,'".$_POST['mobile']."','".$_POST['company']."','".$_POST['province']."','".$_POST['city']."','".$_POST['price1']."','".$_POST['price2']."','".$_POST['price3']."','".$_POST['price4']."','".$_POST['detail']."','".$_POST['init']."','".$_POST['bewrite']."','".$_POST['supply']."','".$_POST['batch']."','".$_POST['addtime']."','".$_POST['fullarea']."','".$_POST['fengshui']."','".$_POST['rule']."','".$_POST['precode']."','".$_POST['d1']."','".$_POST['d2']."','".$_POST['d3']."','".$_POST['d4']."','".$_POST['d5']."','".$_POST['d6']."','".$_POST['d7']."','".$_POST['d8']."','".$_POST['d9']."','".$_POST['d10']."','".$_POST['d11']."','".$_POST['sr']."','".$_POST['ql']."') ON DUPLICATE KEY UPDATE id=$id,mobile='".$_POST['mobile']."',company='".$_POST['company']."',province='".$_POST['province']."',city='".$_POST['city']."',price1='".$_POST['price1']."',price2='".$_POST['price2']."',price3='".$_POST['price3']."',price4='".$_POST['price4']."',detail='".$_POST['detail']."',init='".$_POST['init']."',bewrite='".$_POST['bewrite']."',supply='".$_POST['supply']."',batch='".$_POST['batch']."',addtime='".$_POST['addtime']."',fullarea='".$_POST['fullarea']."',fengshui='".$_POST['fengshui']."',rule='".$_POST['rule']."',precode='".$_POST['precode']."',d1='".$_POST['d1']."',d2='".$_POST['d2']."',d3='".$_POST['d3']."',d4='".$_POST['d4']."',d5='".$_POST['d5']."',d6='".$_POST['d6']."',d7='".$_POST['d7']."',d8='".$_POST['d8']."',d9='".$_POST['d9']."',d10='".$_POST['d10']."',d11='".$_POST['d11']."',sr='".$_POST['sr']."',ql='".$_POST['ql']."'");


            $jumpurl = "mobile.php?act=list";

        } else {

            $_POST['addtime'] = time();

            $mobile = $_POST['mobile'];

            $mobile = explode("\n", $mobile);

            $mobile = array_filter($mobile);

            foreach ($mobile as $key => $value) {

                $_POST['mobile'] = trim($value);


                $_POST['iscoms'] = is_numeric($_POST['price1']) ? 1 : 0;

                $_POST['price1'] = is_numeric($_POST['price1']) ? $_POST['price1'] : getrond($_POST['price2'], $setup['setadd']);


                $n = 0;

                $_POST['fullarea'] = getscan($_POST['mobile']);


//$a=HELPER::getru($value);

//$_POST['cpreg_1']=$a['preg_1'];

//$_POST['cpreg_2']=$a['preg_2'];

//$_POST['cpreg_3']=$a['preg_3'];

//

//$a=HELPER::getru($value,1);

//$_POST['lpreg_1']=$a['preg_1'];

//$_POST['lpreg_2']=$a['preg_2'];

//$_POST['lpreg_3']=$a['preg_3'];

                $_POST['fengshui'] = HELPER::fengshui($value);

                $_POST['rule'] = HELPER::getlast($value);


                $_POST['d1'] = substr($value, 0, 1);

                $_POST['d2'] = substr($value, 1, 1);

                $_POST['d3'] = substr($value, 2, 1);

                $_POST['d4'] = substr($value, 3, 1);

                $_POST['d5'] = substr($value, 4, 1);

                $_POST['d6'] = substr($value, 5, 1);

                $_POST['d7'] = substr($value, 6, 1);

                $_POST['d8'] = substr($value, 7, 1);

                $_POST['d9'] = substr($value, 8, 1);

                $_POST['d10'] = substr($value, 9, 1);

                $_POST['d11'] = substr($value, 10, 1);

                $_POST['sr'] = HELPER::checkDateTime($value);

                $_POST['ql'] = HELPER::checkQL($value);

                $_POST['mulnum'] = HELPER::getmulnum($value);


                $_POST['precode'] = substr($value, 0, 7);

                $_POST['company'] = HELPER::fixdata($redis->hGet($_POST['precode'], 'isp'), "company");

                $_POST['province'] = HELPER::fixdata($redis->hGet($_POST['precode'], 'province'), "province");

                $_POST['city'] = HELPER::fixdata($redis->hGet($_POST['precode'], 'city'), "city");


                $db->query("INSERT INTO {$prefix}_mobiles (`mobile`,`company`,`province`,`city`,`price1`,`price2`,`price3`,`init`,`bewrite`,`supply`,`batch`,`addtime`,`fullarea`,`fengshui`,`rule`,`precode`,`d1`,`d2`,`d3`,`d4`,`d5`,`d6`,`d7`,`d8`,`d9`,`d10`,`d11`,`sr`,`ql`,`isrecom`,`face`,`contract`,`iscoms`,`mulnum`) VALUES ('" . $_POST['mobile'] . "','" . $_POST['company'] . "','" . $_POST['province'] . "','" . $_POST['city'] . "','" . $_POST['price1'] . "','" . $_POST['price2'] . "','" . $_POST['price3'] . "','" . $_POST['init'] . "','" . $_POST['bewrite'] . "','" . $_POST['supply'] . "','" . $_POST['batch'] . "','" . $_POST['addtime'] . "','" . $_POST['fullarea'] . "','" . $_POST['fengshui'] . "','" . $_POST['rule'] . "','" . $_POST['precode'] . "','" . $_POST['d1'] . "','" . $_POST['d2'] . "','" . $_POST['d3'] . "','" . $_POST['d4'] . "','" . $_POST['d5'] . "','" . $_POST['d6'] . "','" . $_POST['d7'] . "','" . $_POST['d8'] . "','" . $_POST['d9'] . "','" . $_POST['d10'] . "','" . $_POST['d11'] . "','" . $_POST['sr'] . "','" . $_POST['ql'] . "','" . $_POST['isrecom'] . "','" . $_POST['face'] . "','" . $_POST['contract'] . "','" . $_POST['iscoms'] . "','" . $_POST['mulnum'] . "') ON DUPLICATE KEY UPDATE mobile='" . $_POST['mobile'] . "',company='" . $_POST['company'] . "',province='" . $_POST['province'] . "',city='" . $_POST['city'] . "',price1='" . $_POST['price1'] . "',price2='" . $_POST['price2'] . "',price3='" . $_POST['price3'] . "',init='" . $_POST['init'] . "',bewrite='" . $_POST['bewrite'] . "',supply='" . $_POST['supply'] . "',batch='" . $_POST['batch'] . "',addtime='" . $_POST['addtime'] . "',fullarea='" . $_POST['fullarea'] . "',fengshui='" . $_POST['fengshui'] . "',rule='" . $_POST['rule'] . "',precode='" . $_POST['precode'] . "',d1='" . $_POST['d1'] . "',d2='" . $_POST['d2'] . "',d3='" . $_POST['d3'] . "',d4='" . $_POST['d4'] . "',d5='" . $_POST['d5'] . "',d6='" . $_POST['d6'] . "',d7='" . $_POST['d7'] . "',d8='" . $_POST['d8'] . "',d9='" . $_POST['d9'] . "',d10='" . $_POST['d10'] . "',d11='" . $_POST['d11'] . "',sr='" . $_POST['sr'] . "',ql='" . $_POST['ql'] . "',isrecom='" . $_POST['isrecom'] . "',face='" . $_POST['face'] . "',contract='" . $_POST['contract'] . "',iscoms='" . $_POST['iscoms'] . "',mulnum='" . $_POST['mulnum'] . "'");


//$db->insert_list("{$prefix}_mobiles", $_POST, '|mobile|company|province|city|price1|price2|price3|price4|detail|init|bewrite|supply|batch|addtime|fullarea|fengshui|rule|precode|sutomo|d1|d2|d3|d4|d5|d6|d7|d8|d9|d10|d11');

            }

            $jumpurl = "mobile.php?act=list";

        }

//unlink($sf);

        $smarty->assign('message', "手机号码录入成功"); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');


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

            $upload->maxSize = -1; // 设置上传文件大小

            $upload->allowExts = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型

            $upload->savePath = '../upload/system/'; // 设置附件上传目录

            $upload->saveRule = 'create_guid'; // 上传文件命名规则


            // - 执行上传操作

            if (!$upload->upload()) { // 捕获上传异常

                if ($upload->nerror != 4) { // 上传文件如果不为空

                    $up = 0; // 上传状态 1 成功 0 失败

                }

            } else {

                $uploadList = $upload->getUploadFileInfo();    // 取得成功上传的文件信息

            }


            if ($up == 1) { // 如果上传成功


                // - 插入数据表

                $db->insert_list("{$prefix}_contact", $_POST, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_pic|tk_pic|en_pic|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');

                $message = $cn_title . '已经添加成功,正在返回联系我们列表!';

                $jumpurl = 'contact.php?act=list'; // 成功后跳转回

            } else {

                $message = $upload->getErrorMsg();

            }

        }

        // 跳转


        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

        exit();


        break;


    case 'edit':


        // - 安全检查、变量设置


        $id = f_int($_GET['id']);

        $url = $_GET['url'];

        $smarty->assign('id', $id); // 定义显示url

        $smarty->assign('url', $url); // 定义显示url


        $cn = $_POST['tj'] == 1 ? $_POST['cn'] : $_SESSION['cn'];

        $tk = $_POST['tj'] == 1 ? $_POST['tk'] : $_SESSION['tk'];

        $en = $_POST['tj'] == 1 ? $_POST['en'] : $_SESSION['en'];

        $html = $_POST['tj'] == 1 ? $_POST['html'] : $_SESSION['html'];


        $smarty->assign('cn', $cn); // 简

        $smarty->assign('tk', $tk); // 繁

        $smarty->assign('en', $en); // 英

        $smarty->assign('html', $html); // 用来控制可视化编辑器


        // - 输出编辑列表

        $re1s = $db->query("select * from {$prefix}_contact where id = '$id'");

        $re1r = $db->getarray($re1s);

        $re1r['timed'] = date("Y-m-d", $re1r[time]);

        $re1r['timet'] = date("H:i:s", $re1r[time]);

        $editlist = smarrayall($re1r);

        $smarty->assign('edit', $editlist); // 定义显示数组


        break;


    case 'editsave':


        // - 安全检查、变量设置

        $id = f_int($_POST['id']);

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

            $upload->maxSize = -1; // 设置上传文件大小

            $upload->allowExts = array('gif', 'jpg', 'png', 'jpeg'); // 设置上传文件类型

            $upload->savePath = '../upload/system/'; // 设置附件上传目录

            $upload->saveRule = 'create_guid'; // 上传文件命名规则


            // - 执行上传操作

            if (!$upload->upload()) { // 捕获上传异常

                if ($upload->nerror != 4) { // 上传文件如果不为空

                    $up = 0; // 上传状态 1 成功 0 失败

                }

            } else {

                $uploadList = $upload->getUploadFileInfo();    // 取得成功上传的文件信息

            }


            if ($up == 1) { // 如果上传成功


                // - 设定参数

                $_POST['time'] = time();

                $condition = 'id=' . $id; // 条件


                // - 编辑数据

                $db->update_list("{$prefix}_contact", $_POST, $condition, '|cn_title|tk_title|en_title|link|aid|compositor|available|cn_content|tk_content|en_content|cn_other|tk_other|en_other|cn_pic|tk_pic|en_pic');

                $message = $cn_title . '已经编辑成功,正在返回!';

                $jumpurl = base64_decode($_GET['url']); // 成功后跳转回


            } else {

                $message = $upload->getErrorMsg();

            }


        }

        // 跳转

        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

        exit();


        break;


    case 'view':


        // - 安全检查

        $id = f_int($_GET['id']);


        // - 输出列表

        $re1s = $db->query("select * from {$prefix}_contact where id = '$id'");

        $re1r = $db->getarray($re1s);

        $re1r['time'] = date("Y-m-d H:s", $re1r['time']);

        $viewlist = smarrayall($re1r);

        $smarty->assign('view', $viewlist); // 定义显示数组


        break;


    case 'groupconfirm':


        // - 设定参数

        $url = $_GET['url'];

        $operation = $_POST['operation'];

        $moderate = $_POST['moderate'];

        if ($operation == 'available') {

            $operationtxt = '<font color=#0066ff>显示</font>';

        } elseif ($operation == 'del') {

            $operationtxt = '<font color=#FF5B5B>删除</font>';

        }

        if (empty($moderate)) {

            $smarty->assign('message', '您没有选择任选项,请返回重新选择!'); // 跳转消息

            $smarty->assign('jumpurl', base64_decode($_GET['url'])); // 跳转url

            $smarty->assign('jumptime', 2); // 跳转时间

            $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

            exit();

        }

        foreach ($moderate as $val) {

            $moderatelist = $moderatelist . $val . ',';

            $re1s = $db->query("select * from {$prefix}_contact where id = '$val'");

            $re1r = $db->getarray($re1s);

            $message .= '确认要' . $operationtxt . $re1r['cn_title'] . '吗..<br>';

        }

        $moderatelist = substr($moderatelist, 0, -1);


        $action = 'contact.php?act=group&operation=' . $operation . '&moderatelist=' . $moderatelist . '&url=' . $url;


        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('action', $action); // 跳转url

        $smarty->display('skins/' . $b_skins . '/zt_confirm.html');

        exit();


        break;


    case 'group':


        // - 设定参数

        $operation = $_GET['operation'];

        $moderatelist = $_GET[moderatelist];

        $moderate = explode(",", $moderatelist);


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

                $message .= $re1r['cn_title'] . '已经' . $operationtxt . '操作成功..<br>';

            }

        } elseif ($operation == 'del') { // 选择删除操作

            $operationtxt = '<font color=#FF5B5B>删除</font>';

            foreach ($moderate as $val) {

                $re1s = $db->query("select * from {$prefix}_contact where id = '$val'");

                $re1r = $db->getarray($re1s);

                $db->del("delete from {$prefix}_contact where id='$val'");

                $message .= $re1r['cn_title'] . '已经' . $operationtxt . '操作成功..<br>';

            }

        }


        // 跳转

        $jumpurl = base64_decode($_GET['url']); // 跳转回路径

        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

        exit();


        break;


    case 'delconfirm':


        $id = f_int($_GET['id']);

        $url = $_GET['url'];

        $re1s = $db->query("select * from {$prefix}_contact where id = '$id'");

        $re1r = $db->getarray($re1s);

        $action = 'contact.php?act=del&id=' . $id . '&page=' . $page . '&url=' . $url;

        $message = '确认要删除' . $re1r['cn_title'] . '吗';


        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('action', $action); // 跳转url

        $smarty->display('skins/' . $b_skins . '/zt_confirm.html');

        exit();


        break;


    case 'del':


        // 提交示例contact.php?act=del&id=5

        $id = f_int($_GET['id']);

        $re1s = $db->query("select * from {$prefix}_contact where id = '$id'");

        $re1r = $db->getarray($re1s);

        $message = $re1r['cn_title'] . '已经被删除,正在返回!';

        $jumpurl = base64_decode($_GET['url']);

        // 删除操作

        $db->del("delete from {$prefix}_contact where id='$id'");


        // 跳转

        $smarty->assign('message', $message); // 跳转消息

        $smarty->assign('jumpurl', $jumpurl); // 跳转url

        $smarty->assign('jumptime', 2); // 跳转时间

        $smarty->display('skins/' . $b_skins . '/zt_messjump.html');

        exit();


        break;

}


/**
 *
 * +-------------------------------------------------------------------
 * 调用联系我们文件
 *
 * +-------------------------------------------------------------------
 */

// 程序结束时间

$smarty->assign('ptime', ptime($time_start));

$smarty->assign('act', $act);

$smarty->display('skins/' . $b_skins . '/zt_mobile.html');

?>