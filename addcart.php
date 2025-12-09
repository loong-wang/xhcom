<?php



require_once('include/config.php');             // 调用配置文件
require_once('include/db_mysql.php');           // 调用数据库类
require_once('include/common.inc.php');         // 调用公共配置文件
require_once('include/smarty_con.php');         // 调用smarty文件
require_once('include/function.php');           // 调用基本函数库
require_once('include/page.class.php');         // 调用分页类


require_once('include/include_top.php');        // 调用头部标签
require_once('include/include_default.php');    // 调用默认固定标签
require_once('include/include_about.php');      // 调用关于我们标签
require_once('include/include_ad.php');         // 调用广告标签
//require_once('include/include_article.php');    // 调用文章标签
require_once('include/include_case.php');       // 调用项目标签
require_once('include/include_contact.php');    // 调用联系我们标签
//require_once('include/include_down.php');       // 调用下载标签
require_once('include/include_news.php');       // 调用新闻标签
//require_once('include/include_person.php');     // 调用诚聘英才标签
require_once('include/include_product.php');    // 调用产品标签
//require_once('include/include_resource.php');   // 调用资源标签
//require_once('include/include_service.php');    // 调用客户服务标签
require_once('include/include_vote.php');       // 调用投票标签
require_once('include/include_blog.php');       // 调用博客标签
require_once('include/include_photo.php');      // 图片标签


function addCart($id)
{
if(!empty($_COOKIE["shoppingcart"]))
        $shoppingcart=unserialize(stripslashes($_COOKIE["shoppingcart"]));
    else
        $shoppingcart=array();
    if(isset($id)){
	   array_push($shoppingcart,$id);
      $shoppingcart= array_unique($shoppingcart);
    }
    setcookie('shoppingcart',serialize($shoppingcart));//商品属性进行序列化保存到cookie中
}




function delCart($shop_car, $del)
{

$shop_car=unserialize(stripslashes($_COOKIE["shoppingcart"]));


foreach($shop_car as $k=>$v){
    if($v == $del){
      unset($shop_car[$k]);
    }
}


    setcookie('shoppingcart', serialize($shop_car));
    header("Location: ".$_SERVER['HTTP_REFERER']);
}
 

function delAll()
{
    setcookie('shoppingcart', '', time() - 3600);
	header("Location: ".$_SERVER['HTTP_REFERER']);
}

$act=$_GET['act'];
$id=$_GET['id'];
$mobile=$_GET['mobile'];
if($act=='addCart'){
 addCart($id,$mobile);
 exit("加入购物车操作成功");
}
if($act=='del'){
 delCart($_COOKIE["shoppingcart"],$id);
 exit("加入购物车操作成功");
}
if($act=='clearall'){
 delAll();
}




if(!empty($_COOKIE["shoppingcart"])){
 $shoppingcart=unserialize(stripslashes($_COOKIE["shoppingcart"]));

$idsql=implode($shoppingcart,",");
$mysql="select m.id,m.mobile,m.addtime,m.city,m.province,m.company,m.price1,m.price3,m.face from {$prefix}_mobiles m where id in (".$idsql.") order by find_in_set(id,'".$idsql."')";
$re1s = $db->query($mysql);
$i=0;
$money=0;
$mobs="";
while($re1r = $db->getarray($re1s)) {
  $price1=ceil((100+$discount)/100*$re1r['price1']);
  $re1r['mkprice1']="¥ ".($price1>=10000 ? $price1/10000 .'万' : $price1);
  $re1r['priceall']=(empty($re1r['face'])?("¥ ".($re1r['price1']+$re1r['price3'])):"面议");
  if($re1r['face']){
    $flag="大于";
  }else{
    $money=$money+$re1r['price1']+$re1r['price3'];
  }
  $re1r['price1']="¥ ".$price1;
  $re1r['price1']=empty($re1r['face'])?$re1r['price1']:'面议';
  $re1r['price3']="¥ ".$re1r['price3'];
  $re1r['area']=$re1r['province'].$re1r['city'];
  $re1r['myurl']=$root."/viewmobile/".$re1r['id'].".html";
  $re1r['truemobile']=$re1r['mobile'];
  $mobs=$mobs.$re1r['truemobile']."<Br>";
  $re1r['mobile']=HELPER::fix_mobile($re1r['mobile']);
  $shoppingcart['data'][$i] = smarrayall($re1r);
  $i++;
}
 $shoppingcart['count']=$i;
 $shoppingcart['mobs']=$mobs;
 $shoppingcart['money']=$flag.$money;
 $smarty->assign('shoppingcart', $shoppingcart);
}


$smarty->display($disk.'/'.'skins/'.$skins.$app.'/addcart.html');


 
?>