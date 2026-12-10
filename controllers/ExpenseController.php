<?php
// Controller: CRUD for expenses
class ExpenseController
{
    // READ: list + summary
    public function index(): void
    {
        require_login();
        $category = $_GET['category'] ?? '';
        if (!in_array($category, CATEGORIES, true)) $category = '';

        view('expenses/index', [
            'title'    => 'My expenses',
            'expenses' => Expense::allByUser(current_user_id(), $category ?: null),
            'summary'  => Expense::summary(current_user_id()),
            'category' => $category,
        ]);
    }

    // CREATE: show empty form
    public function create(): void
    {
        require_login();
        view('expenses/form', [
            'title'   => 'Add expense',
            'expense' => ['title' => '', 'amount' => '', 'category' => '', 'expense_date' => date('Y-m-d'), 'note' => ''],
            'action'  => url('store'),
        ]);
    }

    // CREATE: save
    public function store(): void
    {
        require_login();
        verify_csrf();
        [$data, $errors] = $this->validate($_POST);
        if ($errors) {
            view('expenses/form', ['title' => 'Add expense', 'expense' => $data, 'action' => url('store'), 'errors' => $errors]);
            return;
        }
        Expense::create(current_user_id(), $data);
        flash('success', 'Expense added.');
        redirect('expenses');
    }

    // UPDATE: show filled form
    public function edit(): void
    {
        require_login();
        $id = (int) ($_GET['id'] ?? 0);
        $expense = Expense::find($id, current_user_id());
        if (!$expense) {
            flash('error', 'Expense not found.');
            redirect('expenses');
        }
        view('expenses/form', ['title' => 'Edit expense', 'expense' => $expense, 'action' => url('update', ['id' => $id])]);
    }

    // UPDATE: save
    public function update(): void
    {
        require_login();
        verify_csrf();
        $id = (int) ($_GET['id'] ?? 0);
        if (!Expense::find($id, current_user_id())) {
            flash('error', 'Expense not found.');
            redirect('expenses');
        }
        [$data, $errors] = $this->validate($_POST);
        if ($errors) {
            view('expenses/form', ['title' => 'Edit expense', 'expense' => $data, 'action' => url('update', ['id' => $id]), 'errors' => $errors]);
            return;
        }
        Expense::update($id, current_user_id(), $data);
        flash('success', 'Expense updated.');
        redirect('expenses');
    }

    // DELETE
    public function delete(): void
    {
        require_login();
        verify_csrf();
        Expense::delete((int) ($_POST['id'] ?? 0), current_user_id());
        flash('success', 'Expense deleted.');
        redirect('expenses');
    }

    // Server-side validation (the same rules as public/js/validation.js)
    private function validate(array $in): array
    {
        $data = [
            'title'        => trim($in['title'] ?? ''),
            'amount'       => trim($in['amount'] ?? ''),
            'category'     => $in['category'] ?? '',
            'expense_date' => $in['expense_date'] ?? '',
            'note'         => trim($in['note'] ?? ''),
        ];
        $errors = [];
        if ($data['title'] === '' || mb_strlen($data['title']) > 100) $errors[] = 'Title is required (max 100 characters).';
        if (!is_numeric($data['amount']) || $data['amount'] <= 0 || $data['amount'] > 1000000) $errors[] = 'Amount must be a number greater than 0.';
        if (!in_array($data['category'], CATEGORIES, true)) $errors[] = 'Choose a category.';
        $d = DateTime::createFromFormat('Y-m-d', $data['expense_date']);
        if (!$d || $d->format('Y-m-d') !== $data['expense_date']) $errors[] = 'Enter a valid date.';
        elseif ($data['expense_date'] > date('Y-m-d')) $errors[] = 'Date cannot be in the future.';
        if (mb_strlen($data['note']) > 255) $errors[] = 'Note must be 255 characters or less.';
        return [$data, $errors];
    }
}
