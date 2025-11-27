<h2>UNDERSTANDING PRIVATE ACCESS SPECIFIER</h2>
<?php
class evenNum{
	private $num;
	public function  __construct(){
		echo "hello user";
	}
					public function setNum($n){
						$this->num=$n;
						
					}
					public function getNum(){
						if($this->num%2==0)
						{
							
							return $this->num." is an even number";
						}
						else
							return $this->num." is not an even number";
					}
}
$obj=new evenNum;
$obj->setNum(4);
//echo $obj->getNum();

?>
