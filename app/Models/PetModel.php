<?php

namespace App\Models;

use CodeIgniter\Model;

class PetModel extends Model
{
    protected $table = 'pets';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'name',
        'breed',
        'weight',
        'image'
    ];
}