<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Pro - {{ Auth::user()->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            transition: all 0.3s ease;
        }
        .sidebar-link {
            transition: all 0.3s ease;
        }
        .sidebar-link:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transform: translateX(5px);
        }
        .card-stats {
            transition: all 0.3s ease;
        }
        .card-stats:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        .table-row:hover {
            background-color: #f9fafb;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-out;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="sidebar fixed md:relative w-64 bg-gradient-to-b from-indigo-900 to-purple-900 text-white h-full z-20 transform -translate-x-full md:translate-x-0 transition-transform duration-300 ease-in-out" id="sidebar">
            <div class="p-6">
                <div class="flex items-center space-x-3 mb-8">
                    <div class="w-10 h-10 bg-white/20 rounded-lg flex items-center justify-center">
                        <i class="fas fa-chart-line text-xl"></i>
                    </div>
                    <h1 class="text-xl font-bold">Dashboard Pro</h1>
                </div>
                
                <nav class="space-y-2">
                    <a href="#" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg bg-white/10">
                        <i class="fas fa-tachometer-alt w-5"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <i class="fas fa-users w-5"></i>
                        <span>Users</span>
                    </a>
                    <a href="#" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <i class="fas fa-chart-bar w-5"></i>
                        <span>Analytics</span>
                    </a>
                    <a href="#" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-white/10 transition">
                        <i class="fas fa-cog w-5"></i>
                        <span>Settings</span>
                    </a>
                </nav>
            </div>
            
            <div class="absolute bottom-0 left-0 right-0 p-6">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-red-500/20 transition w-full">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white shadow-sm sticky top-0 z-10">
                <div class="px-4 md:px-6 py-4 flex justify-between items-center">
                    <button id="sidebarToggle" class="md:hidden text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    
                    <div class="flex items-center space-x-4 ml-auto">
                        <div class="relative">
                            <i class="fas fa-bell text-gray-500 cursor-pointer hover:text-gray-700"></i>
                            <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full"></span>
                        </div>
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full flex items-center justify-center text-white font-semibold">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="hidden md:block">
                                <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->name }}</p>
                                <p class="text-xs text-gray-500">{{ Auth::user()->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content -->
            <div class="p-4 md:p-6 fade-in">
                <!-- Welcome Banner -->
                <div class="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl p-6 mb-8 text-white">
                    <div class="flex justify-between items-center">
                        <div>
                            <h2 class="text-2xl font-bold mb-2">Selamat datang, {{ Auth::user()->name }}! 👋</h2>
                            <p class="text-indigo-100">Berikut adalah ringkasan performa Anda hari ini.</p>
                        </div>
                        <div class="hidden md:block">
                            <i class="fas fa-chart-line text-5xl text-white/20"></i>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <div class="bg-white rounded-xl p-6 shadow-sm card-stats">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-dollar-sign text-blue-600 text-xl"></i>
                            </div>
                            <span class="text-green-500 text-sm bg-green-50 px-2 py-1 rounded">+12.5%</span>
                        </div>
                        <h3 class="text-gray-500 text-sm">Total Pendapatan</h3>
                        <p class="text-2xl font-bold text-gray-800">Rp 12.5M</p>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm card-stats">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-users text-purple-600 text-xl"></i>
                            </div>
                            <span class="text-green-500 text-sm bg-green-50 px-2 py-1 rounded">+8.2%</span>
                        </div>
                        <h3 class="text-gray-500 text-sm">Total Pengguna</h3>
                        <p class="text-2xl font-bold text-gray-800">1,234</p>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm card-stats">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-green-600 text-xl"></i>
                            </div>
                            <span class="text-green-500 text-sm bg-green-50 px-2 py-1 rounded">+23.1%</span>
                        </div>
                        <h3 class="text-gray-500 text-sm">Total Transaksi</h3>
                        <p class="text-2xl font-bold text-gray-800">8,942</p>
                    </div>

                    <div class="bg-white rounded-xl p-6 shadow-sm card-stats">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <i class="fas fa-eye text-orange-600 text-xl"></i>
                            </div>
                            <span class="text-red-500 text-sm bg-red-50 px-2 py-1 rounded">-5.3%</span>
                        </div>
                        <h3 class="text-gray-500 text-sm">Pengunjung</h3>
                        <p class="text-2xl font-bold text-gray-800">45.2K</p>
                    </div>
                </div>

                <!-- Charts & Tables -->
                <div class="grid lg:grid-cols-2 gap-6 mb-8">
                    <!-- Chart -->
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Pengunjung</h3>
                        <canvas id="visitorChart" height="200"></canvas>
                    </div>

                    <!-- Recent Activities -->
                    <div class="bg-white rounded-xl p-6 shadow-sm">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terbaru</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user-plus text-blue-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">User baru mendaftar</p>
                                    <p class="text-xs text-gray-500">2 menit yang lalu</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-chart-line text-green-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Laporan bulanan dihasilkan</p>
                                    <p class="text-xs text-gray-500">1 jam yang lalu</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                                    <i class="fas fa-database text-purple-600"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Backup database selesai</p>
                                    <p class="text-xs text-gray-500">3 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Data Table -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800">Data Pengguna Terbaru</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <tr class="table-row">
                                    <td class="px-6 py-4 text-sm text-gray-800">John Doe</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">john@example.com</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">Admin</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Active</span></td>
                                </tr>
                                <tr class="table-row">
                                    <td class="px-6 py-4 text-sm text-gray-800">Jane Smith</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">jane@example.com</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">User</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Active</span></td>
                                </tr>
                                <tr class="table-row">
                                    <td class="px-6 py-4 text-sm text-gray-800">Mike Johnson</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">mike@example.com</td>
                                    <td class="px-6 py-4 text-sm text-gray-600">User</td>
                                    <td class="px-6 py-4"><span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-700 rounded-full">Pending</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            const sidebar = document.getElementById('sidebar');
            sidebar.classList.toggle('-translate-x-full');
        });

        // Chart.js
        const ctx = document.getElementById('visitorChart')?.getContext('2d');
        if (ctx) {
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                    datasets: [{
                        label: 'Pengunjung',
                        data: [1200, 1900, 1500, 2100, 2800, 3200],
                        borderColor: '#667eea',
                        backgroundColor: 'rgba(102, 126, 234, 0.1)',
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const toggleBtn = document.getElementById('sidebarToggle');
            if (window.innerWidth < 768 && sidebar && !sidebar.contains(e.target) && !toggleBtn?.contains(e.target)) {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>
</body>
</html>