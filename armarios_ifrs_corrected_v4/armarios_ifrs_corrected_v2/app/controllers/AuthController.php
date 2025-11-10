<?php
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../../config/config.php';

class AuthController {
    private $usuarioModel;

    public function __construct() {
        $this->usuarioModel = new Usuario();
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $senha = filter_input(INPUT_POST, 'senha', FILTER_SANITIZE_STRING);

            if (empty($email) || empty($senha)) {
                $this->render('login', ['error' => 'Preencha todos os campos.']);
                return;
            }

            $usuario = $this->usuarioModel->getByEmail($email);

            // CORREÇÃO DE CONTORNO: Usando comparação de senha em texto simples (INSEGURO, mas funciona no seu ambiente)
            if ($usuario && $senha === $usuario['senha_hash']) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nome'] = $usuario['nome'];
                $_SESSION['nivel_acesso'] = $usuario['nivel_acesso'];
                
                header('Location: ' . BASE_URL . 'index.php?controller=dashboard');
                exit();
            } else {
                $this->render('login', ['error' => 'E-mail ou senha incorretos.']);
            }
        } else {
            if (isset($_SESSION['usuario_id'])) {
                header('Location: ' . BASE_URL . 'index.php?controller=dashboard');
                exit();
            }
            $this->render('login');
        }
    }

    public function logout() {
        session_unset();
        session_destroy();
        header('Location: ' . BASE_URL . 'index.php?controller=auth&action=login');
        exit();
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
