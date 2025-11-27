<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public  function __construct(){
        parent::__construct();
        $this->load->model('user_model');
    }

	public function index()
	{
		$this->load->view('register');
	}

    function insert(){
        // posting values from input
                $name=$this->input->post('name');
        $email=$this->input->post('email');

        // put on array ['tBL_COLUM'=>'$name]
        $fields=array(
            'name'=>$name,
            'email'=>$email
        );
        $insert_id= $this->user_model->insert_array('reg', $fields);
      
       if($insert_id){

        redirect('register/list');
        
       // $this->load->view("list");
       }
       else{
        //problem 
        $data['error']="problem to insert data";
        $this->load->view('register', $data);

         }

        

    }

     function list(){
       $d['table_array']=  $this->user_model->get_all();
    
        $this->load->view("list" , $d);
    }
}