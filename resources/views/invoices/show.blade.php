<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ $id ?? 'INV-001' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @media print {
            body { background: white; }
            .no-print { display: none; }
            .print-container { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body class="bg-gray-100 py-10 print:py-0">

    <div class="max-w-3xl mx-auto bg-white p-10 rounded-xl shadow-lg print-container print:w-full print:max-w-none">
        <!-- Header -->
        <div class="flex justify-between items-start mb-8">
            <div>
                <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold text-xl mb-2">L</div>
                <h1 class="text-2xl font-bold text-gray-900">LaraAdmin Inc.</h1>
                <p class="text-gray-500 text-sm mt-1">123 Business Street<br>New York, NY 10001<br>support@laraadmin.com</p>
            </div>
            <div class="text-right">
                <h2 class="text-3xl font-bold text-gray-200 uppercase tracking-wide mb-2">Invoice</h2>
                <p class="text-gray-600 font-medium">#{{ $id ?? 'INV-2024-001' }}</p>
                <p class="text-gray-500 text-sm">Date: {{ date('M d, Y') }}</p>
            </div>
        </div>

        <!-- Client Info -->
        <div class="border-t border-b border-gray-100 py-6 mb-8">
            <p class="text-gray-500 text-sm uppercase tracking-wider mb-2">Bill To</p>
            <h3 class="text-lg font-bold text-gray-900">Acme Corporation</h3>
            <p class="text-gray-600">Attn: John Doe</p>
            <p class="text-gray-600">456 Corporate Blvd, Suite 500</p>
            <p class="text-gray-600">San Francisco, CA 94105</p>
        </div>

        <!-- Items -->
        <table class="w-full mb-8">
            <thead>
                <tr class="bg-gray-50 text-left">
                    <th class="p-3 text-sm font-semibold text-gray-600">Description</th>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-right">Hours</th>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-right">Rate</th>
                    <th class="p-3 text-sm font-semibold text-gray-600 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-sm">
                <tr>
                    <td class="p-3 text-gray-800">Legal Consultation Services</td>
                    <td class="p-3 text-right text-gray-600">5.0</td>
                    <td class="p-3 text-right text-gray-600">$200.00</td>
                    <td class="p-3 text-right font-medium text-gray-900">$1,000.00</td>
                </tr>
                <tr>
                    <td class="p-3 text-gray-800">Document Preparation</td>
                    <td class="p-3 text-right text-gray-600">2.5</td>
                    <td class="p-3 text-right text-gray-600">$150.00</td>
                    <td class="p-3 text-right font-medium text-gray-900">$375.00</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals -->
        <div class="flex justify-end mb-12">
            <div class="w-64 space-y-2">
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Subtotal</span>
                    <span>$1,375.00</span>
                </div>
                <div class="flex justify-between text-sm text-gray-600">
                    <span>Tax (10%)</span>
                    <span>$137.50</span>
                </div>
                <div class="flex justify-between text-lg font-bold text-gray-900 border-t border-gray-200 pt-2 mt-2">
                    <span>Total</span>
                    <span>$1,512.50</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center text-gray-500 text-sm pt-8 border-t border-gray-100">
            <p>Thank you for your business!</p>
            <p class="mt-1">Please make checks payable to LaraAdmin Inc.</p>
        </div>
    </div>

    <!-- Print Button (Hidden in Print) -->
    <div class="fixed bottom-8 right-8 no-print">
        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white p-4 rounded-full shadow-lg transition flex items-center gap-2">
            <i data-lucide="printer"></i> Print Invoice
        </button>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
