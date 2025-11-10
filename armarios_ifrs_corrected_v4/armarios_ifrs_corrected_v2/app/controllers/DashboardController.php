<?php
require_once __DIR__ . '/../models/Armario.php';
require_once __DIR__ . '/../../config/config.php';

class DashboardController {
    private $armarioModel;

    public function __construct() {
        $this->armarioModel = new Armario();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkAuth();
    }

    private function checkAuth() {
        if (!isset($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
            exit();
        }
    }

    public function index() {
        $armarios = $this->armarioModel->getAll();
        $total_armarios = count($armarios);
        $armarios_disponiveis = count(array_filter($armarios, fn($a) => $a['status'] === 'disponivel'));
        $armarios_ocupados = count(array_filter($armarios, fn($a) => $a['status'] === 'ocupado'));

        $data = [
            'total_armarios' => $total_armarios,
            'armarios_disponiveis' => $armarios_disponiveis,
            'armarios_ocupados' => $armarios_ocupados,
        ];

        $this->render('dashboard', $data);
    }

    private function render($view, $data = []) {
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            require $viewPath;
        } else {
            echo "Erro: View '$view' não encontrada.";
        }
    }
}
?>
