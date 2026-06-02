<?php
namespace App\Models;

use CodeIgniter\Model;

class StudioModel extends Model
{
    protected $table = 'studio';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama_studio', 'harga', 'spesifikasi', 'status', 'gambar1', 'gambar2', 'gambar3', 'status_terhapus'];

}
