<section class="page-heading">
    <div>
        <p class="eyebrow">Account settings</p>
        <h1>Change password</h1>
        <p class="page-description">Verify your current password before choosing a new one.</p>
    </div>
    <a class="button button--secondary" href="index.php?route=user&amp;action=profile">Back to Profile</a>
</section>

<section class="panel form-panel auth-panel">
    <div class="panel-heading">
        <div>
            <h2>Password update</h2>
            <p>New passwords must contain at least 8 characters.</p>
        </div>
    </div>
    <form class="category-form" method="post" action="index.php?route=user&amp;action=change-password">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <div class="form-field">
            <label for="current_password">Current password</label>
            <input id="current_password" name="current_password" type="password"
                   autocomplete="current-password" required autofocus>
        </div>
        <div class="form-field">
            <label for="new_password">New password</label>
            <input id="new_password" name="new_password" type="password" minlength="8"
                   autocomplete="new-password" required>
        </div>
        <div class="form-field">
            <label for="confirm_password">Confirm new password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8"
                   autocomplete="new-password" required>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Update Password</button>
            <a class="button button--ghost" href="index.php?route=user&amp;action=profile">Cancel</a>
        </div>
    </form>
</section>
