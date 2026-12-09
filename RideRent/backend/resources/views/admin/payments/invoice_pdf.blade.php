<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    @php
        $bNum = $b ? ($b->booking_number ?: ('Ride ' . ($b->booking_no ?: $b->id))) : ('Ride ' . $payment->booking_id);
        $invNum = 'INV-' . preg_replace('/\s+/', '-', str_replace('#', '', $bNum)) . '-' . date('Y');
        $v = $b ? $b->vehicle : null;
        $vName = $v ? $v->name : ($payment->vehicle_type === 'bike' ? 'Two-Wheeler Rental' : 'Four-Wheeler Rental');
        $vType = strtoupper($payment->vehicle_type ?: ($v ? $v->type : 'CAR'));
        $deposit = (float)($payment->deposit_amount ?: ($b && $b->security_deposit ? $b->security_deposit : 1000));
        $total = (float)(($b && ($b->total_price ?: $b->total_amount)) ? ($b->total_price ?: $b->total_amount) : ($payment->amount ?: 2600));
        $gst = (float)(($b && $b->gst_amount) ? $b->gst_amount : ($payment->gst_amount ?: round($total * 0.05, 2)));
        $baseRent = max(0, $total - $deposit - $gst);
        $paidDate = $payment->paid_at ? $payment->paid_at->format('d/m/Y') : date('d/m/Y');
        $txnId = $payment->transaction_id ?: ($payment->gateway_payment_id ?: 'TXN_' . strtoupper(substr(md5($payment->id . time()), 0, 10)));
        $pLoc = $b ? ($b->pickup_location ?: ($b->pickup_city ?: 'Ahmedabad')) : 'Ahmedabad';
        $dLoc = $b ? ($b->drop_location ?: ($b->drop_city ?: $pLoc)) : 'Surat';
        $route = $pLoc . ' to ' . $dLoc;
        $pickupDate = $b && $b->pickup_date ? $b->pickup_date : ($b && $b->pickup_datetime ? $b->pickup_datetime->format('d/m/Y') : '18/11/2026');
        $returnDate = $b && $b->return_date ? $b->return_date : ($b && $b->drop_date ? $b->drop_date : ($b && $b->dropoff_datetime ? $b->dropoff_datetime->format('d/m/Y') : '19/11/2026'));
        $days = $b && $b->rental_days ? (int)$b->rental_days : ($b && $b->total_hours ? max(1, round($b->total_hours / 24)) : 1);
        $custName = ($b && $b->customer_name) ? $b->customer_name : ($payment->customer_name ?: 'Customer');
        $custPhone = ($b && $b->customer_phone) ? $b->customer_phone : ($payment->customer_phone ?: 'N/A');
        $custEmail = ($b && $b->customer_email) ? $b->customer_email : ($payment->customer_email ?: 'N/A');
        $payMethod = ($b && $b->payment_method) ? strtoupper($b->payment_method) : strtoupper($payment->method ?: 'UPI');
    @endphp
    <title>{{ $invNum }}</title>
    <style>
        @page {
            margin: 15mm 15mm 15mm 15mm;
            size: a4 portrait;
        }
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            color: #0b1b3a;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }
        .invoice-box {
            border: 1.5px solid #0b1b3a;
            padding: 18px;
            background: #ffffff;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: top;
        }
        .company-title {
            font-size: 24px;
            font-weight: bold;
            color: #0b1b3a;
            letter-spacing: -0.5px;
        }
        .company-title span {
            color: #ff9800;
        }
        .badge {
            background-color: #ecfdf5;
            color: #059669;
            border: 1px solid #a7f3d0;
            padding: 3px 8px;
            font-size: 9px;
            font-weight: bold;
            display: inline-block;
            border-radius: 3px;
            text-transform: uppercase;
        }
        .section-header {
            background-color: #f1f5f9;
            color: #0b1b3a;
            font-size: 11px;
            font-weight: bold;
            padding: 6px 10px;
            border-top: 1px solid #cbd5e1;
            border-bottom: 1px solid #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .meta-table td {
            padding: 5px 8px;
            font-size: 11px;
            vertical-align: top;
            border-bottom: 1px solid #e2e8f0;
        }
        .items-table {
            margin-top: 12px;
            border: 1px solid #cbd5e1;
        }
        .items-table th {
            background-color: #0b1b3a;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 7px 8px;
            text-align: left;
        }
        .items-table td {
            padding: 8px 8px;
            font-size: 10.5px;
            border-bottom: 1px solid #e2e8f0;
        }
        .totals-table td {
            padding: 4px 8px;
            font-size: 11px;
        }
        .grand-total {
            background-color: #f8fafc;
            border-top: 2px solid #0b1b3a;
            border-bottom: 2px solid #0b1b3a;
            font-size: 13px;
            font-weight: bold;
        }
        .footer-note {
            margin-top: 18px;
            border-top: 1px dashed #94a3b8;
            padding-top: 8px;
            font-size: 9px;
            color: #64748b;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <!-- Top Header -->
        <table class="header-table" style="margin-bottom: 12px;">
            <tr>
                <td style="width: 58%;">
                    <div class="company-title">Ride<span>Rent</span></div>
                    <div style="font-size: 9px; font-weight: bold; color: #64748b; text-transform: uppercase; letter-spacing: 1px; margin-top: 2px;">
                        Mobility Solutions Private Limited
                    </div>
                    <div style="font-size: 10px; color: #475569; margin-top: 5px; line-height: 1.3;">
                        SG Highway Hub, Near Iscon Cross Road, Ahmedabad, Gujarat - 380054<br>
                        <strong>GSTIN:</strong> 24AAACR1234F1Z5 &nbsp;|&nbsp; <strong>PAN:</strong> AAACR1234F<br>
                        <strong>Phone:</strong> +91 97265 79997 &nbsp;|&nbsp; <strong>Email:</strong> billing@riderent.com
                    </div>
                </td>
                <td style="width: 42%; text-align: right;">
                    <div style="font-size: 16px; font-weight: bold; color: #0b1b3a; text-transform: uppercase; letter-spacing: 0.5px;">
                        TAX INVOICE
                    </div>
                    <div style="font-size: 9px; color: #64748b; text-transform: uppercase; margin-top: 1px;">
                        (Original for Recipient)
                    </div>
                    <div style="margin-top: 6px;">
                        <span class="badge">{{ strtoupper($payment->status) }}</span>
                    </div>
                    <div style="margin-top: 6px; font-size: 11px;">
                        <strong>Invoice No:</strong> {{ $invNum }}<br>
                        <strong>Invoice Date:</strong> {{ $paidDate }}<br>
                        <strong>Booking ID:</strong> {{ $bNum }}
                    </div>
                </td>
            </tr>
        </table>

        <!-- Billed To & Booking Trip Details -->
        <table style="width: 100%; border: 1px solid #cbd5e1; margin-bottom: 12px;">
            <tr style="background-color: #f8fafc;">
                <td style="width: 50%; padding: 6px 10px; font-weight: bold; font-size: 10.5px; border-right: 1px solid #cbd5e1; text-transform: uppercase; color: #475569;">
                    Customer Details (Billed To)
                </td>
                <td style="width: 50%; padding: 6px 10px; font-weight: bold; font-size: 10.5px; text-transform: uppercase; color: #475569;">
                    Trip &amp; Vehicle Summary
                </td>
            </tr>
            <tr>
                <td style="padding: 8px 10px; border-right: 1px solid #cbd5e1; vertical-align: top; font-size: 11px;">
                    <strong style="font-size: 12px; color: #0b1b3a;">{{ $custName }}</strong><br>
                    <span><strong>Mobile:</strong> {{ $custPhone }}</span><br>
                    <span><strong>Email:</strong> {{ $custEmail }}</span><br>
                    <span><strong>State:</strong> Gujarat (Code: 24)</span>
                </td>
                <td style="padding: 8px 10px; vertical-align: top; font-size: 11px;">
                    <strong style="font-size: 12px; color: #0b1b3a;">{{ $vName }}</strong> &nbsp;({{ $vType }})<br>
                    <span><strong>Route:</strong> {{ $route }}</span><br>
                    <span><strong>Dates:</strong> {{ $pickupDate }} to {{ $returnDate }} ({{ $days }} Day{{ $days > 1 ? 's' : '' }})</span><br>
                    <span><strong>Option:</strong> {{ $b && $b->with_driver ? 'With Chauffeur' : 'Self-Drive Rental' }}</span>
                </td>
            </tr>
        </table>

        <!-- Itemized Table -->
        <table class="items-table">
            <thead>
                <tr>
                    <th style="width: 5%; text-align: center;">#</th>
                    <th style="width: 47%;">Description of Service</th>
                    <th style="width: 15%; text-align: center;">SAC Code</th>
                    <th style="width: 13%; text-align: center;">Duration</th>
                    <th style="width: 20%; text-align: right;">Amount (INR)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td style="text-align: center; color: #64748b;">1</td>
                    <td>
                        <strong>{{ $vName }} Rental Charges</strong><br>
                        <span style="font-size: 9.5px; color: #64748b;">Base fare for {{ $days }} day(s) sanitized vehicle rental</span>
                    </td>
                    <td style="text-align: center; font-family: monospace;">996601</td>
                    <td style="text-align: center;">{{ $days }} Day(s)</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($baseRent, 2) }}</td>
                </tr>
                <tr>
                    <td style="text-align: center; color: #64748b;">2</td>
                    <td>
                        <strong>Refundable Security Deposit</strong><br>
                        <span style="font-size: 9.5px; color: #64748b;">100% refundable upon vehicle check-in verification</span>
                    </td>
                    <td style="text-align: center; font-family: monospace;">N/A</td>
                    <td style="text-align: center;">—</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($deposit, 2) }}</td>
                </tr>
                <tr>
                    <td style="text-align: center; color: #64748b;">3</td>
                    <td>
                        <strong>Goods &amp; Services Tax (GST 5%)</strong><br>
                        <span style="font-size: 9.5px; color: #64748b;">CGST (2.5%) + SGST (2.5%) as per GST rules</span>
                    </td>
                    <td style="text-align: center; font-family: monospace;">9966</td>
                    <td style="text-align: center;">5%</td>
                    <td style="text-align: right; font-weight: bold;">{{ number_format($gst, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Totals & Payment Details Table -->
        <table style="width: 100%; margin-top: 10px;">
            <tr>
                <td style="width: 55%; vertical-align: top; padding-right: 15px;">
                    <table style="border: 1px solid #cbd5e1; width: 100%;">
                        <tr style="background-color: #f8fafc;">
                            <td style="padding: 6px 8px; font-weight: bold; font-size: 10px; text-transform: uppercase; color: #475569;">
                                Payment Transaction Details
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 8px; font-size: 10.5px;">
                                <strong>Payment Method:</strong> {{ $payMethod }}<br>
                                <strong>Transaction ID:</strong> <span style="font-family: monospace;">{{ $txnId }}</span><br>
                                <strong>Payment Status:</strong> <span style="color: #059669; font-weight: bold;">PAID &amp; CONFIRMED</span><br>
                                <strong>Paid At:</strong> {{ $payment->paid_at ? $payment->paid_at->format('d/m/Y h:i A') : date('d/m/Y h:i A') }}
                            </td>
                        </tr>
                    </table>

                    <div style="margin-top: 8px; font-size: 9.5px; color: #64748b; line-height: 1.3;">
                        <strong>Bank Deposit Details (For Refunds):</strong><br>
                        Bank: HDFC Bank | A/C: 50200012345678 | IFSC: HDFC0000123<br>
                        Security deposit refund will be processed within 24 hours of successful vehicle inspection.
                    </div>
                </td>
                <td style="width: 45%; vertical-align: top;">
                    <table class="totals-table" style="width: 100%; border: 1px solid #cbd5e1;">
                        <tr>
                            <td style="color: #475569;">Taxable Amount:</td>
                            <td style="text-align: right; font-weight: bold;">{{ number_format($baseRent, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="color: #475569;">CGST (2.5%):</td>
                            <td style="text-align: right;">{{ number_format($gst / 2, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="color: #475569;">SGST (2.5%):</td>
                            <td style="text-align: right;">{{ number_format($gst / 2, 2) }}</td>
                        </tr>
                        <tr>
                            <td style="color: #475569;">Refundable Deposit:</td>
                            <td style="text-align: right; font-weight: bold;">{{ number_format($deposit, 2) }}</td>
                        </tr>
                        <tr class="grand-total">
                            <td style="padding: 8px 8px; color: #0b1b3a;">Grand Total:</td>
                            <td style="padding: 8px 8px; text-align: right; color: #ff5e00;">{{ number_format($total, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        <!-- Signatures & Authorization -->
        <table style="width: 100%; margin-top: 15px;">
            <tr>
                <td style="width: 60%; vertical-align: bottom; font-size: 9.5px; color: #64748b;">
                    <strong>Terms &amp; Conditions:</strong><br>
                    1. Renter must carry original Driving Licence and Aadhar Card at the time of pickup.<br>
                    2. Fuel policy: Same to Same. Excess km charges applicable as per booking slab.<br>
                    3. This is a computer-generated tax invoice and requires no physical signature.
                </td>
                <td style="width: 40%; text-align: right; vertical-align: bottom;">
                    <div style="font-size: 11px; font-weight: bold; color: #0b1b3a; margin-bottom: 25px;">
                        For RideRent Mobility Solutions Pvt. Ltd.
                    </div>
                    <div style="border-top: 1px solid #0b1b3a; width: 170px; margin-left: auto; text-align: center; padding-top: 3px; font-size: 9.5px; color: #475569; font-weight: bold;">
                        Authorized Signatory
                    </div>
                </td>
            </tr>
        </table>

        <!-- Bottom Footer -->
        <div class="footer-note">
            Thank you for choosing RideRent! Drive safe and explore freedom.<br>
            24x7 Roadside Assistance &amp; Support: +91 97265 79997 &nbsp;|&nbsp; help@riderent.com &nbsp;|&nbsp; www.riderent.com
        </div>
    </div>
</body>
</html>
