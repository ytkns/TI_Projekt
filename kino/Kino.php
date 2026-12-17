<?php

namespace kino;

use appl\{View, Controller};

class Kino extends Controller
{
    protected $layout;
    protected $model;

    protected function page($header, $view)
    {
        if (isset($_GET['partial'])) {
            return '<h1>' . htmlspecialchars($header, ENT_QUOTES, 'UTF-8') . '</h1>' . $view;
        }
        $this->layout->header  = $header;
        $this->layout->content = $view;
        return $this->layout;
    }

    function __construct()
    {
        parent::__construct();
        $this->layout = new View('main');
        $this->layout->css = $this->css;
        $this->layout->menu = $this->menu;
        $this->layout->title = 'Kino';
        $this->model = new Model();
    }

    function index()
    {
        $view = new View('movies');
        $view->data = $this->model->listMovies();
        return $this->page('Repertuar', $view);
    }

    function screenings() 
    {
        $view = new View('screenings');
        $view->data = $this->model->listScreenings();
        return $this->page('Seanse', $view);
    }


}
