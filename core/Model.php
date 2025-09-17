<?php
namespace Core;

use Lib\Query;

abstract class Model
{
    protected Query $query;

    public function __construct()
    {
        $this->query = new Query();
    }

    // Método helper para hacer queries rápidas
    protected function query(string $sql): Query
    {
        return $this->query->query($sql);
    }
}
