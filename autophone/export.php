<?php


require_once('../include/config.php');             // 调用配置文件
require_once('../include/db_mysql.php');           // 调用数据库类
require_once('../include/common.inc.php');         // 调用公共配置文



set_time_limit(0);
ini_set("memory_limit", "2048M");


$redis = new Redis();  
$redis->connect('127.0.0.1', 6379);//serverip port
$redis->auth('PNTb8jLNSc');//my redis password 
$re1s = $db->query("select * from {$prefix}_cus_precode");



//echo $redis->hGet('1304734', 'province');
//echo $redis->hGet('1304734', 'city');
//echo $redis->hGet('1304734', 'isp');

//$r=$redis->hGetAll('percode_data');
//echo sizeof($r);
//echo $redis->hGet('1375171', 'province');
//echo $redis->hGet('1375171', 'city');
//echo $redis->hGet('1375171', 'isp');
//exit();



$typeinfo=array("filename"=>'200318.csv',
                "newdata"=>'2020年2月',
				"newinfo"=>'移动号段：<br>134 135 136 137 138 139 147 148 150 151 152 157 158 159 172 178 182 183 184 187 188 195 198<br>联通号段：<br>130 131 132 145 146 155 156 166 167 171 175 176 185 186<br>电信号段：<br>133 149 153 173 174 177 180 181 189 191 199<br>虚拟运营商:<br>162 165 167 170 171');


function writeMessage($filename) {
    require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
    require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';
    require_once 'PHPExcel-1.8/Classes/PHPExcel/Reader/Excel5.php';
    
    // 不同的后缀文件需要不同的加载方式
    $extension = strtolower( pathinfo($filename, PATHINFO_EXTENSION) );
	//End of script output before headers: export.php
    if ($extension =='xlsx') {
        $objReader = new PHPExcel_Reader_Excel2007();
		$objReader->setReadDataOnly(TRUE); //加上这行，速度就提上来了
        $objPHPExcel = $objReader ->load($filename);
	}elseif($extension =='csv'){
	     $objReader = PHPExcel_IOFactory::createReader('CSV')
  		 ->setDelimiter(',')  
  		 ->setInputEncoding('GBK') //不设置将导致中文列内容返回boolean(false)或乱码   
  		 ->setEnclosure('"')
  		 ->setSheetIndex(0); 
		$objPHPExcel = $objReader->load($filename);
    }else{
        $objReader = PHPExcel_IOFactory::createReader('Excel5');//use excel2007 for 2007 format 
		$objReader->setReadDataOnly(TRUE); //加上这行，速度就提上来了
        $objPHPExcel = $objReader->load($filename); //$filename可以是上传的文件，或者是指定的文件
    }
    
    $sheet = $objPHPExcel->getSheet(0); 
	global $highestRow;
    $highestRow = $sheet->getHighestRow(); // 取得总行数 


    $highestColumn = $sheet->getHighestColumn(); // 取得总列数
    $k = 0; 

    //循环读取excel文件,读取一条,插入一条

$start=2;   //第几行开始读起
 for($j=$start;$j<=$highestRow;$j++){
            // 搜索标记
            $data[$j-$start]['percode']   = $objPHPExcel->getActiveSheet()->getCell("A".$j)->getValue();
            $data[$j-$start]['province']    = $objPHPExcel->getActiveSheet()->getCell("B".$j)->getValue();
            $data[$j-$start]['city']       = $objPHPExcel->getActiveSheet()->getCell("C".$j)->getValue();
            $data[$j-$start]['company'] = $objPHPExcel->getActiveSheet()->getCell("D".$j)->getValue();

 }
    return $data;
}


$rtarray=writeMessage($typeinfo['filename']);


//$str_tmp="<?php"."\r\n"; //开始符。$str_tmp为即将累加的变量。
//$str_tmp.='$percode_db=array();'."\r\n";
//$str_tmp.='$percode_db["highestrow"]="'.$highestRow.'";'."\r\n";
//$str_tmp.='$percode_db["newdata"]="'.$typeinfo['newdata'].'";'."\r\n";
//$str_tmp.='$percode_db["newinfo"]="'.$typeinfo['newinfo'].'";'."\r\n";
//$str_end='?php>';
//foreach($rtarray as $key => $val){
// $str.='$percode_db['.$val['percode'].']=array("province"=>"'.$val['province'].'","city"=>"'.$val['city'].'","company"=>"'.$val['company'].'");'."\r\n";
//}
//
//$fp=fopen("percode.php","w"); //写方式打开文件
//fwrite($fp,$str_tmp.$str.$str_end); //存入内容
//fclose($fp); //关闭文件
//exit();



$redis->hSet('percode_data', 'highestrow', $highestRow);
$redis->hSet('percode_data', 'newdata', $typeinfo['newdata']);
$redis->hSet('percode_data', 'newinfo', $typeinfo['newinfo']);

foreach($rtarray as $key => $val){
 $redis->hSet($val['percode'], 'province', $val['province']);
 $redis->hSet($val['percode'], 'city', $val['city']);
 $redis->hSet($val['percode'], 'isp', $val['company']);
}





while($re1r = $db->getarray($re1s)) {
 $redis->hSet($re1r['precode'], 'province', $re1r['province']);
 $redis->hSet($re1r['precode'], 'city', $re1r['city']);
 $redis->hSet($re1r['precode'], 'isp', $re1r['company']);
}

exit("已经全部更新成功。");



//
//$redis->hSet('1300000', 'province', '山东');
//$redis->hSet('1300000', 'city', '济南');
//$redis->hSet('1300000', 'isp', '联通');
//
//
//echo $redis->hGet('1300000', 'province');
//echo $redis->hGet('1300000', 'city');
//echo $redis->hGet('1300000', 'isp');
//$str="123457";
//$stred=preg_split('//',$str);
//$stred=array_filter($stred);
//if(sizeof($stred)){
// $iurl=implode("/",$stred);
// $path=$_SERVER["DOCUMENT_ROOT"]."/datacache/".$iurl;
// if(!is_dir($path)) $flag = mkdir($path,0777,true);
// file_put_contents($path."/q.php","378197289".PHP_EOL,FILE_APPEND);
//}
//echo mkdir($_SERVER["DOCUMENT_ROOT"]."/datacache/3/4/5/9",0755,true);


//$re0s = $db->query("select * from {$prefix}_setup where id=1");
//$re0r = $db->getarray($re0s);
//$redisid=$re0r['redisid'];
//$re1s = $db->query("select * from {$prefix}_mobiles where id>$redisid limit 100");
//while($re1r = $db->getarray($re1s)) {
// HELPER::redisscan(trim($re1r['mobile']),0,$re1r['id']);
//}








//$redis ->sAdd( "133" , "1536552"); 
//$redis ->sAdd( "133" , "1536551"); 
//$redis ->sAdd( "445" , "1536553"); 
//$redis ->sAdd( "445" , "1536554"); 
//$redis ->sAdd( "445" , "1536555"); 
//print_r($redis->sMembers('133'));



?>