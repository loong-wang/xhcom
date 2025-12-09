<?php
if(empty($GLOBALS['db_hostname'])){
	 require_once dirname(__FILE__).'/../../../include/config.php';
}


return array (
  'dbHost' => $GLOBALS['db_hostname'],
  'dbPort' => '3306',
  'dbUser' => $GLOBALS['db_username'],
  'dbPassword' => $GLOBALS['db_password'],
  'dbName' => $GLOBALS['db_database'],
  'superUser' => 'gzjt2013',
  'superPass' => 'gzjt2013',
  'services' => 
  array (
    'mailer' => 
    array (
      'smtp' => '',
      'smtpSecure' => 'ssl',
      'smtpHost' => '',
      'smtpPort' => '465',
      'smtpUser' => '',
      'smtpPass' => '',
    ),
  ),
  'appSettings' => 
  array (
    'contactMail' => 'hkuangqi0527@163.com',
  ),
);

?>