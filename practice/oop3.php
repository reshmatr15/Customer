<?php
class bankAccount{
	private $balance;
	public function deposit($amount){
		$this->balance+=$amount;
	}
	public function getBal(){
		return $this->balance;
	}
}
$Acc1=new bankAccount;
$Acc1->deposit(100);
echo "Cash deposited succesfully<br>";
echo "your current balance is". $Acc1->getBal();
$Acc2=new bankAccount;
$Acc2->deposit(50);
echo "Cash deposited succesfully<br>";
echo "your current balance is". $Acc2->getBal();
?>