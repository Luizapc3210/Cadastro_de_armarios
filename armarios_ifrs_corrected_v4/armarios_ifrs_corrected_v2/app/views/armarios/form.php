<?php  
require_once __DIR__ . '/../partials/header.php'; 

$is_edit = isset($data['armario']);
$armario = $data['armario'] ?? null;
$alunos = $data['alunos'] ?? [];
?>

<div class="container mt-4">
    <h1 class="mb-4"><?php echo $is_edit ? 'Editar Armário' : 'Novo Armário'; ?></h1>

    <form action="<?php echo BASE_URL; ?>index.php?controller=armario&action=<?php echo $is_edit ? 'update' : 'store'; ?>" method="POST" class="needs-validation" novalidate>
        <?php if ($is_edit): ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($armario['id']); ?>">
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="numero" class="form-label">Número do Armário</label>
                <input type="text" class="form-control" id="numero" name="numero" value="<?php echo htmlspecialchars($armario['numero'] ?? ''); ?>" required>
                <div class="invalid-feedback">O número do armário é obrigatório.</div>
            </div>
            <div class="col-md-6 mb-3">
                <label for="localizacao" class="form-label">Localização</label>
                <input type="text" class="form-control" id="localizacao" name="localizacao" value="<?php echo htmlspecialchars($armario['localizacao'] ?? ''); ?>" required>
                <div class="invalid-feedback">A localização é obrigatória.</div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
    <option value="Disponível" <?php echo ($armario['status'] ?? '') == 'Disponível' ? 'selected' : ''; ?>>Disponível</option>
    <option value="Ocupado" <?php echo ($armario['status'] ?? '') == 'Ocupado' ? 'selected' : ''; ?>>Ocupado</option>
    <option value="Manutenção" <?php echo ($armario['status'] ?? '') == 'Manutenção' ? 'selected' : ''; ?>>Em Manutenção</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="aluno_id" class="form-label">Aluno Responsável</label>
                <select class="form-select" id="aluno_id" name="aluno_id">
                    <option value="">-- Nenhum --</option>
                    <?php foreach ($alunos as $aluno): ?>
                        <option value="<?php echo $aluno['id']; ?>" <?php echo ($armario['aluno_id'] ?? '') == $aluno['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($aluno['nome'] . ' (Mat: ' . $aluno['matricula'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="data_ocupacao" class="form-label">Data de Ocupação</label>
                <input type="date" class="form-control" id="data_ocupacao" name="data_ocupacao" value="<?php echo htmlspecialchars($armario['data_ocupacao'] ?? ''); ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label for="data_devolucao" class="form-label">Data de Devolução</label>
                <input type="date" class="form-control" id="data_devolucao" name="data_devolucao" value="<?php echo htmlspecialchars($armario['data_devolucao'] ?? ''); ?>">
            </div>
        </div>

        <div class="mb-3">
            <label for="observacoes" class="form-label">Observações</label>
            <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?php echo htmlspecialchars($armario['observacoes'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary"><?php echo $is_edit ? 'Atualizar' : 'Salvar'; ?></button>
        <a href="<?php echo BASE_URL; ?>index.php?controller=armario&action=index" class="btn btn-secondary">Cancelar</a>
    </form>
</div>

<?php require_once __DIR__ . '/../partials/footer.php'; ?>
