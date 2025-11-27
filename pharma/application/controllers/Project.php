<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Project extends CI_Controller{
	
	public function __construct(){
		parent::construct();
		
	}
	public function index()
	{
		$this->load->view('Project_view1');
	}
}
	