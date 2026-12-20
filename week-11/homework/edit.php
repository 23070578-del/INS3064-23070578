<?php
function editEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$errors = $errors ?? [];
?>

<h2>Edit Contact</h2>

<?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?= editEscape($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="?route=update">

    <input type="hidden" name="id"
           value="<?= (int) $contact['id'] ?>">

    <p>
        <label>Name *</label>
        <input type="text" name="name"
               value="<?= editEscape($contact['name'] ?? '') ?>" required>
    </p>

    <p>
        <label>Email</label>
        <input type="email" name="email"
               value="<?= editEscape($contact['email'] ?? '') ?>">
    </p>

    <p>
        <label>Phone</label>
        <input type="text" name="phone"
               value="<?= editEscape($contact['phone'] ?? '') ?>">
    </p>

    <p>
        <label>Group</label>
        <input type="text" name="group_name"
               value="<?= editEscape($contact['group_name'] ?? 'General') ?>">
    </p>

    <p>
        <label>Notes</label>
        <textarea name="notes"><?= editEscape($contact['notes'] ?? '') ?></textarea>
    </p>

    <button type="submit">Update Contact</button>
    <a href="?route=index">Cancel</a>

</form>
