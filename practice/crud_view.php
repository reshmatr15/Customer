<html>
<head>
<style>
table{
	border-collapse:collapse;
	
}
td{
	1px solid black;
	padding:8px;
	color:tomato;
}
tr:nth-child(odd) {
  background-color: #fff;
}

 tr:nth-child(even) {
  background-color: #eee;
}
th {
	padding:10px;
  background-color: #333;
  color: white;
}
</style>
</head>
<body><?php
require "crud_connection.php";
/*$sql="select * from reg";
$statement=$conn->query($sql);
$array=$statement->fetchAll(PDO::FETCH_ASSOC);
if($statement)
{
	foreach($array as $val)
	{
		echo $val['fs'];
		echo $val['ls'];
		echo $val['us'];
		echo $val['gen'];
		echo $val['qual'];
		echo $val['email'];
		echo $val['ph'];
		echo $val['address'];
	}
	
}*/

/*$result=$conn->prepare("select fs,ls,us,gen,qual,email,ph,address from reg"); 
$exe=$result->execute();*/
$sql="select id,fs,ls,us,gen,qual,email,ph,address from reg";
$a=$conn->query($sql);
$a->setFetchMode(PDO::FETCH_ASSOC);?>
<table border="4" >
<tr><tH>FIRSTNAME</th>
		<th>LASTNAME</th>
		<th>USERNAME</th>
		<th>GENDER</th>
		<th>QUALIFICATION</th>
		<th>EMAIL</th>
		<th>PHONE</th>
		<th>ADDRESS</th>
		<th>CHANGE</th>
		<th>REMOVE</th>
		</tr>
<?php while($val=$a->fetch())
	
{
	$id=$val['id'];?>

<tr><td><?php
echo $val['fs'];?></td>
		<td><?php echo $val['ls']; ?></td>
		<td><?php echo $val['us'];?></td>
		<td><?php echo $val['gen'];?></td>
		<td><?php echo $val['qual'];?></td>
		<td><?php echo $val['email'];?></td>
		<td><?php echo $val['ph'];?></td>
		<td><?php echo $val['address'];?></td>
		<td><a href="crud_update.php?id=<?php echo $id;?>">EDIT INFO</a></td>
		<td><a href="crud_delete.php?id=<?php echo $id;?>">DELETE INFO</a></td></tr>
<?php } ?>
</table>