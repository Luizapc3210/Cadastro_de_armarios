<?php
require_once __DIR__ . '/../config/config.php';

// Inicia a sessão se ainda não estiver iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Define o controlador e a ação padrão
$controllerName = filter_input(INPUT_GET, 'controller', FILTER_SANITIZE_STRING) ?: (isset($_SESSION['usuario_id']) ? 'dashboard' : 'auth');
$actionName = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_STRING) ?: 'index';

// Se o controller for 'auth', a ação padrão é 'login'
if ($controllerName === 'auth' && $actionName === 'index') {
    $actionName = 'login';
}

// Mapeamento de controllers
$controllers = [
    'auth' => 'AuthController',
    'armario' => 'ArmarioController',
    'dashboard' => 'DashboardController',
    'aluno' => 'AlunoController',
    'relatorio' => 'RelatorioController',
];

// Verifica se o controller existe
if (isset($controllers[$controllerName])) {
    $controllerClass = $controllers[$controllerName];
    $controllerFile = __DIR__ . '/../app/controllers/' . $controllerClass . '.php';

    if (file_exists($controllerFile)) {
        require_once $controllerFile;
        
        $controller = new $controllerClass();
        
        // Verifica se a ação existe no controller
        if (method_exists($controller, $actionName)) {
            $controller->$actionName();
        } else {
            // Ação não encontrada
            http_response_code(404);
            echo "Erro 404: Ação '$actionName' não encontrada no controlador '$controllerName'.";
        }
    } else {
        // Arquivo do controller não encontrado
        http_response_code(404);
        echo "Erro 404: Controlador '$controllerName' não encontrado (arquivo '$controllerFile' não existe).";
    }
} else {
    // Controller não encontrado
    http_response_code(404);
    echo "Erro 404: Controlador '$controllerName' não encontrado.";
}
?>
