<?php
/**
 * @property CI_Input $input
 * @property CI_Session $session
 * @property CI_Loader $load
 * @property User_model $User_model
 * @property Lowongan_model $Lowongan_model
 */
class Lowongan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Lowongan_model');
    }

    public function index()
    {
        $data['lowongan'] = $this->Lowongan_model->get_all();
        $this->load->view('templates/header');
        $this->load->view('templates/sidebar');
        $this->load->view('lowongan/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'tanggal_buka' => $this->input->post('tanggal_buka'),
                'tanggal_tutup' => $this->input->post('tanggal_tutup'),
                'status' => $this->input->post('status')
            ];
            $this->Lowongan_model->insert($data);
            redirect('Lowongan');
        } else {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('lowongan/tambah');
            $this->load->view('templates/footer');
        }
    }

    public function edit($id)
    {
        $data['lowongan'] = $this->Lowongan_model->get_by_id($id);
        if ($this->input->post()) {
            $data_update = [
                'judul' => $this->input->post('judul'),
                'deskripsi' => $this->input->post('deskripsi'),
                'tanggal_buka' => $this->input->post('tanggal_buka'),
                'tanggal_tutup' => $this->input->post('tanggal_tutup'),
                'status' => $this->input->post('status')
            ];
            $this->Lowongan_model->update($id, $data_update);
            redirect('Lowongan');
        } else {
            $this->load->view('templates/header');
            $this->load->view('templates/sidebar');
            $this->load->view('lowongan/edit', $data);
            $this->load->view('templates/footer');
        }
    }

    public function hapus($id)
    {
        $this->Lowongan_model->delete($id);
        redirect('Lowongan');
    }
}
