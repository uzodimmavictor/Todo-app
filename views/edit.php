<?php ob_start(); ?>

<h1>Modifier la tâche</h1>

<form method="POST" action="<?= BASE_URL ?>?action=update">
    <input type="hidden" name="id" value="<?= htmlspecialchars($todo['id']) ?>">

    <div class="form-group">
        <label for="title">Titre *</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($todo['title']) ?>" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"><?= htmlspecialchars($todo['description']) ?></textarea>
    </div>

    <div class="form-group checkbox">
        <input type="checkbox" id="is_completed" name="is_completed" <?= $todo['is_completed'] ? 'checked' : '' ?>>
        <label for="is_completed" style="margin: 0;">Marquer comme complétée</label>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="<?= BASE_URL ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php $content = ob_get_clean(); require_once __DIR__ . '/layout.php'; ?>
