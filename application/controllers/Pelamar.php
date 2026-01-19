<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property User_model $User_model
 * @property Pelamar_model $Pelamar_model
 */

class Pelamar extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
        $this->load->model('Pelamar_model');

        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }
    public function index()
    {
        $data['pelamar'] = $this->Pelamar_model->get_all();
        $this->load->view('pelamar/index', $data);
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'nama_depan' => $this->input->post('nama_depan'),
                'nama_belakang' => $this->input->post('nama_belakang'),
                'email' => $this->input->post('email'),
                'telepon' => $this->input->post('telepon'),
                'alamat' => $this->input->post('alamat'),
                'posisi' => $this->input->post('posisi'),
                'created_at' => date('Y-m-d H:i:s')
            ];
            $this->Pelamar_model->insert($data);
            $this->session->set_flashdata('success', 'Data pelamar berhasil disimpan.');
            redirect('dashboard');
        }

        $this->load->view('pelamar/tambah');
    }
}