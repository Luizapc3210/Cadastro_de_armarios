<?php  
require_once __DIR__ . '/../partials/header.php'; 

$is_edit = isset($data['aluno']);
$aluno = $data['aluno'] ?? null;
?>

<div class="container mt-4">
    <h1 class="mb-4"><?php echo $is_edit ? 'Editar Aluno' : 'Novo Aluno'; ?></h1>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
        </div>
    <?php endif; ?>

    <form action="<?php echo BASE_URL; ?>index.php?controller=aluno&action=<?php echo $is_edit ? 'update' : 'store'; ?>" method="POST" class="needs-validation" novalidate>
        <?php if ($is_edit): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($aluno['id']); ?>">
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label for="matricula" class="form-label">Matrícula</label>
                <input type="text" class="form-control" id="matricula" name="matricula" value="<?php echo htmlspecialchars($aluno['matricula'] ?? ''); ?>" required>
                <div class="invalid-feedback">A matrícula é obrigatória.</div>
            </div>
            <div class="col-md-8 mb-3">
                <label for="nome" class="form-label">Nome Completo</label>
                <input type="text" class="form-control" id="nome" name="nome" value="<?php echo htmlspecialchars($aluno['nome'] ?? ''); ?>" required>
                <div class="invalid-feedback">O nome é obrigatório.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="curso" class="form-label">Curso</label>
                <input type="text" class="form-control" id="curso" name="curso" value="<?php echo htmlspecialchars($aluno['curso'] ?? ''); ?>" required>
                <div class="invalid-feedback">O curso é obrigatório.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($aluno['email'] ?? ''); ?>" required>
                <div class="invalid-feedback">O e-mail é obrigatório e deve ser válido.</div>
            </div>
        </div>

        <div class="mb-3">
            <label for="telefone" class="form-label">Telefone (Opcional)</label>
            <input type="text" class="form-control" id="telefone" name="telefone" value="<?php echo htmlspecialchars($aluno['telefone'] ?? ''); ?>">
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Atualizar' : 'Salvar'; ?></button>
        <a href="<?php echo BASE_URL; ?>index.php?controller=aluno&action=index" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
