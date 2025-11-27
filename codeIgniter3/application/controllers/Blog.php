<?php
class Blog extends CI_Controller {

        
		public function __construct(){
			parent::__construct();
		}
		public function index()
        {
                echo 'Hello World!';
        }
		public function greet($name)
		{
			echo "welcome".$name."greetings from our heart";
		}
}
