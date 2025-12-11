@extends('layouts.app')

@section('title', 'Invoices & Quotations')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Invoices & Quotations</h1>
        <div class="flex gap-3">
            <button onclick="document.getElementById('quoteModal').classList.remove('hidden')" class="bg-white border border-gray-300 text-gray-700 px-4 py-2 rounded-lg flex items-center gap-2 hover:bg-gray-50 transition">
                <i data-lucide="file-plus"></i> New Quote
            </button>
            <button onclick="document.getElementById('invoiceModal').classList.remove('hidden')" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg flex items-center gap-2 transition">
                <i data-lucide="plus"></i> New Invoice
            </button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <!-- Search and Filter -->
        <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1 max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400"></i>
                <input type="text" id="searchInput" placeholder="Search invoices..." class="border rounded-lg pl-10 pr-4 py-2 w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <select id="statusFilter" class="border rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white">
                <option value="">All Statuses</option>
                <option value="Paid">Paid</option>
                <option value="Pending">Pending</option>
                <option value="Overdue">Overdue</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="p-4 text-sm font-semibold text-gray-600">Invoice #</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Client</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Date</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Due Date</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Amount</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Status</th>
                        <th class="p-4 text-sm font-semibold text-gray-600">Actions</th>
                    </tr>
                </thead>
                <tbody id="invoices-table-body" class="divide-y divide-gray-100 text-sm">
                    <!-- JS Populated -->
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        <div class="p-4 border-t border-gray-100 flex justify-between items-center">
            <span class="text-sm text-gray-500">
                Showing <span id="showing-range" class="font-medium">0-0</span> of <span id="total-count" class="font-medium">0</span> results
            </span>
            <div class="flex gap-2">
                <button id="prevPage" class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Previous</button>
                <button id="nextPage" class="px-3 py-1 border rounded hover:bg-gray-50 disabled:opacity-50 disabled:cursor-not-allowed">Next</button>
            </div>
        </div>
    </div>

    <!-- Invoice Modal -->
    <div id="invoiceModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Create New Invoice</h3>
                <button onclick="document.getElementById('invoiceModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700"><i data-lucide="x"></i></button>
            </div>
            <form id="invoiceForm" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Client</label>
                        <select id="invClient" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select Client...</option>
                            <option value="Acme Corp">Acme Corp</option>
                            <option value="Wayne Enterprises">Wayne Enterprises</option>
                            <option value="Stark Industries">Stark Industries</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Due Date</label>
                        <input type="date" id="invDueDate" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Items</label>
                    <div class="border rounded-lg p-4 bg-gray-50 space-y-3">
                        <div id="invoiceItemsContainer" class="space-y-2">
                            <!-- Initial Item Row -->
                            <div class="grid grid-cols-12 gap-2 item-row">
                                <div class="col-span-6"><input type="text" placeholder="Description" class="w-full border rounded px-2 py-1 item-desc"></div>
                                <div class="col-span-2"><input type="number" placeholder="Qty" class="w-full border rounded px-2 py-1 item-qty" value="1"></div>
                                <div class="col-span-3"><input type="number" placeholder="Price" class="w-full border rounded px-2 py-1 item-price"></div>
                                <div class="col-span-1 flex items-center justify-center"><button type="button" class="text-red-500 hover:text-red-700 btn-remove-item"><i data-lucide="trash-2" class="w-4 h-4"></i></button></div>
                            </div>
                        </div>
                        <button type="button" id="btnAddItem" class="text-sm text-blue-600 font-medium hover:text-blue-800 flex items-center gap-1">
                            <i data-lucide="plus-circle" class="w-4 h-4"></i> Add Item
                        </button>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6 pt-4 border-t">
                    <button type="button" onclick="document.getElementById('invoiceModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="button" id="btnGenerateInvoice" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Generate Invoice</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quote Modal -->
    <div id="quoteModal" class="fixed inset-0 bg-black bg-opacity-50 hidden flex items-center justify-center z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl p-6">
            <div class="flex justify-between items-center mb-6">
                <h3 class="text-xl font-bold">Create New Quotation</h3>
                <button onclick="document.getElementById('quoteModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700"><i data-lucide="x"></i></button>
            </div>
            <form id="quoteForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Client Name</label>
                    <input type="text" id="quoteClient" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Project Details</label>
                    <textarea id="quoteDetails" rows="3" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Estimated Amount</label>
                    <input type="number" id="quoteAmount" class="mt-1 block w-full border rounded-lg px-3 py-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="document.getElementById('quoteModal').classList.add('hidden')" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</button>
                    <button type="button" id="btnCreateQuote" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Create Quote</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script type="module" src="/src/invoices.js"></script>
@endpush
