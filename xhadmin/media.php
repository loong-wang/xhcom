<?php

include dirname(__FILE__).'/../lanewechat/lanewechat.php';
use LaneWeChat\Core\Media;


$msgtype=$_GET['msgtype'];
$mediaId=$_GET['id'];


if($msgtype=='voice'){
header('Content-type: audio/amr');
$mediaId=$_GET['id'];
echo Media::download($mediaId);
exit();
}

if($msgtype=='video' or $msgtype=='shortvideo'){
header('Content-type: video/mpeg4');
echo Media::download($mediaId);
exit();
}



if($msgtype=='thumb'){
header('Content-type: image/jpeg');
echo Media::download($mediaId);
exit();
}

?>