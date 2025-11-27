<?php
class test extends CI_Controller{
	public function __construct()
	{
		parent::__construct();
	}		
	public function test2(){
		//$data['menu']="home";
		$data=array('menu2'=>'careers','menu3'=>'portfolio');
		$this->load->view("testview.php",$data);
	}
}
?>