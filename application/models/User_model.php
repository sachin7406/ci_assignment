<?php
class User_model extends CI_Model
{

    public function email_exists($email)
    {
        return $this->db->where('email', $email)->count_all_results('users') > 0;
    }

    public function register_user($data)
    {
        // echo $this->db->last_query();
        return $this->db->insert('users', $data);
    }

    public function verify_login($email, $password)
    {
        $user = $this->db->where('email', $email)->get('users')->row_array();

        if (!$user) return false;
        if (!password_verify($password, $user['password'])) return false;

        return $user;
    }

    public function update_location($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('users', $data);
        $this->db->where('id', $id);
        return $this->db->update('users', ['first_login' => 0]);
    }


    public function get_dealers($zip = null, $limit = 10, $page = 1)
    {
        if ($zip) {
            $this->db->where('zip', $zip);
        }

        $offset = ($page - 1) * $limit;

        return $this->db
            ->where('user_type', 'Dealer')
            ->limit($limit, $offset)
            ->get('users')
            ->result_array();
    }

    public function get_dealer_location($id)
    {
        return $this->db
            ->get_where('dealer_details', ['user_id' => $id])
            ->row_array();
    }

    public function get_user($id)
    {
        return $this->db->where('id', $id)->get('users')->row_array();
    }

    public function count_dealers($zip = null)
    {
        if ($zip) $this->db->where('zip', $zip);
        return $this->db->where('user_type', 'Dealer')->count_all_results('users');
    }
}
