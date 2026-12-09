<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @php
        $bNum = $b ? ($b->booking_number ?: ('Ride ' . ($b->booking_no ?: $b->id))) : ('Ride ' . $payment->booking_id);
        $invNum = 'INV-' . preg_replace('/\s+/', '-', str_replace('#', '', $bNum)) . '-' . date('Y');
        $v = $b ? $b->vehicle : null;
        $vName = $v ? $v->name : ($payment->vehicle_type === 'bike' ? 'Two-Wheeler Rental' : 'Four-Wheeler Rental');
        $vType = strtoupper($payment->vehicle_type ?: ($v ? $v->type : 'CAR'));
        $baseRent = $payment->amount - $payment->deposit_amount - $payment->gst_amount;
    @endphp
    <title>Tax Invoice {{ $invNum }} — RideRent</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @page {
            size: A4 portrait;
            margin: 10mm;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .invoice-card { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; }
        }
    </style>
    <script>
        // Directly open PDF print / save dialog on page load
        window.addEventListener('load', function() {
            setTimeout(function() {
                try {
                    window.print();
                } catch (e) {
                    console.warn('Auto print failed:', e);
                }
            }, 250);
        });
    </script>
</head>
<body class="bg-gray-100 text-[#0B1B3A] p-4 sm:p-8 font-sans antialiased">

    <!-- Top Action Bar -->
    <div class="max-w-3xl mx-auto mb-4 flex items-center justify-between no-print">
        @php
            $isCustomer = request()->is('my-bookings*') || str_contains(request()->headers->get('referer', ''), '5173') || str_contains(request()->headers->get('referer', ''), 'my-bookings');
            $backUrl = $isCustomer ? 'http://localhost:5173/my-bookings' : route('admin.payments.index');
            $backLabel = $isCustomer ? '← Back to My Bookings' : '← Back to Payments';
        @endphp
        <a href="{{ $backUrl }}" class="text-xs font-bold text-gray-600 hover:text-[#0B1B3A] flex items-center gap-1.5">
            {{ $backLabel }}
        </a>
        <button onclick="window.print()" class="bg-[#FFC21A] hover:bg-[#E5AC0F] text-[#0B1B3A] px-5 py-2 rounded-xl text-xs font-black shadow-xs cursor-pointer flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            <span>Print / Save as PDF</span>
        </button>
    </div>

    <!-- Main Invoice Card -->
    <div class="invoice-card max-w-3xl mx-auto bg-white rounded-3xl p-8 sm:p-12 shadow-md border border-gray-200">
        <!-- Header -->
        <div class="flex items-start justify-between border-b border-gray-200 pb-8">
            <div>
                <div class="flex items-baseline">
                    <span class="text-3xl font-black text-[#0B1B3A] tracking-tight">Ride</span>
                    <span class="text-3xl font-black text-[#FFC21A] tracking-tight">Rent</span>
                </div>
                <span class="text-[10px] tracking-widest font-extrabold text-gray-400 uppercase block mt-0.5">
                    Self-Drive &amp; Chauffeur Rentals
                </span>
                <p class="text-xs text-gray-500 mt-3 leading-relaxed">
                    RideRent Mobility Solutions Pvt. Ltd.<br>
                    SG Highway, Ahmedabad, Gujarat 380054<br>
                    GSTIN: <strong>24AAACR1234F1Z5</strong> | Support: +91 97265 79997
                </p>
            </div>
            <div class="text-right">
                <span class="inline-block bg-emerald-50 text-emerald-700 border border-emerald-200 px-3 py-1 rounded-full text-xs font-black uppercase tracking-wider mb-2">
                    {{ strtoupper($payment->status) }}
                </span>
                <h1 class="text-xl font-black text-[#0B1B3A]">TAX INVOICE</h1>
                <p class="text-xs text-gray-500 font-mono mt-1">Invoice: <strong>{{ $invNum }}</strong></p>
                <p class="text-xs text-gray-500 font-mono">Date: <strong>{{ $payment->paid_at ? $payment->paid_at->format('d M Y') : date('d M Y') }}</strong></p>
            </div>
        </div>

        <!-- Bill To & Trip Details -->
        <div class="grid grid-cols-2 gap-8 py-6 border-b border-gray-200 text-xs">
            <div>
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block mb-1.5">Billed To</span>
                <strong class="text-sm font-black text-[#0B1B3A] block">{{ $payment->customer_name ?: ($b ? $b->customer_name : 'Valued Customer') }}</strong>
                <span class="text-gray-600 block mt-0.5">{{ $payment->customer_phone ?: ($b ? $b->customer_phone : '') }}</span>
                <span class="text-gray-600 block">{{ $payment->customer_email ?: ($b ? $b->customer_email : '') }}</span>
            </div>
            <div class="text-right">
                <span class="text-[10px] font-black uppercase text-gray-400 tracking-wider block mb-1.5">Trip Summary</span>
                <strong class="text-sm font-black text-[#0B1B3A] block">{{ $vName }} ({{ $vType }})</strong>
                <span class="text-gray-600 block mt-0.5">Booking Ref: <strong>{{ $bNum }}</strong></span>
                <span class="text-gray-600 block">Route: {{ $b ? $b->pickup_city : 'Ahmedabad' }} → {{ $b ? ($b->drop_city ?: $b->pickup_city) : 'Ahmedabad' }}</span>
                <span class="text-gray-500 font-mono text-[11px] block mt-1">Txn ID: {{ $payment->transaction_id ?: $payment->gateway_payment_id ?: 'MANUAL' }}</span>
            </div>
        </div>

        <!-- Line Items Table -->
        <div class="py-6 border-b border-gray-200">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-[10px] font-black uppercase text-gray-400 border-b border-gray-200 pb-2">
                        <th class="py-2">Description</th>
                        <th class="py-2 text-center">HSN/SAC</th>
                        <th class="py-2 text-center">Duration</th>
                        <th class="py-2 text-right">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 font-medium">
                    <tr>
                        <td class="py-3">
                            <strong class="text-[#0B1B3A] block">{{ $vName }} Rental Charges</strong>
                            <span class="text-[11px] text-gray-400">{{ $b && $b->with_driver ? 'With Professional Chauffeur' : 'Self-Drive Inspected Vehicle' }}</span>
                        </td>
                        <td class="py-3 text-center text-gray-500 font-mono">996601</td>
                        <td class="py-3 text-center text-gray-600">{{ $b ? round(($b->total_hours ?: 24) / 24) : 1 }} Day(s)</td>
                        <td class="py-3 text-right font-black text-[#0B1B3A]">₹{{ number_format($baseRent, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-3">
                            <strong class="text-[#0B1B3A] block">Refundable Security Deposit</strong>
                            <span class="text-[11px] text-gray-400">100% Refundable upon vehicle return check</span>
                        </td>
                        <td class="py-3 text-center text-gray-500 font-mono">N/A</td>
                        <td class="py-3 text-center text-gray-600">—</td>
                        <td class="py-3 text-right font-black text-[#0B1B3A]">₹{{ number_format($payment->deposit_amount, 2) }}</td>
                    </tr>
                    <tr>
                        <td class="py-3">
                            <strong class="text-[#0B1B3A] block">Goods &amp; Services Tax (GST 5%)</strong>
                            <span class="text-[11px] text-gray-400">CGST (2.5%) + SGST (2.5%)</span>
                        </td>
                        <td class="py-3 text-center text-gray-500 font-mono">9966</td>
                        <td class="py-3 text-center text-gray-600">5%</td>
                        <td class="py-3 text-right font-black text-[#0B1B3A]">₹{{ number_format($payment->gst_amount, 2) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Totals Breakdown -->
        <div class="py-6 flex justify-between items-start text-xs border-b border-gray-200">
            <div class="max-w-xs text-gray-500 space-y-1">
                <span class="font-bold text-[#0B1B3A] block">Payment Method: {{ $payment->method ?: 'Online (UPI / Card)' }}</span>
                <p class="text-[11px]">Authorized digital receipt issued by RideRent. Security deposit is returned digitally within 24 hours of vehicle check-in.</p>
            </div>
            <div class="w-64 space-y-2">
                <div class="flex justify-between text-gray-600">
                    <span>Taxable Value:</span>
                    <span class="font-bold text-[#0B1B3A]">₹{{ number_format($baseRent, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>GST (5%):</span>
                    <span class="font-bold text-[#0B1B3A]">₹{{ number_format($payment->gst_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-gray-600">
                    <span>Refundable Deposit:</span>
                    <span class="font-bold text-[#0B1B3A]">₹{{ number_format($payment->deposit_amount, 2) }}</span>
                </div>
                <div class="pt-2 border-t border-gray-200 flex justify-between text-base">
                    <span class="font-black text-[#0B1B3A]">Total Paid:</span>
                    <span class="font-black text-[#FF5E00]">₹{{ number_format($payment->amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Footer Notice -->
        <div class="pt-6 text-center text-[11px] text-gray-400">
            Thank you for choosing RideRent! Drive safe and explore freedom.<br>
            For road assistance or inquiries, reach us 24x7 at <strong>+91 97265 79997</strong> or <strong>support@riderent.com</strong>.
        </div>
    </div>

</body>
</html>
