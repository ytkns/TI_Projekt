<?php

namespace kino;

use appl\{View, Controller};

class Kino extends Controller
{
    protected $model;

    function __construct()
    {
        parent::__construct();
        $this->model = new Model();
    }

    function index()
    {
        $view = new View('movies');
        $view->data = $this->model->listMovies();
        return $this->page('Repertuar', $view);
    }

    function movie()
    {
        $id = (int)($_GET['id'] ?? 0);
        $movie = $this->model->getMovie($id);
        if (!$movie)
            Controller::http404();

        $view = new View('movie');
        $view->movie = $movie;
        $view->data = $this->model->listScreeningsByMovie($id);
        return $this->page($movie['title'], $view);
    }
    

    function screenings() 
    {
        $view = new View('screenings');
        $view->data = $this->model->listScreenings();
        return $this->page('Seanse', $view);
    }

    function seats()
    {
        $id = (int)($_GET['id'] ?? 0);
        $screening = $this->model->getScreenings($id);
        if (!$screening) {
            Controller::http404();
        }

        $taken = [];
        foreach ($this->model->getTakenSeats($id) as $t) {
            $taken[$t['seat_row'] . '-' . $t['seat_number']] = true;
        }

        $view = new View('seats');
        $view->user = $_SESSION['user'] ?? null;
        $view->screening = $screening;
        $view->taken = $taken;
        return $this->page('Wybor miejsc', $view);
    }

    function reserve()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->json(405, ['error' => 'Niedozwolona metoda.']);
        }

        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            return $this->json(401, ['error' => 'Zaloguj się, aby zarezerwować miejsca.']);
        }

        $input       = json_decode(file_get_contents('php://input'), true);
        $screeningId = (int)($input['screening_id'] ?? 0);
        $seatsIn     = $input['seats'] ?? [];

        $screening = $this->model->getScreenings($screeningId);
        if (!$screening || strtotime($screening['start_time']) <= time()) {
            return $this->json(400, ['error' => 'Seans nie istnieje albo już się odbył.']);
        }

        if (!is_array($seatsIn) || count($seatsIn) < 1 || count($seatsIn) > 10) {
            return $this->json(400, ['error' => 'Wybierz od 1 do 10 miejsc.']);
        }

        $seats = [];
        foreach ($seatsIn as $s) {
            $row = is_array($s) ? filter_var($s['row'] ?? null, FILTER_VALIDATE_INT) : false;
            $num = is_array($s) ? filter_var($s['number'] ?? null, FILTER_VALIDATE_INT) : false;

            if ($row === false || $num === false
                || $row < 1 || $row > $screening['num_rows']
                || $num < 1 || $num > $screening['seats_per_row']) {
                return $this->json(400, ['error' => 'Wybrano nieprawidłowe miejsce.']);
            }
            $seats[$row . '-' . $num] = [$row, $num];
        }

        try {
            $id = $this->model->createReservation($user['id'], $screeningId, array_values($seats));
        } catch (\PDOException $e) {
            if ($e->getCode() === '23505') {
                return $this->json(409, ['error' => 'Któreś z miejsc zostało właśnie zarezerwowane przez kogoś innego. Odśwież stronę i wybierz inne.']);
            }
            throw $e;
        }

        return $this->json(200, [
            'ok'             => true,
            'reservation_id' => $id,
            'message'        => 'Rezerwacja przyjęta! Liczba miejsc: ' . count($seats) . '.',
        ]);
    }


    protected function json($status, array $data)
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        return json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
