<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {


    function insert_array( $table, $fields){
      $this->db->insert('reg', $fields );
       $lastID = $this->db->insert_id();
       return $lastID;

    }

    function get_all( $condi=array()){
    

       $this->db->where($condi);
        $this->db->from('reg');
       
        $query = $this->db->get();
   
        return  $query->result();


    }

    function get_row(){
      $this->db->where($condi);
      $this->db->from($table);
      $query = $this->db->get();
      $row = $query->row(); 
      return $row;

    }

    function update($condi, $fields){
      $this->db->where($condi);
      $this->db->update('reg', $fields);

    }

   
}