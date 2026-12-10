<section class="card narrow">
    <h1><?= e($title) ?></h1>
    <form method="post" action="<?= $action ?>" id="expenseForm" novalidate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" maxlength="100" value="<?= e($expense['title']) ?>" required>
            <small class="error-text"></small>
        </div>
        <div class="row">
            <div class="field">
                <label for="amount">Amount (SAR)</label>
                <input type="number" id="amount" name="amount" step="0.01" min="0.01" value="<?= e($expense['amount']) ?>" required>
                <small class="error-text"></small>
            </div>
            <div class="field">
                <label for="expense_date">Date</label>
                <input type="date" id="expense_date" name="expense_date" value="<?= e($expense['expense_date']) ?>" max="<?= date('Y-m-d') ?>" required>
                <small class="error-text"></small>
            </div>
        </div>
        <div class="field">
            <label for="category">Category</label>
            <select id="category" name="category" required>
                <option value="">-- Choose --</option>
                <?php foreach (CATEGORIES as $c): ?>
                    <option value="<?= e($c) ?>" <?= $c === $expense['category'] ? 'selected' : '' ?>><?= e($c) ?></option>
                <?php endforeach; ?>
            </select>
            <small class="error-text"></small>
        </div>
        <div class="field">
            <label for="note">Note (optional)</label>
            <textarea id="note" name="note" maxlength="255" rows="3"><?= e($expense['note']) ?></textarea>
            <small class="error-text"></small>
        </div>
        <div class="form-actions">
            <a href="<?= url('expenses') ?>" class="btn">Cancel</a>
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>
</section>
