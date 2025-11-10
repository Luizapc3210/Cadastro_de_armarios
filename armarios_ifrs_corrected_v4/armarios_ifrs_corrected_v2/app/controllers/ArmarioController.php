<?php
require_once __DIR__ . '/../models/Armario.php';
require_once __DIR__ . '/../models/Aluno.php'; // Adicionado para buscar a lista de alunos
require_once __DIR__ . '/../../config/config.php';

class ArmarioController {
    private $armarioModel;
    private $alunoModel; // Adicionado

    public function __construct() {
        $this->armarioModel = new Armario();
        $this->alunoModel = new Aluno(); // Instanciado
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
        $this->render('armarios/index', ['armarios' => $armarios]);
    }

    public function create() {
        $alunos = $this->alunoModel->getAll(); // Busca alunos
        $this->render('armarios/form', ['alunos' => $alunos]);
    }

    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $this->validateArmarioData($_POST);
            
            if ($data) {
                if ($this->armarioModel->create($data)) {
                    $_SESSION['message'] = 'Armário cadastrado com sucesso!';
                    header('Location: ' . BASE_URL . 'index.php?controller=armario&action=index');
                    exit();
                } else {
                    $_SESSION['error'] = 'Erro ao cadastrar armário.';
                    $alunos = $this->alunoModel->getAll();
                    $this->render('armarios/form', ['armario' => $_POST, 'alunos' => $alunos]);
                }
            } else {
                $_SESSION['error'] = 'Dados inválidos. Verifique os campos.';
                $alunos = $this->alunoModel->getAll();
                $this->render('armarios/form', ['armario' => $_POST, 'alunos' => $alunos]);
            }
        }
    }

    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            header('Location: ' . BASE_URL . 'index.php?controller=armario&action=index');
            exit();
        }
        
        $armario = $this->armarioModel->getById($id);
        $alunos = $this->alunoModel->getAll(); // Busca alunos

        if (!$armario) {
            $_SESSION['error'] = 'Armário não encontrado.';
            header('Location: ' . BASE_URL . 'index.php?controller=armario&action=index');
            exit();
        }

        $this->render('armarios/form', ['armario' => $armario, 'alunos' => $alunos]);
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            $data = $this->validateArmarioData($_POST);

            if ($id && $data) {
                if ($this->armarioModel->update($id, $data)) {
                    $_SESSION['message'] = 'Armário atualizado com sucesso!';
                    header('Location: ' . BASE_URL . 'index.php?controller=armario&action=index');
                    exit();
                } else {
                    $_SESSION['error'] = 'Erro ao atualizar armário.';
                    $alunos = $this->alunoModel->getAll();
                    $this->render('armarios/form', ['armario' => $_POST, 'alunos' => $alunos]);
                }
            } else {
                $_SESSION['error'] = 'Dados inválidos ou ID não fornecido.';
                $alunos = $this->alunoModel->getAll();
                $this->render('armarios/form', ['armario' => $_POST, 'alunos' => $alunos]);
            }
        }
    }

    public function delete() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

            if ($id) {
                if ($this->armarioModel->delete($id)) {
                    $_SESSION['message'] = 'Armário excluído com sucesso!';
                } else {
                    $_SESSION['error'] = 'Erro ao excluir armário. Verifique se ele está ocupado.';
                }
            } else {
                $_SESSION['error'] = 'ID não fornecido.';
            }
        }
        header('Location: ' . BASE_URL . 'index.php?controller=armario&action=index');
        exit();
    }

    private function validateArmarioData($postData) {
        $data = [];
        
        // Validação e Sanitização
        $data['numero'] = filter_var($postData['numero'] ?? '', FILTER_SANITIZE_STRING);
        $data['localizacao'] = filter_var($postData['localizacao'] ?? '', FILTER_SANITIZE_STRING);
        $data['status'] = filter_var($postData['status'] ?? '', FILTER_SANITIZE_STRING);
        $data['observacoes'] = filter_var($postData['observacoes'] ?? '', FILTER_SANITIZE_STRING);
        
        // Validação de Chaves Estrangeiras e Datas
        $data['aluno_id'] = filter_var($postData['aluno_id'] ?? null, FILTER_VALIDATE_INT);
        $data['data_ocupacao'] = filter_var($postData['data_ocupacao'] ?? null, FILTER_SANITIZE_STRING);
        $data['data_devolucao'] = filter_var($postData['data_devolucao'] ?? null, FILTER_SANITIZE_STRING);

        // Trata aluno_id como NULL se for 0 ou vazio
        if ($data['aluno_id'] === false || $data['aluno_id'] === 0 || empty($data['aluno_id'])) {
            $data['aluno_id'] = null;
        }

        // Validação de campos obrigatórios
        if (empty($data['numero']) || empty($data['localizacao']) || empty($data['status'])) {
            return false;
        }

        // Validação do status para garantir que seja um dos valores permitidos
        $allowed_status = ['Disponível', 'Ocupado', 'Manutenção'];
        if (!in_array($data['status'], $allowed_status)) {
            return false;
        }
        
        // Formatação de datas para o MySQL (YYYY-MM-DD)
        if (!empty($data['data_ocupacao'])) {
            $data['data_ocupacao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_ocupacao'])));
        } else {
            $data['data_ocupacao'] = null;
        }

        if (!empty($data['data_devolucao'])) {
            $data['data_devolucao'] = date('Y-m-d', strtotime(str_replace('/', '-', $data['data_devolucao'])));
        } else {
            $data['data_devolucao'] = null;
        }

        return $data;
    }

    private function render($view, $data = []) {
        $viewPath = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewPath)) {
            extract($data);
            require $viewPath;
        } else {
            echo "Erro: View '$view' não encontrada.";
        }
    }
}
?>
