<x-app-layout>
    {{-- Menggunakan ikon dari Bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- CDN Chart.js (WAJIB ADA) --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        /* CSS Animasi untuk tampilan buyer */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in-up { animation: fadeInUp 0.8s ease-out forwards; }

        /* CSS BARU untuk gradien di tampilan buyer */
        .bg-radial-gradient {
            background-image: radial-gradient(circle at center, rgba(55, 65, 81, 0.3), #111827);
        }

        /* CLASS KHUSUS TOMBOL BUYER */
        .btn-minimalist {
            display: inline-flex; align-items: center; gap: 0.75rem; padding: 0.75rem 2rem;
            background-color: transparent; border: 2px solid #0ea5e9; color: #0ea5e9;
            font-weight: 700; border-radius: 0.5rem; text-decoration: none;
            transition: all 0.3s ease; transform-origin: center;
        }
        .btn-minimalist:hover {
            background-color: #0ea5e9; color: white; transform: scale(1.05);
        }
        .btn-minimalist svg { width: 1.25rem; height: 1.25rem; }

        /* CSS Seller & Admin (TIDAK BERUBAH) */
        .stat-card {
            background: linear-gradient(145deg, #1e1e1e, #2a2a2a);
            border: 1px solid #333; border-radius: 12px;
            transition: all 0.3s ease; position: relative; overflow: hidden;
        }
        .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0, 0, 0, 0.4); }
        .stat-card .card-body { z-index: 2; position: relative; }
        .stat-card-icon { font-size: 3rem; color: #0d6efd; opacity: 0.8; }
        .action-card {
            display: block; background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1); padding: 1.25rem;
            border-radius: 12px; transition: all 0.3s ease; text-decoration: none;
        }
        .action-card:hover {
            background: rgba(255, 255, 255, 0.1); border-color: rgba(0, 123, 255, 0.5);
            transform: translateY(-3px);
        }
        .action-icon {
            width: 50px; height: 50px; background: rgba(255, 255, 255, 0.1);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin-right: 1rem; font-size: 1.5rem; color: #0d6efd;
        }
    </style>

    <x-slot name="header">
        <h2 class="h4 font-weight-bold">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    {{-- Tampilan untuk Admin --}}
    @if(auth()->user()->role == 'admin')
        <div class="row g-4">
            <div class="col-12">
                <div class="p-5 mb-2 bg-dark border border-secondary rounded-3">
                    <div class="container-fluid py-2 text-white">
                        <h1 class="display-5 fw-bold">Admin Dashboard</h1>
                        <p class="col-md-8 fs-4">Manage users, aircrafts, and site settings.</p>
                    </div>
                </div>
            </div>

            {{-- AREA CHART.JS --}}
            <div class="col-md-8">
                <div class="card stat-card h-100 text-white">
                    <div class="card-header border-secondary bg-transparent">
                        <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>User Registration Statistics</h5>
                    </div>
                    <div class="card-body">
                        <canvas id="salesChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card stat-card h-100 text-white">
                    <div class="card-header border-secondary bg-transparent">
                        <h5 class="mb-0"><i class="bi bi-pie-chart me-2"></i>User Roles</h5>
                    </div>
                    <div class="card-body d-flex align-items-center justify-content-center">
                        <canvas id="rolesChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- SCRIPT CHART JS CONFIG --}}
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // --- 1. Bar Chart Config (Statistik User Baru) ---
                const ctxSales = document.getElementById('salesChart').getContext('2d');
                new Chart(ctxSales, {
                    type: 'bar',
                    data: {
                        labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                        datasets: [{
                            label: 'New Users Registration', // Sesuai data controller
                            data: @json($monthlyCounts),     // Mengambil data Array dari Controller
                            backgroundColor: 'rgba(13, 110, 253, 0.7)',
                            borderColor: 'rgba(13, 110, 253, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { labels: { color: 'white' } }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: { color: 'rgba(255,255,255,0.7)', stepSize: 1 },
                                grid: { color: 'rgba(255,255,255,0.1)' }
                            },
                            x: {
                                ticks: { color: 'rgba(255,255,255,0.7)' },
                                grid: { color: 'rgba(255,255,255,0.1)' }
                            }
                        }
                    }
                });

                // --- 2. Doughnut Chart Config (User Roles) ---
                const ctxRoles = document.getElementById('rolesChart').getContext('2d');
                new Chart(ctxRoles, {
                    type: 'doughnut',
                    data: {
                        labels: ['Admin', 'Seller', 'Buyer'],
                        datasets: [{
                            data: @json($roleData), // Mengambil data Array [Admin, Seller, Buyer]
                            backgroundColor: [
                                '#dc3545', // Merah (Admin)
                                '#0d6efd', // Biru (Seller)
                                '#6c757d'  // Abu (Buyer)
                            ],
                            borderColor: '#2a2a2a',
                            borderWidth: 2
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom', labels: { color: 'white' } }
                        }
                    }
                });
            });
        </script>

    {{-- Tampilan untuk Seller --}}
    @elseif(auth()->user()->role == 'seller')
        <div class="row g-4">
            <div class="col-12">
                <div class="alert alert-dark border-secondary mb-0">
                    Welcome , {{ auth()->user()->name }}
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-airplane-fill stat-card-icon me-4"></i>
                        <div>
                            <h6 class="text-muted mb-1">My Aircrafts</h6>
                            <h3 class="fw-bold mb-0">{{ $myAircraftsCount ?? '0' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card stat-card">
                    <div class="card-body d-flex align-items-center">
                        <i class="bi bi-envelope-paper-fill stat-card-icon me-4"></i>
                        <div>
                            <h6 class="text-muted mb-1">Customer Inquiries</h6>
                            <h3 class="fw-bold mb-0">{{ $myInquiriesCount ?? '0' }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-4">
                <h5 class="mb-3 text-white-50">Quick Actions</h5>
                <div class="row g-3">
                    <div class="col-md-6">
                        <a href="{{ route('aircraft.create') }}" class="action-card">
                            <div class="d-flex align-items-center">
                                <div class="action-icon"><i class="bi bi-plus-lg"></i></div>
                                <div>
                                    <h6 class="mb-0 text-white">Add New Aircraft</h6>
                                    <p class="mb-0 text-white-50 small">List a new plane for sale.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div class="col-md-6">
                         <a href="{{ route('inquiries.index') }}" class="action-card">
                            <div class="d-flex align-items-center">
                                <div class="action-icon"><i class="bi bi-envelope-paper"></i></div>
                                <div>
                                    <h6 class="mb-0 text-white">View Inquiries</h6>
                                    <p class="mb-0 text-white-50 small">Check messages from potential buyers.</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

    {{-- Tampilan Buyer --}}
    @else
        <div class="relative min-h-[75vh] flex items-center justify-center p-4">
            <div class="absolute inset-0 bg-gray-900 -z-10">
                <div class="absolute inset-0 bg-radial-gradient"></div>
            </div>
            <div class="w-full max-w-5xl text-center bg-gray-800/50 backdrop-blur-sm border border-gray-700 rounded-2xl shadow-2xl p-12 md:p-16 animate-fade-in-up">
                <h1 class="text-3xl md:text-5xl font-light text-gray-200 tracking-wider">
                    Welcome back, <span class="font-semibold text-sky-400">{{ auth()->user()->name }}</span>
                </h1>
                <p class="mt-4 text-lg text-gray-400">Your next journey awaits. Ready for takeoff?</p>
                <div class="mt-10">
                    <a href="{{ route('catalog.index') }}" class="btn-minimalist">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                        </svg>
                        <span>Browse The Catalog</span>
                    </a>
                </div>
            </div>
        </div>
    @endif
</x-app-layout>
