document.addEventListener('DOMContentLoaded', () => {
    const expenseForm = document.getElementById('expense-form');
    const expenseList = document.getElementById('expense-list');

    const budgetForm = document.getElementById('budget-form');
    const budgetsList = document.getElementById('budgets-list');

    const goalForm = document.getElementById('goal-form');
    const goalsList = document.getElementById('goals-list');

    // Fetch and display initial data
    fetchExpenses();
    fetchBudgets();
    fetchGoals();

    // Event listeners
    expenseForm.addEventListener('submit', addExpense);
    expenseList.addEventListener('click', handleExpenseClick);

    budgetForm.addEventListener('submit', addBudget);

    goalForm.addEventListener('submit', addGoal);

    // Expenses
    function fetchExpenses() {
        fetch('../backend/get_expenses.php')
            .then(response => response.json())
            .then(data => {
                if (data.status && data.status === 'error') {
                    alert('Error loading expenses: ' + data.message);
                    return;
                }

                expenseList.innerHTML = '';
                data.forEach(expense => {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td>${expense.description}</td>
                        <td>₹${parseFloat(expense.amount).toFixed(2)}</td>
                        <td>${expense.category}</td>
                        <td>${new Date(expense.expense_date).toLocaleDateString()}</td>
                        <td><button class="delete-btn" data-id="${expense.id}">Delete</button></td>
                    `;
                    expenseList.appendChild(tr);
                });
                // update budgets when expenses change
                fetchBudgets();
            })
            .catch(err => {
                console.error('Fetch error:', err);
                alert('Could not load expenses. Check console for details.');
            });
    }

    function addExpense(e) {
        e.preventDefault();
        const description = document.getElementById('description').value;
        const amount = document.getElementById('amount').value;
        const category = document.getElementById('category').value;

        const formData = new FormData();
        formData.append('description', description);
        formData.append('amount', amount);
        formData.append('category', category);

        fetch('../backend/add_expense.php', { method: 'POST', body: formData })
            .then(r => r.json())
            .then(data => {
                if (data && data.status === 'success') {
                    fetchExpenses();
                    expenseForm.reset();
                } else {
                    alert(data.message || 'Failed to add expense');
                }
            })
            .catch(err => {
                console.error('Add expense error:', err);
                alert('Could not add expense.');
            });
    }

    function handleExpenseClick(e) {
        if (e.target.classList.contains('delete-btn')) {
            const id = e.target.getAttribute('data-id');
            const formData = new FormData();
            formData.append('id', id);
            if (confirm('Are you sure you want to delete this expense?')) {
                fetch('../backend/delete_expense.php', { method: 'POST', body: formData })
                    .then(r => r.json())
                    .then(data => {
                        if (data && data.status === 'success') {
                            fetchExpenses();
                        } else {
                            alert(data.message || 'Failed to delete expense');
                        }
                    })
                    .catch(err => {
                        console.error('Delete error', err);
                        alert('Could not delete expense.');
                    });
            }
        }
    }

    // Budgets
    function fetchBudgets() {
        fetch('../backend/get_budgets.php')
            .then(r => r.json())
            .then(data => {
                budgetsList.innerHTML = '';
                data.forEach(b => renderBudget(b));
            })
            .catch(err => console.error('Budgets fetch error', err));
    }

    function renderBudget(b) {
        const div = document.createElement('div');
        div.className = 'budget-item';
        const pct = b.progress ? b.progress.toFixed(1) : 0;
        div.innerHTML = `
            <strong>${b.category}</strong> — ₹${parseFloat(b.amount).toFixed(2)}
            <div class="progress-bar"><div class="progress-fill" style="width:${pct}%"></div></div>
            <small>Spent: ₹${parseFloat(b.spent).toFixed(2)} (${pct}%)</small>
        `;
        budgetsList.appendChild(div);

        // Alerts when approaching/exceeding budgets
        if (b.progress >= 100) {
            alert(`Budget exceeded for ${b.category}!`);
        } else if (b.progress >= 80) {
            console.warn(`Budget nearing limit for ${b.category} (${pct}%)`);
        }
    }

    function addBudget(e) {
        e.preventDefault();
        const category = document.getElementById('budget-category').value;
        const amount = document.getElementById('budget-amount').value;
        const fd = new FormData();
        fd.append('category', category);
        fd.append('amount', amount);
        fetch('../backend/add_budget.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                if (data && data.status === 'success') {
                    fetchBudgets();
                    budgetForm.reset();
                } else {
                    alert(data.message || 'Failed to add budget');
                }
            })
            .catch(err => {
                console.error('Add budget error', err);
                alert('Could not add budget');
            });
    }

    // Goals
    function fetchGoals() {
        fetch('../backend/get_goals.php')
            .then(r => r.json())
            .then(data => {
                goalsList.innerHTML = '';
                data.forEach(g => renderGoal(g));
            })
            .catch(err => console.error('Goals fetch error', err));
    }

    function renderGoal(g) {
        const div = document.createElement('div');
        div.className = 'goal-item';
        const pct = g.progress ? g.progress.toFixed(1) : 0;
        div.innerHTML = `
            <strong>${g.title}</strong> — Target: ₹${parseFloat(g.target).toFixed(2)}
            <div class="progress-bar"><div class="progress-fill" style="width:${pct}%"></div></div>
            <small>Allocated: ₹${parseFloat(g.allocated).toFixed(2)} (${pct}%)</small>
            <div class="goal-actions">
                <input type="number" class="allocate-amount" placeholder="Amount" step="0.01">
                <button class="allocate-btn" data-id="${g.id}">Allocate</button>
            </div>
        `;
        goalsList.appendChild(div);

        div.querySelector('.allocate-btn').addEventListener('click', () => {
            const input = div.querySelector('.allocate-amount');
            const val = input.value;
            if (!val || isNaN(val) || Number(val) <= 0) {
                alert('Enter a valid allocation amount');
                return;
            }
            const fd = new FormData();
            fd.append('id', g.id);
            fd.append('amount', val);
            fetch('../backend/allocate_goal.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res && res.status === 'success') {
                        fetchGoals();
                    } else {
                        alert(res.message || 'Failed to allocate');
                    }
                })
                .catch(err => {
                    console.error('Allocate error', err);
                    alert('Could not allocate to goal');
                });
        });
    }

    function addGoal(e) {
        e.preventDefault();
        const title = document.getElementById('goal-title').value;
        const target = document.getElementById('goal-target').value;
        const fd = new FormData();
        fd.append('title', title);
        fd.append('target', target);
        fetch('../backend/add_goal.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                if (data && data.status === 'success') {
                    fetchGoals();
                    goalForm.reset();
                } else {
                    alert(data.message || 'Failed to create goal');
                }
            })
            .catch(err => {
                console.error('Add goal error', err);
                alert('Could not create goal');
            });
    }
});