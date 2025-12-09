<?php
require_once('./MGQrCodeReader/MGQrCodeReader.php');
// test
$urls = [
    'http://ww4.sinaimg.cn/large/a13e4f59gw1fb5juam1duj20a00880to.jpg',
    'http://ww1.sinaimg.cn/large/a13e4f59gw1fb5julnh73j20jf0f00uu.jpg'
];
$MGQrCodeReader = new \MGQrCodeReader\MGQrCodeReader();
echo $MGQrCodeReader->read('./qr.jpg');
