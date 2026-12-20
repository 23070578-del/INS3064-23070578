<section class="page-heading">
    <div>
        <p class="eyebrow">INS3064 · Homework 15</p>
        <h1>Create an account</h1>
        <p class="page-description">Register to access the product management system.</p>
    </div>
</section>

<section class="panel form-panel auth-panel">
    <div class="panel-heading">
        <div>
            <h2>Registration details</h2>
            <p>Choose a unique username and use a password of at least 8 characters.</p>
        </div>
    </div>
    <form class="category-form" method="post" action="index.php?route=auth&amp;action=register">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <div class="form-field">
            <label for="username">Username</label>
            <input id="username" name="username" type="text" maxlength="50"
                   autocomplete="username" value="<?= $escape($values['username'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" maxlength="254"
                   autocomplete="email" value="<?= $escape($values['email'] ?? '') ?>" required>
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" minlength="8"
                   autocomplete="new-password" required>
        </div>
        <div class="form-field">
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" minlength="8"
                   autocomplete="new-password" required>
        </div>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Register</button>
            <a class="button button--ghost" href="index.php?route=auth&amp;action=login">Back to login</a>
        </div>
    </form>
</section>
