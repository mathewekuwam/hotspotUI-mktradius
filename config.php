<?php

$host_ip = $_SERVER['HOST_IP'];
$db_user = $_SERVER['DB_USER'];
$db_pass = $_SERVER['DB_PASS'];
$db_name = $_SERVER['DB_NAME'];




$table_name_data_plans = $_SERVER['TABLE_NAME_DATA_PLANS'];
$table_name_users = $_SERVER['TABLE_NAME_USERS'];
$table_name_purchases = $_SERVER['TABLE_NAME_PURCHASES'];



$con = mysqli_connect($host_ip, $db_user, $db_pass, $db_name);

if (mysqli_connect_errno()) {
  echo "Failed to connect to SQL: " . mysqli_connect_error();
}



