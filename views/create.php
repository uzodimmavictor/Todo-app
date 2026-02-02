<?php ob_start(); ?>

<h1>Ajouter une nouvelle tâche</h1>

<form method="POST" action="<?= BASE_URL ?>?action=store">
    <div class="form-group">
        <label for="title">Titre *</label>
        <input type="text" id="title" name="title" required>
    </div>

    <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description"></textarea>
    </div>

    <div class="form-actions">
        <button type="submit" class="btn btn-primary">Ajouter</button>
        <a href="<?= BASE_URL ?>" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php $content = ob_get_clean(); require_once __DIR__ . '/layout.php'; ?>
