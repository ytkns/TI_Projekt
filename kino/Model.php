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

    public function createReservation($userId, $screeningId, array $seats)
    {
        $this->db->beginTransaction();
        try {
            $sth = $this->db->prepare(
                'INSERT INTO reservations (user_id, screening_id) VALUES (:user, :screening) RETURNING id'
            );
            $sth->execute([':user' => $userId, ':screening' => $screeningId]);
            $reservationId = $sth->fetchColumn();

            $ins = $this->db->prepare(
                'INSERT INTO reservation_seats (reservation_id, screening_id, seat_row, seat_number)
                 VALUES (:res, :screening, :row, :num)'
            );

            foreach ($seats as $seat) {
                $ins->execute([
                    ':res'       => $reservationId,
                    ':screening' => $screeningId,
                    ':row'       => $seat[0],
                    ':num'       => $seat[1],
                ]);
            }

            $this->db->commit();
            return $reservationId;
            
        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function listMovies()
    {
        $sth = $this->db->prepare(
            'SELECT id, title, description, duration_min FROM movies ORDER BY title'
        );
        $sth->execute();
        return $sth->fetchAll();
    }

    public function listScreenings()
    {
        $sth = $this->db->prepare(
            'SELECT s.id, s.start_time, s.price, m.title, h.name AS hall_name
            FROM screenings s
            JOIN movies m ON m.id = s.movie_id
            JOIN halls  h ON h.id = s.hall_id
            WHERE s.start_time > NOW()
            ORDER BY s.start_time'
        );
        $sth->execute();
        return $sth->fetchAll();
    }

    public function listScreeningsByMovie($movieId)
    {
        $sth = $this->db->prepare(
            'SELECT s.id, s.start_time, s.price, h.name AS hall_name
            FROM screenings s
            JOIN halls h ON h.id = s.hall_id
            WHERE s.movie_id = :id AND s.start_time > NOW()
            ORDER BY s.start_time'
        );
        $sth->execute([':id' => $movieId]);
        return $sth->fetchAll();
    }

    public function getMovie($id)
    {
        $sth = $this->db->prepare(
            'SELECT id, title, description, duration_min FROM movies WHERE id = :id'
        );
        $sth->execute([':id' => $id]);
        return $sth->fetch();
    }

    public function getScreenings($id)
    {
        $sth = $this->db->prepare(
            'SELECT s.id, s.start_time, s.price, m.title, h.name AS hall_name,
                    h.num_rows, h.seats_per_row
             FROM screenings s 
             JOIN movies m ON m.id = s.movie_id
             JOIN halls h ON h.id = s.hall_id
             WHERE s.id = :id' 
        );

        $sth->execute([':id' => $id]);
        return $sth->fetch();
    }

    public function getTakenSeats($screeningId) 
    {
        $sth = $this->db->prepare(
            'SELECT seat_row, seat_number FROM reservation_seats 
             WHERE screening_id = :id'
        );
        $sth->execute([':id' => $screeningId]);
        return $sth->fetchAll();
    }
}