<?php
class pharma extends CI_Controller{

public function __construct(){
parent::__construct();
$this->load->helper('url');
$this->load->helper('form');
}

public function index(){
$this->load->view('welcome.php');
}

public function login(){
	$this->load->view('user_login.php');
}
}
?>