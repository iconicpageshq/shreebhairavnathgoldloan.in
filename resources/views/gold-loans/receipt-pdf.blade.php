<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Gold Loan Receipt - {{ $goldLoan->loan_account_number }}</title>
    <style>
        body {
            /* Prefer fonts that include the Indian Rupee glyph */
            font-family: 'DejaVu Sans', 'Noto Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #1A3D64;
            padding-bottom: 20px;
        }
        .header h1 {
            color: #1A3D64;
            margin: 0;
            font-size: 28px;
        }
        .header p {
            margin: 5px 0;
            color: #666;
        }
        .loan-number {
            background: #1A3D64;
            padding: 10px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 20px 0;
            border-radius: 5px;
            color: #ffffff;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            background: #1A3D64;
            color: white;
            padding: 8px 12px;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 14px;
        }
        /* Helper class to mimic Tailwind-like bg color for PDF (Tailwind classes are not available here) */
        .section-title-dark {
            background: #1A3D64 !important;
            color: #ffffff !important;
        }
        .details-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .details-row {
            display: table-row;
        }
        .details-label {
            display: table-cell;
            padding: 5px 10px;
            width: 40%;
            color: #666;
        }
        .details-value {
            display: table-cell;
            padding: 5px 10px;
            font-weight: bold;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        table th {
            background: #f3f4f6;
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        table td {
            padding: 8px;
            border: 1px solid #ddd;
            font-size: 11px;
        }
        .amount-box {
            background: #dcfce7;
            border: 2px solid #16a34a;
            padding: 15px;
            text-align: center;
            margin: 20px 0;
        }
        .amount-box .label {
            font-size: 12px;
            color: #666;
        }
        .amount-box .amount {
            font-size: 24px;
            font-weight: bold;
            color: #16a34a;
        }
        .terms {
            background: #f9fafb;
            padding: 15px;
            border-left: 4px solid #1A3D64;
            font-size: 10px;
            line-height: 1.8;
        }
        .signature-section {
            margin-top: 50px;
            display: table;
            width: 100%;
        }
        .signature-box {
            display: table-cell;
            width: 50%;
            padding: 20px;
        }
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
        .footer {
            text-align: center;
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #1A3D64;
            font-size: 10px;
            color: #666;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header" style="text-align: center; margin-bottom: 20px;">
        <!-- Logo image -->
        @if (file_exists(public_path('images/logo.png')))
            <img src="{{ public_path('images/logo.png') }}"
                 alt="Company Logo"
                 style="max-height: 80px; margin: 0 auto; display: block;" />
        @elseif (file_exists(public_path('images/logo.svg')))
            <img src="{{ public_path('images/logo.svg') }}"
                 alt="Company Logo"
                 style="max-height: 80px; margin: 0 auto; display: block;" />
        @endif
        <h1 style="margin-top: 10px;">SHREE BHAIRAVNATH GOLD LOAN</h1>
    </div>

    <!-- Loan Account Number -->
    <div class="loan-number">
        LOAN ACCOUNT NUMBER: {{ $goldLoan->loan_account_number }}
    </div>

    <!-- Customer Details -->
    <div class="section">
    <div class="section-title section-title-dark">CUSTOMER DETAILS</div>
        <table style="width: 100%; border: none;">
            <tr>
                <td style="width: 70%; border: none; vertical-align: top;">
                    <div class="details-grid">
                        <div class="details-row">
                            <div class="details-label">Customer ID:</div>
                            <div class="details-value">{{ $goldLoan->customer->customer_id }}</div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Name:</div>
                            <div class="details-value">{{ $goldLoan->customer->name }}</div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Mobile Number:</div>
                            <div class="details-value">{{ $goldLoan->customer->mobile_number }}</div>
                        </div>
                        <div class="details-row">
                            <div class="details-label">Address:</div>
                            <div class="details-value">{{ $goldLoan->customer->address }}</div>
                        </div>
                    </div>
                </td>
                <td style="width: 30%; border: none; text-align: right; vertical-align: top;">
                    @if(!empty($embeddedCustomerPhoto))
                        <div style="border: 2px solid #1A3D64; padding: 5px; display: inline-block;">
                            <img src="{{ $embeddedCustomerPhoto }}"
                                 style="width: 120px; height: 140px; object-fit: cover;"
                                 alt="Customer Photo">
                            <div style="text-align: center; font-size: 9px; margin-top: 3px; color: #666;">Customer Photo</div>
                        </div>
                    @elseif($goldLoan->customer->photo)
                        <div style="border: 2px solid #1A3D64; padding: 5px; display: inline-block;">
                            <img src="{{ public_path('storage/' . $goldLoan->customer->photo) }}"
                                 style="width: 120px; height: 140px; object-fit: cover;"
                                 alt="Customer Photo">
                            <div style="text-align: center; font-size: 9px; margin-top: 3px; color: #666;">Customer Photo</div>
                        </div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <!-- Loan Details -->
    <div class="section">
    <div class="section-title section-title-dark">LOAN DETAILS</div>
        <div class="details-grid">
            <div class="details-row">
                <div class="details-label">Disbursement Date:</div>
                <div class="details-value">{{ $goldLoan->disbursed_at->format('d M Y, h:i A') }}</div>
            </div>
            <div class="details-row">
                <div class="details-label">Tenure:</div>
                <div class="details-value">{{ $goldLoan->tenure_months }} Months</div>
            </div>
            <div class="details-row">
                <div class="details-label">Processing Fee:</div>
                <div class="details-value">&#8377;{{ number_format($goldLoan->processing_fee, 2) }}</div>
            </div>
            <div class="details-row">
                <div class="details-label">Payment Method:</div>
                <div class="details-value">{{ ucfirst($goldLoan->payment_method) }}</div>
            </div>
            <div class="details-row">
                <div class="details-label">Repayment Frequency:</div>
                <div class="details-value">{{ ucfirst(str_replace('_', ' ', $goldLoan->repayment_frequency)) }}</div>
            </div>
        </div>
    </div>

    <!-- Ornament Details -->
    <div class="section">
    <div class="section-title section-title-dark">ORNAMENT DETAILS</div>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Qty</th>
                    <th>Gross Wt (g)</th>
                    <th>Stone Wt (g)</th>
                    <th>Net Wt (g)</th>
                    <th>Purity %</th>
                    <th>Loan Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($goldLoan->ornaments as $ornament)
                <tr>
                    <td>{{ $ornament->ornament_type }}</td>
                    <td>{{ $ornament->quantity }}</td>
                    <td>{{ number_format($ornament->gross_weight, 3) }}</td>
                    <td>{{ number_format($ornament->stone_weight, 3) }}</td>
                    <td>{{ number_format($ornament->net_weight, 3) }}</td>
                    <td>{{ number_format($ornament->purity_percentage, 2) }}%</td>
                    <td>&#8377;{{ number_format($ornament->loan_amount, 2) }}</td>
                </tr>
                @endforeach
                <tr style="background: #1A3D64; font-weight: bold; color: #ffffff;">
                    <td colspan="6" style="text-align: right;">TOTAL:</td>
                    <td>&#8377;{{ number_format($goldLoan->total_loan_amount, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Ornament Photos -->
    <div class="section">
    <div class="section-title section-title-dark">ORNAMENT PHOTOGRAPHS</div>
        @foreach($goldLoan->ornaments as $index => $ornament)
            <div style="margin-bottom: 20px; page-break-inside: avoid;">
                <h4 style="margin: 10px 0; color: #1A3D64; font-size: 12px;">{{ $ornament->ornament_type }} ({{ $ornament->quantity }} pcs)</h4>
                        @if($ornament->photos && count($ornament->photos) > 0)
                    <div style="display: table; width: 100%;">
                        @foreach($ornament->photos as $photoIndex => $photo)
                            @if($photoIndex < 4)
                                <div style="display: table-cell; width: 25%; padding: 5px; text-align: center;">
                                    <div style="border: 1px solid #ddd; padding: 3px; background: #fff;">
                                        @php
                                            $embedded = $embeddedOrnamentPhotos[$ornament->id][$photoIndex] ?? null;
                                        @endphp
                                        @if($embedded)
                                            <img src="{{ $embedded }}"
                                                 style="width: 140px; height: 140px; object-fit: cover;"
                                                 alt="Ornament Photo {{ $photoIndex + 1 }}">
                                        @else
                                            <img src="{{ public_path('storage/' . $photo) }}"
                                                 style="width: 140px; height: 140px; object-fit: cover;"
                                                 alt="Ornament Photo {{ $photoIndex + 1 }}">
                                        @endif
                                        <div style="font-size: 8px; color: #666; margin-top: 2px;">Photo {{ $photoIndex + 1 }}</div>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @else
                    <p style="font-size: 10px; color: #999; font-style: italic;">No photos available</p>
                @endif
            </div>
        @endforeach
    </div>

    <!-- Total Loan Amount -->
    <div class="amount-box">
        <div class="label ">TOTAL LOAN AMOUNT</div>
    <div class="amount">&#8377;{{ number_format($goldLoan->total_loan_amount, 2) }}</div>
    </div>

    <!-- Repayment Schedule -->
    <div class="section">
    <div class="section-title section-title-dark">REPAYMENT SCHEDULE</div>
        <table>
            <thead>
                <tr>
                    <th>Installment</th>
                    <th>Due Date</th>
                    <th>Principal</th>
                    <th>Interest</th>
                    <th>Total Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach($goldLoan->repaymentSchedules as $schedule)
                <tr>
                    <td>{{ $schedule->installment_number }}</td>
                    <td>{{ $schedule->due_date->format('d M Y') }}</td>
                    <td>&#8377;{{ number_format($schedule->principal_amount, 2) }}</td>
                    <td>&#8377;{{ number_format($schedule->interest_amount, 2) }}</td>
                    <td>&#8377;{{ number_format($schedule->total_amount, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Terms and Conditions -->
    <div class="section">
    <div class="section-title section-title-dark">TERMS AND CONDITIONS</div>
        <div class="terms">
            <p>1. The borrower agrees to repay the loan amount along with interest as per the repayment schedule.</p>
            <p>2. The pledged gold ornaments will be stored securely in the lender's locker.</p>
            <p>3. In case of default, the lender has the right to auction the pledged ornaments.</p>
            <p>4. The borrower can repay the loan before the due date without any prepayment charges.</p>
            <p>5. Interest will be calculated on a reducing balance basis.</p>
            <p>6. All information provided by the borrower is true and correct to the best of their knowledge.</p>
        </div>
    </div>

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <div class="signature-line">
                <strong>Borrower's Signature</strong><br>
                {{ $goldLoan->customer->name }}<br>
                Date: {{ $goldLoan->disbursed_at->format('d M Y') }}
            </div>
        </div>
        <div class="signature-box" style="text-bg-[#1A3D64]; text-align: right;">
            <div class="signature-line">
                <strong>Authorized Signatory</strong><br>
                Shree Bhairavnath Gold Loan<br>
                Date: {{ $goldLoan->disbursed_at->format('d M Y') }}
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p><strong>SHREE BHAIRAVNATH GOLD LOAN</strong></p>
        <p>This is a computer-generated receipt and does not require a signature.</p>
        <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>
</body>
</html>

