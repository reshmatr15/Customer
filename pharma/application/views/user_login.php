<html>
<head>
<style>
#h{
  float: right;
  border-right:1px solid #bbb;
}


</style>

<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/assets/css/header.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/assets/css/content.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/assets/css/footer.css"/>
<link rel="stylesheet" type="text/css" href="<?php echo base_url();?>/assets/css/login.css"/>
</head>
<div class="header">
<ul>
  <li><a href="">Home</a></li>
  <li><a href="">Medicine</a></li>
  <li><a href="contact.asp">Contact</a></li>
  <li><a href="about.asp">About</a></li>
  <li id="h"><a href="">logout</a></li>
</ul>
</div>
<div class="content">
<div class="formlogin" style="padding-top:200px;width:40%;height:40%;display:inline-block;text-align:center;margin-left:400px;">
<?php
echo form_open('');
echo form_fieldset('LOGIN FORUM');
echo form_label('Enter Usename');
$data1=array(

'name'=> 'username',
'value'=>'',
'placeholder'=>'Enter username',
'id'=>'uname',
'class'=>'log'
);
echo form_input($data1);
echo "<br>";

echo form_label('Enter password');

$data2=array(
'name'=>'password',
'value'=>'',
'placeholder'=>'Enter password',
'id'=>'upass',
'class'=>'log'
);
echo form_password($data2);

$data3=array(
'name'=>'submit',
'value'=>'LOGIN',
'class'=>'button'
);
echo "<br>";
echo form_submit($data3);
echo form_fieldset_close();
echo form_close();
?>
</div>
</div>
<div class="footer">
<span>An online pharmacy website</span>
</div>
</html>
