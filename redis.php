<?php


//require_once('include/config.php');             // 调用配置文件
//require_once('include/db_mysql.php');           // 调用数据库类
//require_once('include/common.inc.php');         // 调用公共配置文

require_once('PHPExcel-1.8/Classes/PHPExcel/IOFactory.php');



function writeMessage($filename) {
    require_once 'PHPExcel-1.8/Classes/PHPExcel.php';
    require_once 'PHPExcel-1.8/Classes/PHPExcel/IOFactory.php';
    require_once 'PHPExcel-1.8/Classes/PHPExcel/Reader/Excel5.php';
    
    // 不同的后缀文件需要不同的加载方式
    $extension = strtolower( pathinfo($filename, PATHINFO_EXTENSION) );
    if ($extension =='xlsx') {
        $objReader = new PHPExcel_Reader_Excel2007();
        $objPHPExcel = $objReader ->load($filename);
    }else{
        $objReader = PHPExcel_IOFactory::createReader('Excel5');//use excel2007 for 2007 format 
        $objPHPExcel = $objReader->load($filename); //$filename可以是上传的文件，或者是指定的文件
    }
    
    $sheet = $objPHPExcel->getSheet(0); 
    $highestRow = $sheet->getHighestRow(); // 取得总行数 
    $highestColumn = $sheet->getHighestColumn(); // 取得总列数
    $k = 0; 
    //循环读取excel文件,读取一条,插入一条

    $product_name   = $objPHPExcel->getActiveSheet()->getCell("A2")->getValue();
    $policy_code    = $objPHPExcel->getActiveSheet()->getCell("B2")->getValue();
    $cus_name       = $objPHPExcel->getActiveSheet()->getCell("C2")->getValue();
    $insured_person = $objPHPExcel->getActiveSheet()->getCell("D2")->getValue();
    $accept_date    = $objPHPExcel->getActiveSheet()->getCell("E2")->getValue();
    $valid_date     = $objPHPExcel->getActiveSheet()->getCell("F2")->getValue();
    $end_date       = $objPHPExcel->getActiveSheet()->getCell("G2")->getValue();

    if( $product_name   == "产品名称" && 
        $policy_code    == "单号" && 
        $cus_name       == "名称" && 
        $accept_date    == "签发日" 
    ){

        $cfName = '';
        for($j=3;$j<=$highestRow;$j++){
            // 搜索标记
            $data['product_name']   = $objPHPExcel->getActiveSheet()->getCell("A".$j)->getValue();
            $data['policy_code']    = $objPHPExcel->getActiveSheet()->getCell("B".$j)->getValue();
            $data['cus_name']       = $objPHPExcel->getActiveSheet()->getCell("C".$j)->getValue();
            $data['insured_person'] = $objPHPExcel->getActiveSheet()->getCell("D".$j)->getValue();
            $data['accept_date']    = $objPHPExcel->getActiveSheet()->getCell("E".$j)->getValue();
            $data['valid_date']     = $objPHPExcel->getActiveSheet()->getCell("F".$j)->getValue();
            $data['end_date']       = $objPHPExcel->getActiveSheet()->getCell("G".$j)->getValue();
            
            $this->Bguser->useTable='orders';
            $this->Bguser->id = null;
            if( !empty($data['policy_code']) ){
                $rel = $this->Bguser->save($data);
            }
        }
    }else{
        $this->Session->setFlash("上传模板错误，请检查模板！");
        $this->redirect("orderList");
    }
    return $cfName;
}


echo writeMessage('200317.xls');
exit();


$redis = new Redis();  
$redis->connect('127.0.0.1', 6379);//serverip port
$redis->auth('PNTb8jLNSc');//my redis password 



$redis->hSet('1300000', 'province', '山东');
$redis->hSet('1300000', 'city', '济南');
$redis->hSet('1300000', 'isp', '联通');


echo $redis->hGet('1300000', 'province');
echo $redis->hGet('1300000', 'city');
echo $redis->hGet('1300000', 'isp');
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