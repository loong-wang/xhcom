<?php
function getrond($price,$isopen){
if(empty($isopen)) return 0;
$price=round($price);
switch($price) {
case $price>=-160 && $price<=-1:
return 158+$price;
break;
case 0:
return 160;
break;
case $price>=0 && $price<=170:
return 160+$price;
break;
case $price>=171 && $price<=290:
return 180+$price;
break;
case $price>=291 && $price<=599:
return 200+$price;
break;
case $price>=600 && $price<=699:
return 240+$price;
break;
case $price>=700 && $price<=799:
return 266+$price;
break;
case $price>=800 && $price<=899:
return 288+$price;
break;
case $price>=900 && $price<=999:
return 306+$price;
break;
case $price>=1000 && $price<=1099:
return 300+$price;
break;
case $price>=1100 && $price<=1199:
return 330+$price;
break;
case $price>=1200 && $price<=1299:
return 360+$price;
break;
case $price>=1300 && $price<=1399:
return 390+$price;
break;
case $price>=1400 && $price<=1499:
return 420+$price;
break;
case $price>=1500 && $price<=1599:
return 420+$price;
break;
case $price>=1600 && $price<=1699:
return 448+$price;
break;
case $price>=1700 && $price<=1799:
return 476+$price;
break;
case $price>=1800 && $price<=1899:
return 504+$price;
break;
case $price>=1900 && $price<=1999:
return 532+$price;
break;
case $price>=2000 && $price<=2099:
return 560+$price;
break;
case $price>=2100 && $price<=2199:
return 588+$price;
break;
case $price>=2200 && $price<=2299:
return 616+$price;
break;
case $price>=2300 && $price<=2399:
return 644+$price;
break;
case $price>=2400 && $price<=2499:
return 672+$price;
break;
case $price>=2500 && $price<=2599:
return 700+$price;
break;
case $price>=2600 && $price<=2699:
return 728+$price;
break;
case $price>=2700 && $price<=2799:
return 756+$price;
break;
case $price>=2800 && $price<=2899:
return 784+$price;
break;
case $price>=2900 && $price<=2999:
return 812+$price;
break;
case $price>=3000 && $price<=3099:
return 780+$price;
break;
case $price>=3100 && $price<=3199:
return 806+$price;
break;
case $price>=3200 && $price<=3299:
return 832+$price;
break;
case $price>=3300 && $price<=3399:
return 858+$price;
break;
case $price>=3400 && $price<=3499:
return 884+$price;
break;
case $price>=3500 && $price<=3599:
return 910+$price;
break;
case $price>=3600 && $price<=3699:
return 936+$price;
break;
case $price>=3700 && $price<=3799:
return 962+$price;
break;
case $price>=3800 && $price<=3899:
return 988+$price;
break;
case $price>=3900 && $price<=3999:
return 1014+$price;
break;
case $price>=4000 && $price<=4199:
return 1040+$price;
break;
case $price>=4200 && $price<=4399:
return 1092+$price;
break;
case $price>=4400 && $price<=4599:
return 1144+$price;
break;
case $price>=4600 && $price<=4799:
return 1196+$price;
break;
case $price>=4800 && $price<=4999:
return 1248+$price;
break;
case $price>=5000 && $price<=5199:
return 1000+$price;
break;
case $price>=5200 && $price<=5399:
return 1040+$price;
break;
case $price>=5400 && $price<=5599:
return 1080+$price;
break;
case $price>=5600 && $price<=5799:
return 1120+$price;
break;
case $price>=5800 && $price<=5999:
return 1160+$price;
break;
case $price>=6000 && $price<=6199:
return 1200+$price;
break;
case $price>=6200 && $price<=6399:
return 1240+$price;
break;
case $price>=6400 && $price<=6599:
return 1280+$price;
break;
case $price>=6600 && $price<=6799:
return 1320+$price;
break;
case $price>=6800 && $price<=6999:
return 1360+$price;
break;
case $price>=7000 && $price<=7199:
return 1330+$price;
break;
case $price>=7200 && $price<=7399:
return 1296+$price;
break;
case $price>=7400 && $price<=7599:
return 1332+$price;
break;
case $price>=7600 && $price<=7799:
return 1368+$price;
break;
case $price>=7800 && $price<=7999:
return 1404+$price;
break;
case $price>=8000 && $price<=8299:
return 1440+$price;
break;
case $price>=8300 && $price<=8599:
return 1494+$price;
break;
case $price>=8600 && $price<=8899:
return 1548+$price;
break;
case $price>=8900 && $price<=9199:
return 1602+$price;
break;
case $price>=9200 && $price<=9499:
return 1656+$price;
break;
case $price>=9500 && $price<=9799:
return 1710+$price;
break;
case $price>=9800 && $price<=9999:
return 1764+$price;
break;
case $price>=10000 && $price<=10499:
return 1800+$price;
break;
case $price>=10500 && $price<=10999:
return 1890+$price;
break;
case $price>=11000 && $price<=11499:
return 1980+$price;
break;
case $price>=11500 && $price<=11999:
return 2070+$price;
break;
case $price>=12000 && $price<=12499:
return 2160+$price;
break;
case $price>=12500 && $price<=12999:
return 2250+$price;
break;
case $price>=13000 && $price<=13499:
return 2340+$price;
break;
case $price>=13500 && $price<=13999:
return 2430+$price;
break;
case $price>=14000 && $price<=14499:
return 2520+$price;
break;
case $price>=14500 && $price<=14999:
return 2610+$price;
break;
case $price>=15000 && $price<=15499:
return 2550+$price;
break;
case $price>=15500 && $price<=15999:
return 2480+$price;
break;
case $price>=16000 && $price<=16499:
return 2560+$price;
break;
case $price>=16500 && $price<=16999:
return 2640+$price;
break;
case $price>=17000 && $price<=17499:
return 2720+$price;
break;
case $price>=17500 && $price<=17999:
return 2800+$price;
break;
case $price>=18000 && $price<=18499:
return 2880+$price;
break;
case $price>=18500 && $price<=18999:
return 2960+$price;
break;
case $price>=19000 && $price<=19499:
return 3040+$price;
break;
case $price>=19500 && $price<=19999:
return 3120+$price;
break;
case $price>=20000 && $price<=20999:
return 3200+$price;
break;
case $price>=21000 && $price<=21999:
return 3360+$price;
break;
case $price>=22000 && $price<=22999:
return 3520+$price;
break;
case $price>=23000 && $price<=23999:
return 3680+$price;
break;
case $price>=24000 && $price<=24999:
return 3840+$price;
break;
case $price>=25000 && $price<=25999:
return 4000+$price;
break;
case $price>=26000 && $price<=26999:
return 3640+$price;
break;
case $price>=27000 && $price<=27999:
return 3780+$price;
break;
case $price>=28000 && $price<=28999:
return 3920+$price;
break;
case $price>=29000 && $price<=29999:
return 4060+$price;
break;
case $price>=30000 && $price<=30999:
return 3900+$price;
break;
case $price>=31000 && $price<=31999:
return 3720+$price;
break;
case $price>=32000 && $price<=32999:
return 3840+$price;
break;
case $price>=33000 && $price<=33999:
return 3960+$price;
break;
case $price>=34000 && $price<=34999:
return 4080+$price;
break;
case $price>=35000 && $price<=35999:
return 4200+$price;
break;
case $price>=36000 && $price<=36999:
return 4320+$price;
break;
case $price>=37000 && $price<=37999:
return 4440+$price;
break;
case $price>=38000 && $price<=38999:
return 4560+$price;
break;
case $price>=39000 && $price<=39999:
return 4680+$price;
break;
case $price>=40000 && $price<=40999:
return 4800+$price;
break;
case $price>=41000 && $price<=41999:
return 4510+$price;
break;
case $price>=42000 && $price<=42999:
return 4200+$price;
break;
case $price>=43000 && $price<=43999:
return 4300+$price;
break;
case $price>=44000 && $price<=44999:
return 4400+$price;
break;
case $price>=45000 && $price<=45999:
return 4500+$price;
break;
case $price>=46000 && $price<=46999:
return 4600+$price;
break;
case $price>=47000 && $price<=47999:
return 4700+$price;
break;
case $price>=48000 && $price<=48999:
return 4800+$price;
break;
case $price>=49000 && $price<=49999:
return 4900+$price;
break;
case $price>=50000 && $price<=55001:
return 4500+$price;
break;
case $price>=55002 && $price<=8888888:
return 888888+$price;
break;
default:
return 0;
break;
}
}
?>