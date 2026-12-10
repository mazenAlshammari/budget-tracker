<div class="page-head">
    <h1>My expenses</h1>
    <a href="<?= url('create') ?>" class="btn btn-primary">+ Add expense</a>
</div>

<section class="stats">
    <div class="stat">
        <span class="stat-label">This month</span>
        <span class="stat-value"><?= number_format((float) $summary['this_month'], 2) ?> SAR</span>
    </div>
    <div class="stat">
        <span class="stat-label">All time</span>
        <span class="stat-value"><?= number_format((float) $summary['total'], 2) ?> SAR</span>
    </div>
    <div class="stat">
        <span class="stat-label">Number of expenses</span>
        <span class="stat-value"><?= (int) $summary['count'] ?></span>
    </div>
</section>

<?php if ($summary['by_category']): ?>
<section class="card">
    <h2>Spending by category</h2>
    <?php $max = max(array_column($summary['by_category'], 'total')); ?>
    <?php foreach ($summary['by_category'] as $row): ?>
        <div class="bar-row">
            <span class="bar-label"><?= e($row['category']) ?></span>
            <span class="bar-track"><span class="bar-fill" style="width: <?= round($row['total'] / $max * 100) ?>%"></span></span>
            <span class="bar-amount"><?= number_format((float) $row['total'], 2) ?></span>
        </div>
    <?php endforeach; ?>
</section>
<?php endif; ?>

<section class="card">
    <form method="get" class="filter">
        <input type="hidden" name="action" value="expenses">
        <label for="category">Filter by category</label>
        <select id="category" name="category" onchange="this.form.submit()">
            <option value="">All categories</option>
            <?php foreach (CATEGORIES as $c): ?>
                <option value="<?= e($c) ?>" <?= $c === $category ? 'selected' : '' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
        </select>
        <noscript><button type="submit" class="btn">Filter</button></noscript>
    </form>

    <?php if (!$expenses): ?>
        <p class="muted center">No expenses yet. <a href="<?= url('create') ?>">Add your first one</a>.</p>
    <?php else: ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Date</th><th>Title</th><th>Category</th><th class="num">Amount (SAR)</th><th>Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($expenses as $x): ?>
                <tr>
                    <td data-label="Date"><?= e($x['expense_date']) ?></td>
                    <td data-label="Title">
                        <?= e($x['title']) ?>
                        <?php if ($x['note']): ?><div class="muted small"><?= e($x['note']) ?></div><?php endif; ?>
                    </td>
                    <td data-label="Category"><span class="tag"><?= e($x['category']) ?></span></td>
                    <td data-label="Amount" class="num"><?= number_format((float) $x['amount'], 2) ?></td>
                    <td data-label="Actions" class="actions">
                        <a href="<?= url('edit', ['id' => $x['id']]) ?>" class="btn btn-small">Edit</a>
                        <form method="post" action="<?= url('delete') ?>" class="inline delete-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $x['id'] ?>">
                            <button type="submit" class="btn btn-small btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</section>
