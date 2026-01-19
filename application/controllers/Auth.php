<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property CI_upload $upload
 * @property User_model $User_model
 */

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
    }

    public function login()
    {
        if ($this->input->post()) {
            $username = $this->input->post('username');
            $password = $this->input->post('password');
            $user = $this->User_model->get_by_username($username);

            if ($user && password_verify($password, $user->password)) {
                $this->session->set_userdata([
                    'id' => $user->id,
                    'nama' => $user->nama,
                    'username' => $user->username,
                    'foto' => $user->foto,
                    'logged_in' => true
                ]);
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('error', 'Username atau Password salah');
            }
        }
        $this->load->view('auth/login');
    }

    public function register()
    {
        if ($this->input->post()) {
            $nama = $this->input->post('nama');
            $username = $this->input->post('username');
            $password = password_hash($this->input->post('password'), PASSWORD_DEFAULT);

            // Upload Foto
            $foto = null;
            $config['upload_path'] = './uploads/foto/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['file_name'] = uniqid();
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto')) {
                $foto = $this->upload->data('file_name');
            }

            $this->User_model->insert([
                'nama' => $nama,
                'username' => $username,
                'password' => $password,
                'foto' => $foto
            ]);

            $this->session->set_flashdata('success', 'Registrasi berhasil, silakan login.');
            redirect('auth/login');
        }

        $this->load->view('auth/register');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth/login');
    }
}
