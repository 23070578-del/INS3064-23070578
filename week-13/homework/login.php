<section class="page-heading">
    <div>
        <p class="eyebrow">INS3064 · Homework 15</p>
        <h1>Sign in</h1>
        <p class="page-description">Sign in to manage your product catalog.</p>
    </div>
</section>

<section class="panel form-panel auth-panel">
    <div class="panel-heading">
        <div>
            <h2>Account login</h2>
            <p>Use your username or registered email address.</p>
        </div>
    </div>
    <form class="category-form" method="post" action="index.php?route=auth&amp;action=login">
        <input type="hidden" name="csrf_token" value="<?= $escape($csrfToken) ?>">
        <div class="form-field">
            <label for="login">Username or email</label>
            <input id="login" name="login" type="text" autocomplete="username"
                   value="<?= $escape($values['login'] ?? '') ?>" required autofocus>
        </div>
        <div class="form-field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
        </div>
        <label class="checkbox-field">
            <input type="checkbox" name="remember_me" value="1">
            <span>Remember me for 30 days</span>
        </label>
        <div class="form-actions">
            <button class="button button--primary" type="submit">Sign in</button>
            <a class="button button--ghost" href="index.php?route=auth&amp;action=register">Create an account</a>
        </div>
    </form>
</section>
