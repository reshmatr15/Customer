<?php
$id=$_GET['id'];
require "crud_connection.php";
$query=$conn->prepare("delete from reg where id=?");
$array=array($id);
$exe=$query->execute($array);
if($exe)
	echo " This record is permenently deleted";
?>