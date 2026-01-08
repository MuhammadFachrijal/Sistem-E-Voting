<?php

namespace App\Models;

use CodeIgniter\Model;

class VoteModel extends Model
{
    protected $table            = 'votes';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['ciphertext']; // Kolom yang boleh diisi
    protected $useTimestamps    = false; // Kita pakai timestamp bawaan MySQL saja
}