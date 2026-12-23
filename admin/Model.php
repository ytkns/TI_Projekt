<?php

namespace admin;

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
        return $this->db->query('SELECT id, title FROM movies ORDER BY title')->fetchAll();
    }

    public function listHalls()
    {
        return $this->db->query('SELECT id, name FROM halls ORDER BY name')->fetchAll();
    }

    public function movieExists($id)
    {
        $sth = $this->db->prepare('SELECT 1 FROM movies WHERE id = :id');
        $sth->execute([':id' => $id]);
        return (bool)$sth->fetchColumn();
    }

    public function hallExists($id)
    {
        $sth = $this->db->prepare('SELECT 1 FROM halls WHERE id = :id');
        $sth->execute([':id' => $id]);
        return (bool)$sth->fetchColumn();
    }

    public function listScreenings()
    {
        return $this->db->query(
            'SELECT s.id, s.start_time, s.price, m.title, h.name AS hall_name
             FROM screenings s
             JOIN movies m ON m.id = s.movie_id
             JOIN halls h ON h.id = s.hall_id
             ORDER BY s.start_time'
        )->fetchAll();
    }

    public function addScreening($movieId, $hallId, $startTime, $price)
    {
        $sth = $this->db->prepare(
            'INSERT INTO screenings (movie_id, hall_id, start_time, price)
             VALUES (:movie, :hall, :start, :price)'
        );

        $sth->execute([
            ':movie' => $movieId,
            ':hall' => $hallId,
            ':start' => $startTime,
            ':price' => $price,
        ]);
    }

    public function deleteScreening($id)
    {
        $sth = $this->db->prepare('DELETE FROM screenings WHERE id = :id');
        $sth->execute([':id' => $id]);
    }
}