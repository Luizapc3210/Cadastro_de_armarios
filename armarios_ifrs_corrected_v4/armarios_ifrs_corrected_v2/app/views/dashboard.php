<?php 
require_once __DIR__ . '/partials/header.php'; 
?>

<div class="container mt-4">
    <p class="lead">Bem-vindo(a), <?php echo htmlspecialchars($_SESSION['usuario_nome']); ?>!</p>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Armários Cadastrados</h5>
                    <p class="card-text fs-1"><?php echo $data['total_armarios'] ?? '...'; ?></p>
                    <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=index" class="btn btn-light btn-sm">Ver Armários</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h5 class="card-title">Armários Disponíveis</h5>
                    <p class="card-text fs-1"><?php echo $data['armarios_disponiveis'] ?? '...'; ?></p>
                    <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=index&status=disponivel" class="btn btn-light btn-sm">Filtrar</a>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-white bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Armários Ocupados</h5>
                    <p class="card-text fs-1"><?php echo $data['armarios_ocupados'] ?? '...'; ?></p>
                    <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=index&status=ocupado" class="btn btn-light btn-sm">Filtrar</a>
                </div>
            </div>
        </div>
    </div>

    <h2 class="mt-5 mb-3">Ações</h2>
    <div class="list-group">
        <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=index" class="list-group-item list-group-item-action">
            <i class="bi bi-box-seam me-2"></i> Gerenciar Armários
        </a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=create" class="list-group-item list-group-item-action">
            <i class="bi bi-plus-circle me-2"></i> Cadastrar Novo Armário
        </a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=relatorio&action=gerar" class="list-group-item list-group-item-action">
            <i class="bi bi-file-earmark-pdf me-2"></i> Gerar Relatório de Armários (PDF)
        </a>
    </div>
</div>

<?php require_once __DIR__ . '/partials/footer.php'; ?>
