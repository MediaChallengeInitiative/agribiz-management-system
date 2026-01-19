<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Loan Repayment Receipt</title>
</head>
<body>
    <div class="header">
        <div class="company-logo">Agricultural Business Management System</div>
        <div>{{ $repayment->loan->branch->name }} Branch</div>
        <div>{{ $repayment->loan->branch->address }}</div>
    </div>

    <div class="document-title">LOAN REPAYMENT RECEIPT</div>

    <div class="section">
        <div class="section-title">Receipt Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Receipt No:</strong></td>
                <td>RCT-{{ str_pad($repayment->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td><strong>Payment Date:</strong></td>
                <td>{{ App\Services\PdfService::formatDate($repayment->payment_date) }}</td>
            </tr>
            <tr>
                <td><strong>Payment Method:</strong></td>
                <td>{{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</td>
                <td><strong>Received By:</strong></td>
                <td>{{ $repayment->receiver->name ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Loan Information</div>
        <table class="info-table">
            <tr>
                <td><strong>Loan Number:</strong></td>
                <td>{{ $repayment->loan->loan_number }}</td>
                <td><strong>Farmer:</strong></td>
                <td>{{ $repayment->loan->farmer->full_name }}</td>
            </tr>
            <tr>
                <td><strong>Farmer Code:</strong></td>
                <td>{{ $repayment->loan->farmer->farmer_code }}</td>
                <td><strong>Original Amount:</strong></td>
                <td>{{ App\Services\PdfService::formatCurrency($repayment->loan->amount) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Payment Details</div>
        <table class="info-table">
            @if($repayment->payment_method === 'produce')
            <tr>
                <td><strong>Produce Type:</strong></td>
                <td>{{ $repayment->produce_type ?? 'N/A' }}</td>
                <td><strong>Quantity:</strong></td>
                <td>{{ $repayment->produce_quantity ?? 'N/A' }} units</td>
            </tr>
            <tr>
                <td><strong>Price per Unit:</strong></td>
                <td>{{ App\Services\PdfService::formatCurrency($repayment->produce_price ?? 0) }}</td>
                <td><strong>Total Value:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($repayment->amount) }}</td>
            </tr>
            @endif
            <tr>
                <td><strong>Amount Paid:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($repayment->amount) }}</td>
                <td><strong>Balance Before:</strong></td>
                <td>{{ App\Services\PdfService::formatCurrency($repayment->loan->balance + $repayment->amount) }}</td>
            </tr>
            <tr>
                <td><strong>Balance After:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($repayment->loan->balance) }}</td>
                <td><strong>Status:</strong></td>
                <td class="status-{{ $repayment->loan->status }}">{{ ucfirst($repayment->loan->status) }}</td>
            </tr>
        </table>
    </div>

    <div class="total-amount">
        <strong>Amount Received: {{ App\Services\PdfService::formatCurrency($repayment->amount) }}</strong>
    </div>

    @if($repayment->notes)
    <div class="section">
        <div class="section-title">Notes</div>
        <p>{{ $repayment->notes }}</p>
    </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div>Payer Signature</div>
            <div>{{ $repayment->loan->farmer->full_name }}</div>
            <div>Date: {{ App\Services\PdfService::formatDate($repayment->payment_date) }}</div>
        </div>
        <div class="signature-box">
            <div>Receiver Signature</div>
            <div>{{ $repayment->receiver->name ?? 'N/A' }}</div>
            <div>Date: {{ App\Services\PdfService::formatDate($repayment->payment_date) }}</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>THANK YOU FOR YOUR PAYMENT</strong></p>
        <p>Keep this receipt for your records. For inquiries, contact {{ $repayment->loan->branch->name }} Branch.</p>
        <p>Generated on: {{ App\Services\PdfService::formatDateTime(now()) }}</p>
    </div>
</body>
</html>