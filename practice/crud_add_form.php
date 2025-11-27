<!DOCTYPE html>
<html>
	<head>
		<title>REGISTRATION</title>
	</head>
	<body>
		<form method='post' action="">
		<fieldset>
		<legend>REGISTRATION</legend>
			<table height="600">
					<th>REGISTRATION</th>
					<tr>
						<td>FIRSTNAME</td><td><input type="text" name="firstname" value=""/></td>
					</tr>
					<tr>
						<td>LASTNAME</td><td><input type="text" name="lastname" value=""/></td>
					</tr>
					<tr>
						<td>USERNAME</td><td><input type="text" name="username" value=""/></td>
					</tr>
					<tr>
						<td>PASSWORD</td><td><input type="password" name="pass" value=""/></td>
					</tr>
					<tr>
						<td>CONFIRM PASSWORD</td><td><input type="password" name="cpass" value=""/></td>
					</tr>
					<tr>
						<td>GENDER</td><td>MALE<input type="radio" value="male" name="gender"/>FEMALE<input type="radio" value="male" name="gender"/></td>
					</tr>
					<tr>
						<td>QUALIFICATION</td><td><select name="qual">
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
						<td>EMAIL</td><td><input type="email" name="email" value=""/></td>
					</tr>
					<tr>
						<td>PHONE NUMBER</td><td><input type="number" name="num" value=""/></td>
					</tr>
					<tr>
						<td>ADDRESS</td><td><textarea rows="5" cols="50" name="add"></textarea></td>
					</tr>
					
					<tr>
						<td></td><td><input type="submit" value="REGISTER NOW!" name="sub"/></td>
					</tr>
			</table>
			<input type="checkbox" value="yes" name="agreed"/>Agreed to terms and conditions
			</fieldset>
		</form>
	</body>
</html>

<?php

if(isset($_POST['sub'])){
	$fs=$_POST['firstname'];
	$ls=$_POST['lastname'];
	$us=$_POST['username'];
	$ps=$_POST['pass'];
	$gen=$_POST['gender'];
	$qual=$_POST['qual'];
	$email=$_POST['email'];
	$ph=$_POST['num'];
	$address=$_POST['add'];
	$agree=0;
	$agree=$_POST['agreed'];
	if($_POST['agreed'])
	{
		require "crud_connection.php";
		/*$sql = "INSERT INTO reg (id,fs,ls,us,ps,gen,qual,email,ph,address)
  VALUES ('',$fs,$ls,$us,$ps,$gen,$qual,$email,$ph,$address)";
  // use exec() because no results are returned
 // $s=$conn->prepare($sql);
 $exe= $conn->execute($sql);*/
 
 $query=$conn->prepare("INSERT INTO reg (id,fs,ls,us,ps,gen,qual,email,ph,address)
  VALUES (?,?,?,?,?,?,?,?,?,?)");
  
  $array=array('',$fs,$ls,$us,$ps,$gen,$qual,$email,$ph,$address);
  $exe=$query->execute($array);
 if($exe)
	 echo "you are registered successfully";
		
	}
}
else if($agree==0)

	?>
	<script>alert("please agree terms");</script>
	<?

?>