<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'nrp', 'email', 'jurusan'];
    protected $useTimestamps = true;

    protected $validationRules = [
    'nama'    => 'required|min_length[3]',
    'nrp'     => 'required',
    'email'   => 'required|valid_email',
    'jurusan' => 'required'
    ];
}