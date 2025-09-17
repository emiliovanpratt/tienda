<?php

namespace App\Models;

use Core\Model;

class Productos extends Model
{
    public function all()
    {
        return $this->query("SELECT * FROM productos")->all();
    }
}
