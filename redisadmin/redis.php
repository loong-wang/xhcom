<?php
$redis = new Redis();  
$redis->connect('127.0.0.1', 6379);//serverip port
$redis->auth('mypassword');//my redis password 



$redis->hSet('h',$value_1,time_1);
$redis->hSet('h',$value_2,time_2);



?>