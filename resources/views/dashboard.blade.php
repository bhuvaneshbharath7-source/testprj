@extends('layouts.app')

@section('title', 'Dashboard Overview')

@section('content')
    <h1 class="text-3xl font-bold mb-6 text-gray-900">Dashboard Overview</h1>

    <!-- Stats Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Clients</p>
                    <p class="text-2xl font-bold text-gray-900" id="stat-clients">0</p>
                </div>
                <div class="p-3 bg-blue-50 rounded-full text-blue-600">
                    <i data-lucide="users"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Debtors</p>
                    <p class="text-2xl font-bold text-gray-900" id="stat-debtors">0</p>
                </div>
                <div class="p-3 bg-red-50 rounded-full text-red-600">
                    <i data-lucide="user-minus"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Cases Resolved</p>
                    <p class="text-2xl font-bold text-gray-900" id="stat-resolved">0</p>
                </div>
                <div class="p-3 bg-green-50 rounded-full text-green-600">
                    <i data-lucide="check-circle"></i>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Revenue</p>
                    <p class="text-2xl font-bold text-gray-900" id="stat-revenue">$0</p>
                </div>
                <div class="p-3 bg-indigo-50 rounded-full text-indigo-600">
                    <i data-lucide="dollar-sign"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Monthly New Clients</h3>
            <canvas id="clientsChart"></canvas>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Revenue Stream</h3>
            <canvas id="revenueChart"></canvas>
        </div>
    </div>

    <!-- Recent Activity & Debtors Status -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Latest Activity</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="p-3 border-b text-sm font-semibold text-gray-600">User</th>
                            <th class="p-3 border-b text-sm font-semibold text-gray-600">Action</th>
                            <th class="p-3 border-b text-sm font-semibold text-gray-600">Time</th>
                        </tr>
                    </thead>
                    <tbody id="activity-table-body" class="text-sm text-gray-700">
                        <!-- Populated by JS -->
                    </tbody>
                </table>
            </div>
        </div>
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
            <h3 class="text-lg font-semibold mb-4 text-gray-800">Debtors by Status</h3>
            <div class="h-64 flex justify-center">
                <canvas id="debtorsChart"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <!-- In Laravel, use @vite('resources/js/dashboard.js') -->
    <script type="module" src="/src/dashboard.js"></script>
@endpush
