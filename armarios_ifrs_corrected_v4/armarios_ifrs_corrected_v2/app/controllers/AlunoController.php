<?php
require_once __DIR__ . '/../models/Aluno.php';
require_once __DIR__ . '/../../config/config.php';

class AlunoController {
    private $alunoModel;

    public function __construct() {
        $this->alunoModel = new Aluno();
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
        $alunos = $this->alunoModel->getAll();
        $this->render('alunos/index', ['alunos' => $alunos]);
    }

    public function create() {
        $this->render('alunos/form');
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateAlunoData($_POST);
            
            if ($data) {
                if ($this->alunoModel->create($data)) {
                    $_SESSION['message'] = 'Aluno cadastrado com sucesso!';
                    header('Location: ' . BASE_URL . 'index.php?controller=aluno&action=index');
                    exit();
                } else {
                    $_SESSION['error'] = 'Erro ao cadastrar aluno.';
                    $this->render('alunos/form', ['aluno' => $_POST]);
                }
            } else {
                $_SESSION['error'] = 'Dados inválidos. Verifique os campos.';
                $this->render('alunos/form', ['aluno' => $_POST]);
            }
        }
    }

    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: ' . BASE_URL . 'index.php?controller=aluno&action=index');
            exit();
        }
        
        $aluno = $this->alunoModel->getById($id);

        if (!$aluno) {
            $_SESSION['error'] = 'Aluno não encontrado.';
            header('Location: ' . BASE_URL . 'index.php?controller=aluno&action=index');
            exit();
        }

        $this->render('alunos/form', ['aluno' => $aluno]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $data = $this->validateAlunoData($_POST);

            if ($id && $data) {
                if ($this->alunoModel->update($id, $data)) {
                    $_SESSION['message'] = 'Aluno atualizado com sucesso!';
                    header('Location: ' . BASE_URL . 'index.php?controller=aluno&action=index');
                    exit();
                } else {
                    $_SESSION['error'] = 'Erro ao atualizar aluno.';
                    $this->render('alunos/form', ['aluno' => $_POST]);
                }
            } else {
                $_SESSION['error'] = 'Dados inválidos ou ID não fornecido.';
                $this->render('alunos/form', ['aluno' => $_POST]);
            }
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id) {
                if ($this->alunoModel->delete($id)) {
                    $_SESSION['message'] = 'Aluno excluído com sucesso!';
                } else {
                    $_SESSION['error'] = 'Erro ao excluir aluno. Verifique se ele está vinculado a algum armário.';
                }
            } else {
                $_SESSION['error'] = 'ID não fornecido.';
            }
        }
        header('Location: ' . BASE_URL . 'index.php?controller=aluno&action=index');
        exit();
    }

    private function validateAlunoData($postData) {
        $data = [];
        
        // Validação e Sanitização
        $data['matricula'] = filter_var($postData['matricula'] ?? '', FILTER_SANITIZE_STRING);
        $data['nome'] = filter_var($postData['nome'] ?? '', FILTER_SANITIZE_STRING);
        $data['curso'] = filter_var($postData['curso'] ?? '', FILTER_SANITIZE_STRING);
        $data['email'] = filter_var($postData['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $data['telefone'] = filter_var($postData['telefone'] ?? '', FILTER_SANITIZE_STRING);

        // Validação de campos obrigatórios
        if (empty($data['matricula']) || empty($data['nome']) || empty($data['curso']) || empty($data['email'])) {
            return false;
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return $data;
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
