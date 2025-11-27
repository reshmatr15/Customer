<?php
class Animal{
	
	protected $type;
	public function set($type){
		$this->type=$type;
	}
	
}
class Dog extends Animal{
	public function get(){
		return $this->type;
	}
}
$animal=new Dog;
$animal->set("dog");
echo "This is a ".$animal->get();
?>