<?php

function getrond($price,$isopen){
if(empty($isopen)) return 0;
$price=round($price);
switch($price) {
case 0:
return 200+$price;
break;
case $price>=-1 && $price<=299:
return 200+$price;
break;
case $price>=300 && $price<=499:
return 380+$price;
break;
case $price>=500 && $price<=799:
return 556+$price;
break;
case $price>=800 && $price<=1499:
return 578+$price;
break;
case $price>=1500 && $price<=1999:
return 818+$price;
break;
case $price>=2000 && $price<=2499:
return 918+$price;
break;
case $price>=2500 && $price<=2999:
return 1088+$price;
break;
case $price>=3000 && $price<=3499:
return 1188+$price;
break;
case $price>=3500 && $price<=3999:
return 1288+$price;
break;
case $price>=4000 && $price<=5999:
return 1388+$price;
break;
case $price>=6000 && $price<=7999:
return 1688+$price;
break;
case $price>=8000 && $price<=9999:
return 2088+$price;
break;
case $price>=10000 && $price<=12999:
return 2588+$price;
break;
case $price>=13000 && $price<=15999:
return 3188+$price;
break;
case $price>=16000 && $price<=17999:
return 3588+$price;
break;
case $price>=18000 && $price<=19999:
return 3988+$price;
break;
case $price>=20000 && $price<=22999:
return 4488+$price;
break;
case $price>=23000 && $price<=29999:
return 5288+$price;
break;
case $price>=30000 && $price<=34999:
return 5788+$price;
break;
case $price>=35000 && $price<=39999:
return 6288+$price;
break;
case $price>=40000 && $price<=44999:
return 7588+$price;
break;
case $price>=45000 && $price<=59999:
return 8288+$price;
break;
case $price>=60000 && $price<=74999:
return 8888+$price;
break;
case $price>=75000 && $price<=160000:
return 10000+$price;
break;
default:
return 0;
break;
}
}


echo getrond(1,1);
?>