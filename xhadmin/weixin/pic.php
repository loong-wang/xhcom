<?php


header('Content-type: image/jpg');
$ticket = LaneWeChat\Core\Popularize::createTicket(1, 1800, 1);
$ticket = $ticket['ticket'];
$qrcode = LaneWeChat\Core\Popularize::getQrcode($ticket);
echo $qrcode;
exit();
?>