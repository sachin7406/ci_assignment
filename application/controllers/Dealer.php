<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dealer extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');

        if (!$this->session->userdata('id')) {
            redirect('auth/login');
        }
    }

    public function first_login()
    {
        $data['content'] = $this->load->view('dealer/first_login.html', [], TRUE);
        $this->load->view('templates/main.html', $data);
    }

    public function save_location()
    {
        $data = $this->input->post();
        $id = $this->session->userdata('id');

        $update = $this->User_model->update_location($id, $data);

        echo json_encode([
            "status" => ($update ? "success" : "fail"),
            "token"  => $this->security->get_csrf_hash()
        ]);
    }


    public function dashboard()
    {
        $data['content'] = $this->load->view('dealer/dashboard.html', [], TRUE);
        $this->load->view('templates/main.html', $data);
    }


    public function edit_location()
    {
        $id = $this->session->userdata('id');

        $dealer = $this->User_model->get_dealer_location($id);

        // 🔥 DEBUG HERE
        // print_r($dealer);
        // exit;

        $data['dealer'] = $dealer;

        $data['content'] = $this->load->view('dealer/edit_location.html', $data, TRUE);
        $this->load->view('templates/main.html', $data);
    }

    public function get_location()
    {
        $id = $this->session->userdata('id');

        $dealer = $this->User_model->get_dealer_location($id);

        echo json_encode($dealer);
    }

    public function update_location_final()
    {
        $id = $this->session->userdata('id');
        $data = $this->input->post();

        $ok = $this->User_model->update_location($id, $data);

        echo json_encode([
            "status" => ($ok ? "success" : "fail"),
            "token"  => $this->security->get_csrf_hash()
        ]);
    }
}
