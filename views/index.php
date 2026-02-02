<?php ob_start(); ?>

<h1>📝 Ma Liste de Tâches</h1>

<a href="<?= BASE_URL ?>?action=create" class="btn btn-primary">+ Ajouter une tâche</a>

<div style="margin-top: 30px;">
    <?php if (empty($todos)): ?>
        <div class="empty">Aucune tâche pour le moment. Créez-en une !</div>
    <?php else: ?>
        <?php foreach ($todos as $todo): ?>
            <div class="todo-item <?= $todo['is_completed'] ? 'completed' : '' ?>">
                <div class="todo-content">
                    <div class="todo-title"><?= htmlspecialchars($todo['title']) ?></div>
                    <?php if (!empty($todo['description'])): ?>
                        <div class="todo-description"><?= htmlspecialchars($todo['description']) ?></div>
                    <?php endif; ?>
                </div>
                <div class="todo-actions">
                    <form method="POST" action="<?= BASE_URL ?>?action=toggle&id=<?= $todo['id'] ?>" style="display:inline;">
                        <button type="submit" class="btn btn-secondary"><?= $todo['is_completed'] ? '✓ Annuler' : '○ Cocher' ?></button>
                    </form>
                    <a href="<?= BASE_URL ?>?action=edit&id=<?= $todo['id'] ?>" class="btn btn-primary">Modifier</a>
                    <a href="<?= BASE_URL ?>?action=delete&id=<?= $todo['id'] ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php $content = ob_get_clean(); require_once __DIR__ . '/layout.php'; ?>
