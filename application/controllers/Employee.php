<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Employee extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');

        if (!$this->session->userdata('id')) {
            redirect('auth/login');
        }
    }

    public function dealer_list() {

        $zip = $this->input->get('zip');
        $page = $this->input->get('page') ?? 1;
    
        $data['dealers'] = $this->User_model->get_dealers($zip, 10, $page);
        $data['total']   = $this->User_model->count_dealers($zip);
        $data['page']    = $page;
        $data['limit']   = 10;
    
        $data['content'] = $this->load->view('employee/dealer_list.html', $data, TRUE);
        $this->load->view('templates/main.html', $data);
    }
    
    

    public function edit_dealer($id) {
        $data['dealer'] = $this->User_model->get_user($id);
        $data['content'] = $this->load->view('employee/edit_dealer.html', $data, TRUE);
        $this->load->view('templates/main.html', $data);
    }

    public function update_dealer()
    {
        $id = $this->input->post('id');
        $data = $this->input->post();

        $ok = $this->User_model->update_location($id, $data);

        echo json_encode([
            "status" => ($ok ? "success" : "fail"),
            "token"  => $this->security->get_csrf_hash()
        ]);
    }

}
