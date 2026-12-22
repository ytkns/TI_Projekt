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
        $id = (int)($GET['id'] ?? 0);
        $screening = $this->model->getScreening($id);
        if (!$screening) {
            Controller::http404();
        }

        $take = [];
        foreach ($this->model->getTakenSeats($id) as $t) {
            $taken[$t['seat_row'] . '-' . $t['seat_number']] = true;
        }

        $view = new View('seats');
        $view->screening = $screening;
        $view->taken = $taken;
        return $this->page('Wybor miejsc', $view);
    }


}
