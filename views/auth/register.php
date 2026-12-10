<section class="card narrow">
    <h1>Create account</h1>
    <form method="post" action="<?= url('register') ?>" id="registerForm" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="name">Full name</label>
            <input type="text" id="name" name="name" value="<?= e($old['name'] ?? '') ?>" required minlength="2">
            <small class="error-text"></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email'] ?? '') ?>" required>
            <small class="error-text"></small>
        </div>
        <div class="field">
            <label for="password">Password (min 8 characters)</label>
            <input type="password" id="password" name="password" required minlength="8">
            <small class="error-text"></small>
        </div>
        <div class="field">
            <label for="confirm">Confirm password</label>
            <input type="password" id="confirm" name="confirm" required>
            <small class="error-text"></small>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Register</button>
    </form>
    <p class="muted center">Already have an account? <a href="<?= url('login') ?>">Log in</a></p>
</section>
