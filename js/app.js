const API_BASE = '/task-manager/api';
let currentUser = null;
let tasks = [];
let currentFilter = 'all';

const CATEGORY_LABELS = { personal: 'شخصی', work: 'کاری', shopping: 'خرید' };
const CATEGORY_COLORS = {
    personal: 'bg-purple-100 text-purple-700',
    work:     'bg-blue-100 text-blue-700',
    shopping: 'bg-green-100 text-green-700',
};

// ── Boot ─────────────────────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
    registerServiceWorker();
});

// ── Auth check ────────────────────────────────────────────────────────────────

async function checkAuth() {
    try {
        const res  = await fetch(`${API_BASE}/auth.php?action=check`, { credentials: 'include' });
        const data = await res.json();

        if (data.loggedIn) {
            currentUser = data.user;
            showApp();
        } else {
            showAuth();
        }
    } catch {
        showAuth();
    }
}

// ── Section visibility ────────────────────────────────────────────────────────

function showAuth() {
    document.getElementById('auth-section').classList.remove('hidden');
    document.getElementById('app-section').classList.add('hidden');
}

function showApp() {
    document.getElementById('auth-section').classList.add('hidden');
    document.getElementById('app-section').classList.remove('hidden');
    document.getElementById('user-name').textContent = currentUser.name;
    loadTasks();
}

// ── Auth tab switching ────────────────────────────────────────────────────────

function showTab(tab) {
    document.getElementById('login-form').classList.toggle('hidden', tab !== 'login');
    document.getElementById('register-form').classList.toggle('hidden', tab !== 'register');

    const activeClass   = 'flex-1 py-2 text-center font-semibold text-blue-600 border-b-2 border-blue-600';
    const inactiveClass = 'flex-1 py-2 text-center font-semibold text-gray-400';

    document.getElementById('tab-login').className    = tab === 'login'    ? activeClass : inactiveClass;
    document.getElementById('tab-register').className = tab === 'register' ? activeClass : inactiveClass;

    hideAuthMessage();
}

function showAuthMessage(msg, isError = true) {
    const el = document.getElementById('auth-message');
    el.textContent = msg;
    el.className   = `mt-4 text-center text-sm ${isError ? 'text-red-500' : 'text-green-600'}`;
    el.classList.remove('hidden');
}

function hideAuthMessage() {
    document.getElementById('auth-message').classList.add('hidden');
}

// ── Login ─────────────────────────────────────────────────────────────────────

async function handleLogin(event) {
    event.preventDefault();
    const email    = document.getElementById('login-email').value;
    const password = document.getElementById('login-password').value;

    try {
        const res  = await fetch(`${API_BASE}/auth.php?action=login`, {
            method:      'POST',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'include',
            body:        JSON.stringify({ email, password }),
        });
        const data = await res.json();

        if (data.success) {
            currentUser = data.user;
            showApp();
        } else {
            showAuthMessage(data.message);
        }
    } catch {
        showAuthMessage('خطا در اتصال به سرور');
    }
}

// ── Register ──────────────────────────────────────────────────────────────────

async function handleRegister(event) {
    event.preventDefault();
    const name     = document.getElementById('reg-name').value;
    const email    = document.getElementById('reg-email').value;
    const password = document.getElementById('reg-password').value;

    try {
        const res  = await fetch(`${API_BASE}/auth.php?action=register`, {
            method:      'POST',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'include',
            body:        JSON.stringify({ name, email, password }),
        });
        const data = await res.json();

        if (data.success) {
            showAuthMessage('ثبت‌نام موفق! لطفاً وارد شوید.', false);
            showTab('login');
        } else {
            showAuthMessage(data.message);
        }
    } catch {
        showAuthMessage('خطا در اتصال به سرور');
    }
}

// ── Logout ────────────────────────────────────────────────────────────────────

async function handleLogout() {
    try {
        await fetch(`${API_BASE}/auth.php?action=logout`, {
            method:      'POST',
            credentials: 'include',
        });
    } catch { /* ignore network errors on logout */ }

    currentUser = null;
    tasks       = [];
    showAuth();
}

// ── Load tasks ────────────────────────────────────────────────────────────────

async function loadTasks() {
    try {
        const res  = await fetch(`${API_BASE}/tasks.php`, { credentials: 'include' });
        const data = await res.json();

        if (data.success) {
            tasks = data.data;
            renderTasks();
        }
    } catch {
        document.getElementById('tasks-container').innerHTML =
            '<p class="text-red-400 text-center py-8">خطا در بارگذاری کارها</p>';
    }
}

// ── Filter ────────────────────────────────────────────────────────────────────

function setFilter(filter) {
    currentFilter = filter;

    ['all', 'personal', 'work', 'shopping', 'pending', 'done'].forEach(f => {
        const btn = document.getElementById(`filter-${f}`);
        if (!btn) return;
        btn.className = f === filter
            ? 'px-4 py-1.5 rounded-full text-sm font-semibold bg-blue-600 text-white'
            : 'px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow';
    });

    renderTasks();
}

function getFilteredTasks() {
    switch (currentFilter) {
        case 'personal': return tasks.filter(t => t.category === 'personal');
        case 'work':     return tasks.filter(t => t.category === 'work');
        case 'shopping': return tasks.filter(t => t.category === 'shopping');
        case 'pending':  return tasks.filter(t => !t.completed);
        case 'done':     return tasks.filter(t =>  t.completed);
        default:         return tasks;
    }
}

// ── Render ────────────────────────────────────────────────────────────────────

function escapeHtml(str) {
    const div = document.createElement('div');
    div.appendChild(document.createTextNode(str));
    return div.innerHTML;
}

function renderTasks() {
    const container = document.getElementById('tasks-container');
    const filtered  = getFilteredTasks();

    if (filtered.length === 0) {
        container.innerHTML = '<p class="text-gray-400 text-center py-8">هیچ کاری ثبت نشده</p>';
        return;
    }

    container.innerHTML = filtered.map(task => `
        <div class="bg-white rounded-xl shadow p-4 flex items-center gap-3${task.completed ? ' opacity-60' : ''}">
            <input type="checkbox" ${task.completed ? 'checked' : ''}
                   onchange="toggleTask('${task.id}')"
                   class="w-5 h-5 cursor-pointer accent-blue-600 flex-shrink-0">
            <div class="flex-1 min-w-0">
                <p class="font-medium truncate${task.completed ? ' line-through text-gray-400' : ''}">${escapeHtml(task.title)}</p>
                <span class="text-xs px-2 py-0.5 rounded-full ${CATEGORY_COLORS[task.category] || 'bg-gray-100 text-gray-600'}">
                    ${CATEGORY_LABELS[task.category] || task.category}
                </span>
            </div>
            <button onclick="openEditModal('${task.id}')"
                    class="text-blue-400 hover:text-blue-600 transition p-1 text-lg leading-none" title="ویرایش">✎</button>
            <button onclick="deleteTask('${task.id}')"
                    class="text-red-400 hover:text-red-600 transition p-1 text-lg leading-none" title="حذف">✕</button>
        </div>
    `).join('');
}

// ── Add task ──────────────────────────────────────────────────────────────────

async function handleAddTask(event) {
    event.preventDefault();
    const title    = document.getElementById('task-title').value.trim();
    const category = document.getElementById('task-category').value;

    if (!title) return;

    try {
        const res  = await fetch(`${API_BASE}/tasks.php`, {
            method:      'POST',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'include',
            body:        JSON.stringify({ title, category }),
        });
        const data = await res.json();

        if (data.success) {
            tasks.unshift(data.data);
            document.getElementById('task-title').value = '';
            renderTasks();
        } else {
            alert(data.message);
        }
    } catch {
        alert('خطا در افزودن کار');
    }
}

// ── Toggle complete ───────────────────────────────────────────────────────────

async function toggleTask(taskId) {
    const task = tasks.find(t => t.id === taskId);
    if (!task) return;

    try {
        const res  = await fetch(`${API_BASE}/tasks.php?id=${encodeURIComponent(taskId)}`, {
            method:      'PUT',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'include',
            body:        JSON.stringify({ completed: !task.completed }),
        });
        const data = await res.json();

        if (data.success) {
            const index = tasks.findIndex(t => t.id === taskId);
            tasks[index] = data.data;
            renderTasks();
        }
    } catch {
        alert('خطا در بروزرسانی کار');
    }
}

// ── Delete task ───────────────────────────────────────────────────────────────

async function deleteTask(taskId) {
    if (!confirm('آیا از حذف این کار مطمئن هستید؟')) return;

    try {
        const res  = await fetch(`${API_BASE}/tasks.php?id=${encodeURIComponent(taskId)}`, {
            method:      'DELETE',
            credentials: 'include',
        });
        const data = await res.json();

        if (data.success) {
            tasks = tasks.filter(t => t.id !== taskId);
            renderTasks();
        }
    } catch {
        alert('خطا در حذف کار');
    }
}

// ── Edit modal ────────────────────────────────────────────────────────────────

function openEditModal(taskId) {
    const task = tasks.find(t => t.id === taskId);
    if (!task) return;

    document.getElementById('edit-task-id').value       = taskId;
    document.getElementById('edit-task-title').value    = task.title;
    document.getElementById('edit-task-category').value = task.category;
    document.getElementById('edit-modal').classList.remove('hidden');
}

function closeEditModal() {
    document.getElementById('edit-modal').classList.add('hidden');
}

async function handleEditSave(event) {
    event.preventDefault();
    const taskId   = document.getElementById('edit-task-id').value;
    const title    = document.getElementById('edit-task-title').value.trim();
    const category = document.getElementById('edit-task-category').value;

    try {
        const res  = await fetch(`${API_BASE}/tasks.php?id=${encodeURIComponent(taskId)}`, {
            method:      'PUT',
            headers:     { 'Content-Type': 'application/json' },
            credentials: 'include',
            body:        JSON.stringify({ title, category }),
        });
        const data = await res.json();

        if (data.success) {
            const index = tasks.findIndex(t => t.id === taskId);
            tasks[index] = data.data;
            closeEditModal();
            renderTasks();
        } else {
            alert(data.message);
        }
    } catch {
        alert('خطا در ویرایش کار');
    }
}

// ── Service Worker ────────────────────────────────────────────────────────────

async function registerServiceWorker() {
    if ('serviceWorker' in navigator) {
        try {
            await navigator.serviceWorker.register('/task-manager/sw.js');
        } catch (err) {
            console.error('Service Worker registration failed:', err);
        }
    }
}
