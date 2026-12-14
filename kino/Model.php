<?php

namespace kino;

use appl\Db;

class Model
{
    protected $db;

    function __construct()
    {
        $this->db = Db::get();
    }

    public function listMovies()
    {
        $sth = $this->db->prepare(
            'SELECT id, title, description, duration_min FROM movies ORDER BY title'
        );
        $sth->execute();
        return $sth->fetchAll();
    }
}