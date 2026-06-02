<?php
namespace App\Models;

use CodeIgniter\Model;

class PenyewaanModel extends Model
{
    protected $table = 'penyewaan';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nama', 'no_telp', 'studio_id', 'tanggal', 'jam_mulai', 'jam_selesai', 'status'
    ];
}
