<?php
ob_start();
session_start();
date_default_timezone_set('Asia/Kolkata');
define('BASE_URL','https://ndua1994.github.io/hariom-holidays/');
define('BASE_URL_IMG','https://ndua1994.github.io/hariom-holidays/admin_vmib8h3snaksknod/assets/media/');
//$conn=mysqli_connect('localhost','drehomes_new_web','n5O,xbHnlQGt','drehomes_new_website');
// $conn=mysqli_connect('localhost','root','','db_hariom_holiday');
// if(!$conn)
// {
// 	die('Database Connection Failed'.mysqli_error());
// }


$date=date('Y-m-d').' '.date('h:m:s');
include('functions.php');