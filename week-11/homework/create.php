<?php
function createEscape($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$old = $old ?? [];
$errors = $errors ?? [];
?>

<h2>Add New Contact</h2>

<?php if (!empty($errors)): ?>
    <div class="error-message">
        <?php foreach ($errors as $error): ?>
            <p><?= createEscape($error) ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="POST" action="?route=store">

    <label>Name *</label>
    <input type="text" name="name"
           value="<?= createEscape($old['name'] ?? '') ?>" required>

    <label>Email</label>
    <input type="email" name="email"
           value="<?= createEscape($old['email'] ?? '') ?>">

    <label>Phone</label>
    <input type="text" name="phone"
           value="<?= createEscape($old['phone'] ?? '') ?>">

    <label>Group</label>
    <input type="text" name="group_name"
           value="<?= createEscape($old['group_name'] ?? 'General') ?>">

    <label>Notes</label>
    <textarea name="notes"><?= createEscape($old['notes'] ?? '') ?></textarea>

    <button type="submit">Save Contact</button>
    <a href="?route=index">Cancel</a>

</form>
