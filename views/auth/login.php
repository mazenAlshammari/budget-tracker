<section class="card narrow">
    <h1>Log in</h1>
    <form method="post" action="<?= url('login') ?>" id="loginForm" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <small class="error-text"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
            <small class="error-text"></small>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Log in</button>
    </form>
    <p class="muted center">No account? <a href="<?= url('register') ?>">Create one</a></p>
    <p class="muted center small">Demo: demo@example.com / Demo@1234</p>
</section>
