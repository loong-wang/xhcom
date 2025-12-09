<?php
 if(isWeixin()){
   include_once(__DIR__."/jsapi.php");
 }else{
   include_once(__DIR__."/wxh5.php");
 }
?>