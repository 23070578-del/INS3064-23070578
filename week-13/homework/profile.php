<section class="page-heading">
    <div>
        <p class="eyebrow">Account settings</p>
        <h1>Your profile</h1>
        <p class="page-description">Review your account details and update your email address.</p>
    </div>
    <a class="button button--secondary" href="index.php?route=user&amp;action=change-password">Change Password</a>
</section>

<section class="panel form-panel">
    <div class="panel-heading">
        <div>
            <h2>Profile information</h2>
            <p>Your username and registration date are shown below.</p>
        </div>
    </div>
    <div class="profile-details">
        <dl>
            <div>
                <dt>Username</dt>
                <dd><?= $escape($user['username']) ?></dd>
            </div>
            <div>
                <dt>Registered</dt>
                <dd><?= $escape($user['created_at']) ?></dd>
            </div>
        </dl>
    </div>
    <form class="category-form" method="post" action="index.php?route=user&amp;action=profile">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <div class="form-field">
            <label for="email">Email address</label>
            <input id="email" name="email" type="email" maxlength="254" autocomplete="email"
                   value="<?= $escape($email ?? $user['email']) ?>" required>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Update Email</button>
            <a class="button button--ghost" href="index.php?route=dashboard">Cancel</a>
        </div>
    </form>
</section>
