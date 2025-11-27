<?php
require "crud_connection.php";
$id=$_GET['id'];
$q=$conn->prepare("select * from reg where id=?");
$a=array($id);
$exe=$q->execute($a);
//$q->setFetchMode(PDO::FETCH_ASSOC);
$result=$q->fetch();
//echo $result['fs'];

?>
<html>
<body>
<form method="post" action="">
	<fieldset>
		<legend>STUDENT DETAILS</legend>
			<table height="600">
					<th>UPDATE YOUR DETAILS</th>
					<tr>
						<td>FIRSTNAME</td><td><input type="text" name="firstname" value="<?php echo $result['fs'];?>"/></td>
					</tr>
					<tr>
						<td>LASTNAME</td><td><input type="text" name="lastname" value="<?php echo $result['ls'];?>"/></td>
					</tr>
					<tr>
						<td>USERNAME</td><td><input type="text" name="username" value="<?php echo $result['us'];?>"/></td>
					</tr>
					
					<tr>
						<td>update qualification</td><td><select name="qual">
						
													<option value="<?php echo $result['qual'];?>">
													<?php echo $result['qual'];?>
													</option>
													<option value="diploma">
													DIPLOMA
													</option>
													<option value="bachelor">
													BACHELORS
													</option>
													<option value="master">
													MASTERS
													</option>
													</select></td>
					</tr>
					<tr>
						<td>EMAIL</td><td><input type="email" name="email" value="<?php echo $result['email'];?>"/></td>
					</tr>
					<tr>
						<td>PHONE NUMBER</td><td><input type="number" name="num" value="<?php echo $result['ph'];?>"/></td>
					</tr>
					<tr>
						<td>ADDRESS</td><td><textarea rows="5" cols="50" name="add"><?php echo $result['address'];?></textarea></td>
					</tr>
					
					<tr>
						<td></td><td><input type="submit" value="CHANGE" name="sub"/></td>
					</tr>
			</table>
			
			</fieldset>
</form>

<?php
if(isset($_POST['sub'])){
	$fs=$_POST['firstname'];
	$ls=$_POST['lastname'];
	$us=$_POST['username'];
	$qual=$_POST['qual'];
	$email=$_POST['email'];
	$ph=$_POST['num'];
	$address=$_POST['add'];
$query=$conn->prepare("update reg set fs=?,ls=?,us=?,qual=?,email=?,ph=?,address=? where id=?");
$arr=array($fs,$ls,$us,$qual,$email,$ph,$address,$id);
$exe=$query->execute($arr);
if($exe)
	echo "updated successfully";
}
?>
</body>
</html>