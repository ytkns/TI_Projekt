<?php

namespace admin;

use appl\{View, Controller};

class Admin extends Controller{

    protected $model;

    function __construct()
    {
        parent::__construct();
        $this->requireAdmin();
        $this->model = new Model();
    }

    protected function requireAdmin()
    {
        if (($_SESSION['user']['role'] ?? '') !== 'admin') {
            http_response_code(403);
            echo 'Brak dostępu.';
            exit;
        }
    }

    function screenings()
    {
        $errors = [];
        $form = ['movie_id' => '', 'hall_id' => '', 'start_time' => '', 'price' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $form['movie_id'] = trim($_POST['movie_id'] ?? '');
            $form['hall_id']    = trim($_POST['hall_id'] ?? '');
            $form['start_time'] = trim($_POST['start_time'] ?? '');
            $form['price']      = trim($_POST['price'] ?? '');

            $movieId = (int)$form['movie_id'];
            $hallId = (int)$form['hall_id'];
            $price = str_replace(',', '.', $form['price']);
            $start = \DateTime::createFromFormat('Y-m-d\TH:i', $form['start_time']);


            if (!$this->model->movieExists($movieId)) {
                $errors[] = 'Wybierz film.';
            }
            if (!$this->model->hallExists($hallId)) {
                $errors[] = 'Wybierz salę.';
            }
            if (!$start || $start->format('Y-m-d\TH:i') !== $form['start_time']) {
                $errors[] = 'Podaj poprawną datę i godzinę.';
            } elseif ($start <= new \DateTime()) {
                $errors[] = 'Seans musi być w przyszłości.';
            }
            if (!is_numeric($price) || $price <= 0 || $price >= 1000) {
                $errors[] = 'Podaj poprawną cenę (większą od 0).';
            }

            if (!$errors) {
                $this->model->addScreening($movieId, $hallId, $start->format('Y-m-d H:i:s'), $price);
                header('Location: index.php?sub=Admin&action=screenings&ok=1');
                exit;
            }
        }

        $view = new View('adminscreenings');
        $view->errors = $errors;
        $view->form = $form;
        $view->ok = isset($_GET['ok']);
        $view->movies = $this->model->listMovies();
        $view->halls = $this->model->listHalls();
        $view->screenings = $this->model->listScreenings();
        return $this->page('Zarzadzanie seansami', $view);
    }

    function deleteScreening()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->deleteScreening((int)($_POST['id'] ?? 0));
        }
        header('Location: index.php?sub=Admin&action=screenings');
        exit;
    }

}