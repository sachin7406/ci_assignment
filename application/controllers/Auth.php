<?php
defined('BASEPATH') or die('An Error Was Encountered<br><br>The action you have requested is not allowed.');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library(['session', 'form_validation']);
        $this->load->helper(['url', 'form']);
    }
    public function login()
    {
        $data['content'] = $this->load->view('auth/login.html', [], TRUE);
        $this->load->view('templates/auth.html', $data);
    }

    public function login_check()
    {
        $email = $this->input->post('email');
        $pass  = $this->input->post('password');

        $user = $this->User_model->verify_login($email, $pass);

        if (!$user) {
            echo json_encode([
                "status" => "fail",
                // "token" => $this->security->get_csrf_hash() ?? ''
            ]);
            return;
        }

        $this->session->set_userdata($user);
        $status = "dealer";

        if ($user['user_type'] == "Employee") {
            $status = "employee";
        } else {
            if (!empty($user['first_login']) && $user['first_login'] == 1) {
                $status = "dealer_first";
            }
        }

        echo json_encode([
            "status" => $status
        ]);
        // "token" => $this->security->get_csrf_hash() ?? ''
    }

    public function register()
    {
        $data['content'] = $this->load->view('auth/register.html', [], TRUE);
        $this->load->view('templates/auth.html', $data);
    }

    public function check_email()
    {
        $email = $this->input->post('email');
        echo ($this->User_model->email_exists($email)) ? "exists" : "ok";
    }

    public function save_register()
    {

        // print_r($this->input->post());
        // exit;
        $this->load->library('form_validation');

        $this->form_validation->set_rules('first_name', 'First Name', 'required');
        $this->form_validation->set_rules('last_name', 'Last Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[4]');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode([
                "status" => "invalid",
                // "token" => $this->security->get_csrf_hash() ?? ''
            ]);
            return;
        }

        $data = $this->input->post();
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['first_login'] = 1;

        $ok = $this->User_model->register_user($data);

        echo json_encode([
            "status" => ($ok ? "success" : "fail"),
            // "token" => $this->security->get_csrf_hash() ?? ''
        ]);
    }


    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
