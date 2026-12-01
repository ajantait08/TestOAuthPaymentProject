<?php

class HomeModel extends CI_Model {

    public function store_user_data($user_data){
        // echo "reached here";
        // print_r($user_data);
        // exit;
        $this->db->insert('user', $user_data);
        return $this->db->insert_id();
    }

    public function store_login_data($user_details){
        $this->db->insert('user_login_logout', $user_details);
        return $this->db->insert_id();
    }

    public function capture_payment($payment_data){
       $this->db->insert('user_payment_details', $payment_data);
       return $this->db->insert_id();
    }

    public function update_payment_status($payment_data, $order_id){
        $this->db->where('order_id', $order_id);
        $this->db->update('user_payment_details', $payment_data);
        return $this->db->affected_rows();
    }

}
?>