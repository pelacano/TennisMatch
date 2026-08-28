<?php
namespace App\Controllers;

use App\Core\Controller;

class ViewController extends Controller {
    public function home() {
        $this->view('home');
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /matches');
            exit;
        }
        $this->view('login');
    }

    public function register() {
        if (isset($_SESSION['user_id'])) {
            header('Location: /matches');
            exit;
        }
        $this->view('register');
    }

    public function matches() {
        $this->view('matches');
    }

    public function profile() {
        $this->requireAuthRedirect();
        $this->view('profile');
    }

    public function results() {
        $this->requireAuthRedirect();
        $this->view('results');
    }

    public function tournaments() {
        $this->view('tournaments');
    }

    public function tournamentDetail($id) {
        $this->view('tournament_detail', ['id' => $id]);
    }

    public function activity() {
        $this->view('activity');
    }

    public function player($id) {
        $this->view('player', ['id' => $id]);
    }

    public function ranking() {
        $this->view('ranking');
    }

    public function admin() {
        if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: /');
            exit;
        }
        $this->view('admin');
    }

    private function requireAuthRedirect() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: /login');
            exit;
        }
    }
}
