<?php

namespace App\Controllers;

use CodeIgniter\RESTful\ResourceController;
use App\Models\MahasiswaModel;

class Mahasiswa extends ResourceController
{
    protected $modelName = 'App\Models\MahasiswaModel';
    protected $format    = 'json';

    public function index()
    {
        $data = $this->model->findAll();

        return $this->respond([
            'status' => 200,
            'error'  => false,
            'data'   => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data mahasiswa tidak ditemukan');
        }

        return $this->respond([
            'status' => 200,
            'error'  => false,
            'data'   => $data
        ]);
    }

    public function create()
    {
        $input = $this->request->getJSON(true);

        if (!$this->model->insert($input)) {
            return $this->fail($this->model->errors());
        }

        return $this->respondCreated([
            'status'  => 201,
            'error'   => false,
            'message' => 'Data mahasiswa berhasil ditambahkan'
        ]);
    }

    public function update($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data mahasiswa tidak ditemukan');
        }

        $input = $this->request->getJSON(true);

        $this->model->update($id, $input);

        return $this->respond([
            'status'  => 200,
            'error'   => false,
            'message' => 'Data mahasiswa berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->failNotFound('Data mahasiswa tidak ditemukan');
        }

        $this->model->delete($id);

        return $this->respondDeleted([
            'status'  => 200,
            'error'   => false,
            'message' => 'Data mahasiswa berhasil dihapus'
        ]);
    }
}