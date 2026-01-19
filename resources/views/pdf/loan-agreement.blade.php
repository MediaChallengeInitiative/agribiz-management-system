<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Loan Agreement - {{ $loan->loan_number }}</title>
</head>
<body>
    <div class="header">
        <div class="company-logo">Agricultural Business Management System</div>
        <div>{{ $loan->branch->name }} Branch</div>
        <div>{{ $loan->branch->address }}</div>
    </div>

    <div class="document-title">LOAN AGREEMENT</div>

    <div class="section">
        <div class="section-title">Loan Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Loan Number:</strong></td>
                <td>{{ $loan->loan_number }}</td>
                <td><strong>Issue Date:</strong></td>
                <td>{{ App\Services\PdfService::formatDate($loan->issue_date) }}</td>
            </tr>
            <tr>
                <td><strong>Loan Type:</strong></td>
                <td>{{ ucfirst($loan->type) }}</td>
                <td><strong>Due Date:</strong></td>
                <td>{{ App\Services\PdfService::formatDate($loan->due_date) }}</td>
            </tr>
            <tr>
                <td><strong>Principal Amount:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($loan->amount) }}</td>
                <td><strong>Interest Rate:</strong></td>
                <td>{{ $loan->interest_rate }}% per annum</td>
            </tr>
            <tr>
                <td><strong>Total Amount:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($loan->total_amount) }}</td>
                <td><strong>Repayment Terms:</strong></td>
                <td>{{ ucfirst($loan->repayment_terms) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Borrower Information</div>
        <table class="info-table">
            <tr>
                <td><strong>Farmer Code:</strong></td>
                <td>{{ $loan->farmer->farmer_code }}</td>
                <td><strong>National ID:</strong></td>
                <td>{{ $loan->farmer->national_id }}</td>
            </tr>
            <tr>
                <td><strong>Full Name:</strong></td>
                <td>{{ $loan->farmer->full_name }}</td>
                <td><strong>Phone:</strong></td>
                <td>{{ $loan->farmer->phone }}</td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td colspan="3">{{ $loan->farmer->address }}</td>
            </tr>
        </table>
    </div>

    @if($loan->purpose)
    <div class="section">
        <div class="section-title">Loan Purpose</div>
        <p>{{ $loan->purpose }}</p>
    </div>
    @endif

    <div class="total-amount">
        <strong>Total Amount to be Repaid: {{ App\Services\PdfService::formatCurrency($loan->total_amount) }}</strong>
    </div>

    <div class="section">
        <div class="section-title">Terms and Conditions</div>
        <ol>
            <li>The borrower agrees to repay the loan amount with interest as per the agreed schedule.</li>
            <li>Late payment may attract additional charges as per the organization's policy.</li>
            <li>The loan must be used solely for the purpose specified in this agreement.</li>
            <li>The borrower must inform the lender of any change in contact information.</li>
            <li>Default in payment may result in recovery action as per applicable laws.</li>
            @if($loan->repayment_terms === 'produce')
            <li>Produce payments will be valued at current market rates at the time of delivery.</li>
            @endif
        </ol>
    </div>

    <div class="signature-section">
        <div class="signature-box">
            <div>Borrower Signature</div>
            <div>{{ $loan->farmer->full_name }}</div>
            <div>Date: ___________</div>
        </div>
        <div class="signature-box">
            <div>Lender Signature</div>
            <div>{{ $loan->approvedBy->name ?? 'N/A' }}</div>
            <div>Date: {{ App\Services\PdfService::formatDate($loan->issue_date) }}</div>
        </div>
    </div>

    <div class="footer">
        <p>This is a computer-generated document. For inquiries, contact {{ $loan->branch->name }} Branch.</p>
        <p>Generated on: {{ App\Services\PdfService::formatDateTime(now()) }}</p>
    </div>
</body>
</html>