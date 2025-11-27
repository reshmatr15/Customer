<h2>Arithmetic operation</h2>
<form method="post" action="">
Enter first number<input type="text" name="num1" value=""/><br><br>
Enter second number<input type="text" name="num2" value=""/><br><br>
<input type="submit" name="submit" value="submit"/><br>

</form>

<?php
if(isset($_POST['submit'])){
	$obj1=new arithmetic();
	
$obj1->num1=$_POST['num1'];
$obj1->num2=$_POST['num2'];
echo "The addition of both numbers are ".$obj1->addition()."<br>";
echo "The subtraction of both numbers are ".$obj1->subtraction()."<br>";
echo "The division of both numbers are ".$obj1->division()."<br>";



}

class arithmetic{
	
				public $num1,$num2; 
				public function addition()
				{
					return $this->num1+$this->num2;
				}
				
				public function subtraction(){
					
					return $this->num2-$this->num1;
				}
				public function division(){
					
					return $this->num2/$this->num1;
				}
}
$obj2=new arithmetic();
$obj2->num1=10;
$obj2->num2=20;
echo "The addition of both numbers are ".$obj2->addition()."<br>";
echo "The subtraction of both numbers are ".$obj2->subtraction()."<br>";
echo "The division of both numbers are ".$obj2->division()."<br>";



?>
