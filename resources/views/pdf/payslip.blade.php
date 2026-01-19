<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payslip - {{ $employee->employee_number }}</title>
</head>
<body>
    <div class="header">
        <div class="company-logo">Agricultural Business Management System</div>
        <div>{{ $employee->branch->name }} Branch</div>
        <div>{{ $employee->branch->address }}</div>
    </div>

    <div class="document-title">SALARY PAYSLIP</div>

    <div class="section">
        <div class="section-title">Employee Information</div>
        <table class="info-table">
            <tr>
                <td><strong>Employee Number:</strong></td>
                <td>{{ $employee->employee_number }}</td>
                <td><strong>Period:</strong></td>
                <td>{{ $payment->period }}</td>
            </tr>
            <tr>
                <td><strong>Full Name:</strong></td>
                <td>{{ $employee->full_name }}</td>
                <td><strong>Payment Date:</strong></td>
                <td>{{ App\Services\PdfService::formatDate($payment->payment_date) }}</td>
            </tr>
            <tr>
                <td><strong>Position:</strong></td>
                <td>{{ $employee->position }}</td>
                <td><strong>Department:</strong></td>
                <td>{{ $employee->department }}</td>
            </tr>
            <tr>
                <td><strong>National ID:</strong></td>
                <td>{{ $employee->national_id }}</td>
                <td><strong>Payment Method:</strong></td>
                <td>{{ ucfirst(str_replace('_', ' ', $payment->payment_method)) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Salary Details</div>
        <table class="info-table">
            <tr>
                <td><strong>Base Salary:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($employee->base_salary) }}</td>
            </tr>
            <tr>
                <td><strong>Allowances:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
            <tr>
                <td><strong>Gross Pay:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($payment->amount) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Deductions</div>
        <table class="info-table">
            <tr>
                <td><strong>Tax (PAYE):</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
            <tr>
                <td><strong>NHIF:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
            <tr>
                <td><strong>NSSF:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
            <tr>
                <td><strong>Other Deductions:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
            <tr>
                <td><strong>Total Deductions:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency(0) }}</td>
            </tr>
        </table>
    </div>

    <div class="total-amount">
        <strong>Net Pay: {{ App\Services\PdfService::formatCurrency($payment->amount) }}</strong>
    </div>

    @if($payment->reference_number)
    <div class="section">
        <div class="section-title">Payment Reference</div>
        <p><strong>Reference Number:</strong> {{ $payment->reference_number }}</p>
    </div>
    @endif

    @if($payment->notes)
    <div class="section">
        <div class="section-title">Notes</div>
        <p>{{ $payment->notes }}</p>
    </div>
    @endif

    <div class="signature-section">
        <div class="signature-box">
            <div>Employee Signature</div>
            <div>{{ $employee->full_name }}</div>
            <div>Date: ___________</div>
        </div>
        <div class="signature-box">
            <div>Authorized By</div>
            <div>{{ $payment->processor->name ?? 'N/A' }}</div>
            <div>Date: {{ App\Services\PdfService::formatDate($payment->payment_date) }}</div>
        </div>
    </div>

    <div class="footer">
        <p><strong>CONFIDENTIAL DOCUMENT</strong></p>
        <p>This payslip is confidential and should not be shared. For inquiries, contact HR Department.</p>
        <p>Generated on: {{ App\Services\PdfService::formatDateTime(now()) }}</p>
    </div>
</body>
</html>