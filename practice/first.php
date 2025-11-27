
<?php
//echo "hello Reshma";
//NAME PASSWORD CONFIRM PASSWORD GENDER QUALIFICATION 

?>
<html>
<form method="POST" action="">
<fieldset>
<legend>REGISTRATION FORM</legend>
<table><tr><td>
<label>Enter your name</label></td>
<td><input type="text" name="name"/></td></tr>
<tr><td><label>Enter password</label></td>
<td><input type="password" name="pass"/></td></tr>
<tr><td><label>Confirm password</label></td>
<td><input type="password" name="cpass"/></td></tr>
<tr><td><label>Gender</label></td>
<td><input type="radio" name="gender" value="g2"/>Male<input type="radio" name="gender" value="g1"/>Female</td></tr>
<tr><td><label>Qualification</label></td>
<td><select name="quali">
<option value="S">SELECT</option>
<option value="PG">POST GRADUATE</option>
<option value="UG">UNDER GRADUATE</option>
<option value="PD">PRE DEGREE</option>
<option value="HS">HIGH SCHOOL</option>
</select></td></tr>
<tr><td></td><td><input type="submit" value="submit" name="submit"/></td></tr>
</table>
</fieldset>
</form>

</html>

<?php

if(isset($_POST['submit']))
{
	$name=$_POST['name'];
	$password=$_POST['pass'];
	$cpassword=$_POST['cpass'];
	$gender=$_POST['gender'];
	$qual=$_POST['quali'];
echo "NAME IS ".$name."<br/>";
echo "password IS ".$password;
echo "cpassword IS ".$cpassword;
echo "gender IS ".$gender;
echo "qualification IS ".$qual;

}
?>