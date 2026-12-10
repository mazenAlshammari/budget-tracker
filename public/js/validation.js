// Client-side validation. The server repeats every check (never trust the browser alone).
document.addEventListener('DOMContentLoaded', function () {

    function setError(input, message) {
        var small = input.parentElement.querySelector('.error-text');
        if (small) small.textContent = message || '';
        input.classList.toggle('invalid', !!message);
        return !message;
    }

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    var rules = {
        email: function (v) { return emailPattern.test(v) ? '' : 'Enter a valid email address.'; },
        password: function (v, form) {
            if (!v) return 'Password is required.';
            if (form.id === 'registerForm' && v.length < 8) return 'Password must be at least 8 characters.';
            return '';
        },
        confirm: function (v, form) { return v === form.password.value ? '' : 'Passwords do not match.'; },
        name: function (v) { return v.trim().length >= 2 ? '' : 'Name must be at least 2 characters.'; },
        title: function (v) {
            v = v.trim();
            if (!v) return 'Title is required.';
            return v.length <= 100 ? '' : 'Max 100 characters.';
        },
        amount: function (v) {
            var n = parseFloat(v);
            if (v === '' || isNaN(n)) return 'Amount is required.';
            if (n <= 0) return 'Amount must be greater than 0.';
            return n <= 1000000 ? '' : 'Amount is too large.';
        },
        expense_date: function (v) {
            if (!v) return 'Date is required.';
            var today = new Date().toISOString().slice(0, 10);
            return v <= today ? '' : 'Date cannot be in the future.';
        },
        category: function (v) { return v ? '' : 'Choose a category.'; },
        note: function (v) { return v.length <= 255 ? '' : 'Max 255 characters.'; }
    };

    function validateField(input, form) {
        var rule = rules[input.name];
        if (!rule) return true;
        return setError(input, rule(input.value, form));
    }

    ['loginForm', 'registerForm', 'expenseForm'].forEach(function (id) {
        var form = document.getElementById(id);
        if (!form) return;

        // Check each field when the user leaves it
        Array.prototype.forEach.call(form.elements, function (input) {
            input.addEventListener('blur', function () { validateField(input, form); });
        });

        // Check everything before sending
        form.addEventListener('submit', function (e) {
            var ok = true;
            Array.prototype.forEach.call(form.elements, function (input) {
                if (!validateField(input, form)) ok = false;
            });
            if (!ok) {
                e.preventDefault();
                var first = form.querySelector('.invalid');
                if (first) first.focus();
            }
        });
    });

    // Ask before deleting
    document.querySelectorAll('.delete-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm('Delete this expense?')) e.preventDefault();
        });
    });
});
