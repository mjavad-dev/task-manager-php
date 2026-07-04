<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>مدیریت کارها</title>
    <link rel="manifest" href="manifest.json">
    <meta name="theme-color" content="#3B82F6">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <!-- Auth Section -->
    <div id="auth-section" class="hidden min-h-screen flex items-center justify-center px-4">
        <div class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md">
            <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">مدیریت کارها</h1>

            <!-- Tabs -->
            <div class="flex mb-6 border-b">
                <button onclick="showTab('login')" id="tab-login"
                    class="flex-1 py-2 text-center font-semibold text-blue-600 border-b-2 border-blue-600">
                    ورود
                </button>
                <button onclick="showTab('register')" id="tab-register"
                    class="flex-1 py-2 text-center font-semibold text-gray-400">
                    ثبت‌نام
                </button>
            </div>

            <!-- Login Form -->
            <form id="login-form" onsubmit="handleLogin(event)">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">ایمیل</label>
                    <input type="email" id="login-email" required autocomplete="email"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="example@email.com">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">رمز عبور</label>
                    <input type="password" id="login-password" required autocomplete="current-password"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="حداقل ۶ کاراکتر">
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    ورود
                </button>
            </form>

            <!-- Register Form -->
            <form id="register-form" class="hidden" onsubmit="handleRegister(event)">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">نام</label>
                    <input type="text" id="reg-name" required autocomplete="name"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="نام شما">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">ایمیل</label>
                    <input type="email" id="reg-email" required autocomplete="email"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="example@email.com">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">رمز عبور</label>
                    <input type="password" id="reg-password" required autocomplete="new-password"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="حداقل ۶ کاراکتر">
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                    ثبت‌نام
                </button>
            </form>

            <div id="auth-message" class="mt-4 text-center text-sm hidden"></div>
        </div>
    </div>

    <!-- App Section -->
    <div id="app-section" class="hidden">
        <!-- Header -->
        <header class="bg-blue-600 text-white shadow-md">
            <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-between">
                <h1 class="text-xl font-bold">مدیریت کارها</h1>
                <div class="flex items-center gap-3">
                    <span id="user-name" class="text-sm opacity-90"></span>
                    <button onclick="handleLogout()"
                        class="text-sm bg-white text-blue-600 px-3 py-1 rounded-lg font-semibold hover:bg-gray-100 transition">
                        خروج
                    </button>
                </div>
            </div>
        </header>

        <main class="max-w-2xl mx-auto px-4 py-6">
            <!-- Add Task -->
            <div class="bg-white rounded-xl shadow p-4 mb-6">
                <h2 class="text-lg font-semibold mb-3">افزودن کار جدید</h2>
                <form onsubmit="handleAddTask(event)" class="flex flex-col gap-3">
                    <input type="text" id="task-title" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400"
                        placeholder="عنوان کار...">
                    <div class="flex gap-3">
                        <select id="task-category"
                            class="flex-1 border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                            <option value="personal">شخصی</option>
                            <option value="work">کاری</option>
                            <option value="shopping">خرید</option>
                        </select>
                        <button type="submit"
                            class="bg-blue-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                            افزودن
                        </button>
                    </div>
                </form>
            </div>

            <!-- Filter Buttons -->
            <div class="flex gap-2 mb-4 flex-wrap">
                <button onclick="setFilter('all')" id="filter-all"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-blue-600 text-white">همه</button>
                <button onclick="setFilter('personal')" id="filter-personal"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow">شخصی</button>
                <button onclick="setFilter('work')" id="filter-work"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow">کاری</button>
                <button onclick="setFilter('shopping')" id="filter-shopping"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow">خرید</button>
                <button onclick="setFilter('pending')" id="filter-pending"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow">در انتظار</button>
                <button onclick="setFilter('done')" id="filter-done"
                    class="px-4 py-1.5 rounded-full text-sm font-semibold bg-white text-gray-600 shadow">انجام‌شده</button>
            </div>

            <!-- Tasks List -->
            <div id="tasks-container" class="flex flex-col gap-3">
                <p class="text-gray-400 text-center py-8">در حال بارگذاری...</p>
            </div>
        </main>
    </div>

    <!-- Edit Modal -->
    <div id="edit-modal"
        class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 px-4">
        <div class="bg-white rounded-xl shadow-lg p-6 w-full max-w-md">
            <h3 class="text-lg font-semibold mb-4">ویرایش کار</h3>
            <form onsubmit="handleEditSave(event)">
                <input type="hidden" id="edit-task-id">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">عنوان</label>
                    <input type="text" id="edit-task-title" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">دسته‌بندی</label>
                    <select id="edit-task-category"
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400">
                        <option value="personal">شخصی</option>
                        <option value="work">کاری</option>
                        <option value="shopping">خرید</option>
                    </select>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white py-2 rounded-lg font-semibold hover:bg-blue-700 transition">
                        ذخیره
                    </button>
                    <button type="button" onclick="closeEditModal()"
                        class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-lg font-semibold hover:bg-gray-300 transition">
                        انصراف
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="js/app.js"></script>
</body>
</html>
