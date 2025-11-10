<?php 
require_once __DIR__ . '/../partials/header.php'; 
?>

<div class="container mt-4">
    <h1 class="mb-4">Gerenciamento de Alunos</h1>
    
    <div class="d-flex justify-content-between mb-3">
        <a href="<?php echo BASE_URL; ?>index.php?controller=aluno&action=create" class="btn btn-success">
            <i class="bi bi-plus-circle me-1"></i> Novo Aluno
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
                    <th>Matrícula</th>
                    <th>Nome</th>
                    <th>Curso</th>
                    <th>E-mail</th>
                    <th>Telefone</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['alunos'])): ?>
                    <tr>
                        <td colspan="7" class="text-center">Nenhum aluno encontrado.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($data['alunos'] as $aluno): ?>
                        <tr class="align-middle">
                            <td><?php echo htmlspecialchars($aluno['id']); ?></td>
                            <td><strong><?php echo htmlspecialchars($aluno['matricula']); ?></strong></td>
                            <td><?php echo htmlspecialchars($aluno['nome']); ?></td>
                            <td><?php echo htmlspecialchars($aluno['curso']); ?></td>
                            <td><?php echo htmlspecialchars($aluno['email']); ?></td>
                            <td><?php echo htmlspecialchars($aluno['telefone']); ?></td>
                            <td>
                                <a href="<?php echo BASE_URL; ?>index.php?controller=aluno&action=edit&id=<?php echo $aluno['id']; ?>" class="btn btn-sm btn-primary me-1" title="Editar">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo BASE_URL; ?>index.php?controller=aluno&action=delete" method="POST" class="d-inline" onsubmit="return confirm('Tem certeza que deseja excluir este aluno? Isso pode afetar a vinculação de armários.');">
                                    <input type="hidden" name="id" value="<?php echo $aluno['id']; ?>">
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
