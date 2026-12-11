<?php
session_start();

extract($_GET);
extract($_POST);
extract($_COOKIE);
extract($_SERVER);
extract($_ENV);

$command_user=$_SESSION["sangjun"];
$db_host="localhost";
$db_name="urecord";
$db_username="sangjun";
$db_passwd="";

$db_table_name="iu01wm";

mysql_connect($db_host, $db_username, $db_passwd);
mysql_select_db($db_name);