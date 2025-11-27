<html>
<head>
<style>
#h{
  float: right;
  border-right:1px solid #bbb;
}
.searchform{
	margin-top:300px;
	margin-left:200px;
  width: 60%;
  box-sizing: border-box;
  border: 2px solid #ccc;
  border-radius: 4px;
  font-size: 16px;
  background-color: white;
  background-image: url('search.jpg');
  background-position: 10px 10px; 
  background-repeat: no-repeat;
  padding: 12px 20px 12px 40px;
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
 <li id="h"><a href="<?php echo base_url();?>index.php/pharma/login">Login</a></li>
</ul>
</div>
<div class="content">

<?php
echo form_open('');
$arr=array(
'name'=>'search',
'placeholder'=>'Search medicine here...',
'class'=>'searchform'
);
echo form_input($arr);

$data3=array(
'name'=>'submit',
'value'=>'SEARCH',
'class'=>'button',
'style'=>'margin-left:400px;width:100px;'
);
echo form_submit($data3);
echo form_close();
?>

</div>
<div class="footer">
<span>An online pharmacy website</span>
</div>
</html>
