<?php 
require_once __DIR__ . '/../partials/header.php'; 
?>

<div class="container mt-4">
    <h1 class="mb-4">Gerenciamento de Armários</h1>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=create" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo Armário
        </a>
        <a href="<?php echo BASE_URL; ?>index.php?controller=relatorio&action=gerar" class="btn btn-info text-white">
            <i class="bi bi-file-earmark-pdf me-1"></i> Gerar Relatório
        </a>
    </div>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-success" role="alert">
            <?php echo htmlspecialchars($_SESSION['message']); unset($_SESSION['message']); ?>
        </div>
    <?php endif; ?>

    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Número</th>
                    <th>Localização</th>
                    <th>Status</th>
                    <th>Aluno</th>
                    <th>Matrícula</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['armarios'])): ?>
                    <tr>
                        <td colspan="7" class="text-center">Nenhum armário encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['armarios'] as $armario): ?>
                        <tr class="align-middle">
                            <td><?php echo htmlspecialchars($armario['id']); ?></td>
                            <td><strong><?php echo htmlspecialchars($armario['numero']); ?></strong></td>
                            <td><?php echo htmlspecialchars($armario['localizacao']); ?></td>
                            <td>
                                <span class="badge rounded-pill bg-<?php 
                                    echo strtolower($armario['status']) == 'disponivel' ? 'success' : 
                                         (strtolower($armario['status']) == 'ocupado' ? 'warning' : 'danger'); 
                                ?>"><?php echo htmlspecialchars(ucfirst($armario['status'])); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($armario['aluno_nome'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($armario['aluno_matricula'] ?? 'N/A'); ?></td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=edit&id=<?php echo $armario['id']; ?>" class="btn btn-sm btn-primary me-1" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo BASE_URL; ?>index.php?controller=armario&action=delete" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este armário?');">
                                    <input type="hidden" name="id" value="<?php echo $armario['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-danger" title="Excluir">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
