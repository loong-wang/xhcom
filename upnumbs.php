<?php
require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文



function batchUpdate($data, $field, $params = [])
{
global $prefix;
   if (!is_array($data) || !$field || !is_array($params)) {
      return false;
   }


    $updates = parseUpdate($data, $field);
	
    $where = parseParams($params);

    // 获取所有键名为$field列的值，值两边加上单引号，保存在$fields数组中
    // array_column()函数需要PHP5.5.0+，如果小于这个版本，可以自己实现，
    // 参考地址：http://php.net/manual/zh/function.array-column.php#118831
    $fields = array_column($data, $field);
    $fields = implode(',', array_map(function($value) {
        return "'".$value."'";
    }, $fields));

    $sql = sprintf("UPDATE `%s` SET %s WHERE `%s` IN (%s) %s", "{$prefix}_mobiles", $updates, $field, $fields, $where);

   return $sql;
}

/**
 * 将二维数组转换成CASE WHEN THEN的批量更新条件
 * @param $data array 二维数组
 * @param $field string 列名
 * @return string sql语句
 */
function parseUpdate($data, $field)
{
    $sql = '';
    $keys = array_keys(current($data));
    foreach ($keys as $column) {

        $sql .= sprintf("`%s` = CASE `%s` \n", $column, $field);
        foreach ($data as $line) {
            $sql .= sprintf("WHEN '%s' THEN '%s' \n", $line[$field], $line[$column]);
        }
        $sql .= "END,";
    }

    return rtrim($sql, ',');
}

/**
 * 解析where条件
 * @param $params
 * @return array|string
 */
function parseParams($params)
{
   $where = [];
   foreach ($params as $key => $value) {
      $where[] = sprintf("`%s` = '%s'", $key, $value);
   }
   
   return $where ? ' AND ' . implode(' AND ', $where) : '';
}

$re0s = $db->query("select * from {$prefix}_setup where id=1");
$re0r = $db->getarray($re0s);
$currentid=$re0r['currentid'];


$data=array();



$re1s = $db->query("select * from {$prefix}_mobiles where id>$currentid limit 5000");


while($re1r = $db->getarray($re1s)) {
 $getnumbs=HELPER::getnumbs($re1r['mobile']);
 $res=array("id" => $re1r['id'],"d1" => $getnumbs['d1'],"d2" => $getnumbs['d2'],"d3" => $getnumbs['d3'],"d4" => $getnumbs['d4'],"d5" => $getnumbs['d5'],"d6" => $getnumbs['d6'],"d7" => $getnumbs['d7'],"d8" => $getnumbs['d8'],"d9" => $getnumbs['d9'],"d10" => $getnumbs['d10'],"d11" => $getnumbs['d11']);
 array_push($data,$res);
}

if(sizeof($data)>0){

 $db->query(batchUpdate($data, 'id'));
 
 $lastid=end($data)['id'];
 $db->update("update {$prefix}_setup set currentid=".$lastid." where id=1");
 echo '<head><meta http-equiv="refresh" content="10"><meta http-equiv="refresh" content="3;url=upnumbs.php"></head>';

}else{
 die("已完成所有任务");
}
exit();





?>