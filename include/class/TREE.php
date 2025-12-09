<?php
class TREE{
public static $depth_counut = 0; 
public static $arrTree = array(); //使用static代替global
private static function getConst($arrCat, $parent_id,$depth){

			$de=$depth;
            $depth=empty($depth)?5000:$depth-1;
//			$value=$arrCat[$parent_id];
//			print_r($value);
            if( empty($arrCat)) return FALSE;
        //    $arrTree[] = $this->getTitleById($arrCat,$parent_id);
            foreach($arrCat as $key => $value)
            {
                if($value['parent'] == $parent_id)
                {
                    self::$arrTree[] = $value['id'];
                    unset($arrCat[$key]); //注销当前节点数据，减少已无用的遍历
                    self::$depth_counut++;
					if(self::$depth_counut>$depth){
					 self::$depth_counut=0;
					}else{
					self::getMenuTree($arrCat, $value['id'],$de);
					}
                    
                }
				
            }
			
            return is_array(self::$arrTree)?implode(",",self::$arrTree):'';
}

public static function delAge() {
	    self::$arrTree=array();
}

public static function getMenuTree($arrCat, $parent_id = 0,$depth=0)
{
$const=self::getConst($arrCat, $parent_id,$depth);
return $const;
}


public static function parseTree($tree, $root = 0 ,$lever=0) {
    $nested = array();
	$lever++;
    foreach($tree as $index => $child) {
        if($child['parent'] == $root) {
            unset($tree[$index]);
			$child['lever']=$lever;
            $child['children'] = self::parseTree($tree, $child['id'],$lever);
            $nested[] = $child;
        }
    }
    return empty($nested) ? null : $nested;
}


	
//打印家谱树（递归）
public static function getFather($area,$id){
   static $row=array();
	foreach($area as $v){
	   if($v['id']==$id){//假如找到的元素id为传进来的id(8)
	     $row[]=$v['id'];//把这个元素加到数组中去
		 if($v['parent']!==0){//只要这个元素的parent不为0，表明它还有上一层父元素，就用下面一行代码去找父元素
		 self::getFather($area,$v['parent']);//然后依次通过这条记录中的parent，找id等于parent的父元素
		 }
	   }
	}
  return $row;
  return is_array($row)?implode(",",$row):'';
}


public static function getTitleById($area,$id){//自己封装了一个方法，传入Id就会返回Title;
    $result=array();    
    foreach($area as $v){
        if($v['id'] == $id){
            $result = $v;
        }else{
            continue;
        }
    }
    return $result;
}









public static function arr_foreach($array,$depth){
   $temp=array();
   if(is_array($array)){
     foreach ($array as $key=>$value )
     {
       if(is_array($value)){
         if($value['lever']<$depth+1) $temp[$key]=self::arr_foreach($value,$depth);
       }
       else{
         $temp[$key]=$value;
       }
     }
   }
   return $temp;
}






public static function list_foreach($array){
global $type;
$html="";

	foreach ($array as $key=>$value ){
$html.='<li class="clickable '.($value['id']==$_COOKIE['showid']?'sortableListsOpen':'').'"><div><i class="fa fa-exchange" ></i> <span class="clickable"><input type="text" class="hide orders" name="displayorder['.$value['id'].']" value="'.$value['compositor'].'"><input type="text" class="hide didnum" name="didnum['.$value['id'].']" value="'.$value['parent'].'"><input class="thiid clickable" name="moderate[]" type="checkbox" id="moderate" value="'.$value['id'].'"> '.$value['name'].'&nbsp;&nbsp;<a href="product_dir.php?act=create&did='.$value['id'].'" title="添加子分类" class="clickable" ><i class="fa fa-plus"></i> 添加子分类</a></span><span class="fright clickable">'.($value['type']=='info'?'':'<a href="product.php?did='.$value['id'].'&key=cn_title&available=2&stime='.(date("Y")-10)."-".date("m-d").'&etime='.date("Y-m-d",time()).'&ss=&order=compositor&sc=asc&pe=20&act=list&ser=1&Submit=%E6%90%9C%E7%B4%A2" title="所有文章" class="clickable" >所有文章</a>&nbsp;-&nbsp;').'<a href="product_dir.php?act=edit&id='.$value['id'].'" title="编辑" class="clickable" >编辑</a>&nbsp;-&nbsp;<a href="product_dir.php?act=delconfirm&id='.$value['id'].'" onclick="return confirm(\'确认删除此分类吗？\');return false;" title="删除" class="clickable" >删除</a> (显示：<img src="skins/default/images/'.(empty($value['available'])?'decline':'check').'_inline.gif" width="12" height="14" border="0" /> 类型：'.$type[$value['type']].')</span></div>';
if(is_array($value['children']) && sizeof($value['children'])>0) $html.="<ul>".self::list_foreach($value['children'])."</ul>";
$html.='</li>';
}
return $html;
}


public static function pointNum($num){
$str="";
for ($i = 0; $i < $num; $i++) {
$str.='---';
}
return $str;
}

public static function list_option($array,$sid,$disable,$front){
$option="";
	foreach ($array as $key=>$value){
	if($disable && (is_array($value['children']) or $value['type']=='info')){
$option.='<optgroup label="'.self::pointNum($value['lever']).$value['name'].'"></optgroup>';	
	}else{
	 if($front){
	   $option.='<option '.(($value['id']==$sid)?'selected':'').' value="'.$value['route'].'">'.self::pointNum($value['lever']).$value['name'].'</option>';
	 }else{
       $option.='<option '.(($value['id']==$sid)?'selected':'').' value="'.$value['id'].'">'.self::pointNum($value['lever']).$value['name'].'</option>';	 
	 }

	}
	  if(is_array($value['children']) && sizeof($value['children'])>0) $option.=self::list_option($value['children'],$sid,$disable,$front);
   }
return $option;
}

public static function list_checkbox($array,$sid,$spoint){
$option="";
foreach ($array as $key=>$value){
	if(empty($value['parent'])) $spoint='';
	$option.='<tr><td class="text-left"><div style="'.(($value['lever']>1)?'padding-left:'.(($value['lever']-1)*40).'px;':'').'height:30px;line-height:30px;'.($value['lever']>1?'background:url(\'./resource/images/bg_repno.gif\') no-repeat -'.(245-($value['lever']-2)*20).'px -545px;':'').'"><input '.($value['type']=='info'?'disabled="disabled"':'').' name="applyto[]" value="'.$value['id'].'" id="cb'.$spoint.'_'.$value['id'].'" type="checkbox"  onclick="downup(this);"> '.$value['name'].'</div></td></tr>';
	
	  if(is_array($value['children']) && sizeof($value['children'])>0){
	  $spoint=$spoint."_".$value['id'];
	  $option.=self::list_checkbox($value['children'],$sid,$spoint);
	  }
}		
return $option;
}



public static function get_tree_ul($data, $fid, $depth=0) {
    $data=self::parseTree($data,$fid);
    $depth=empty($depth)?5000:$depth;
    $data=self::arr_foreach($data,$depth);
	return self::list_foreach($data);
  //  return implode('', $html_left);
}
public static function get_tree_option($data, $fid, $depth=0,$sid=0,$disable=false,$front=false) {
    $data=self::parseTree($data,$fid);
    $depth=empty($depth)?5000:$depth;
    $data=self::arr_foreach($data,$depth);
	return self::list_option($data,$sid,$disable,$front);
}
public static function get_tree_checkbox($data, $fid, $depth=0,$sid=0,$disable=false) {
    $data=self::parseTree($data,$fid);
    $depth=empty($depth)?5000:$depth;
    $data=self::arr_foreach($data,$depth);
	return self::list_checkbox($data,$sid);
}




}
?>