<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Financial Summary Report</title>
</head>
<body>
    <div class="header">
        <div class="company-logo">Agricultural Business Management System</div>
        <div>Financial Summary Report</div>
        <div>Period: {{ $period }}</div>
    </div>

    <div class="document-title">FINANCIAL SUMMARY REPORT</div>

    <div class="section">
        <div class="section-title">Executive Summary</div>
        <table class="info-table">
            <tr>
                <td><strong>Total Income:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['total_inflow'] ?? 0) }}</td>
                <td><strong>Total Expenses:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['total_outflow'] ?? 0) }}</td>
            </tr>
            <tr>
                <td><strong>Net Cash Flow:</strong></td>
                <td class="amount" style="color: {{ ($data['net_cash_flow'] ?? 0) >= 0 ? '#10B981' : '#EF4444' }}">
                    {{ App\Services\PdfService::formatCurrency($data['net_cash_flow'] ?? 0) }}
                </td>
                <td><strong>Outstanding Loans:</strong></td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['outstanding_loans'] ?? 0) }}</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Income Breakdown</div>
        <table class="info-table">
            <tr>
                <th>Source</th>
                <th>Amount</th>
                <th>Percentage</th>
            </tr>
            <tr>
                <td>Loan Repayments</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['loan_repayments'] ?? 0) }}</td>
                <td>{{ $data['total_inflow'] > 0 ? number_format((($data['loan_repayments'] ?? 0) / $data['total_inflow']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Sale Revenues</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['sale_revenues'] ?? 0) }}</td>
                <td>{{ $data['total_inflow'] > 0 ? number_format((($data['sale_revenues'] ?? 0) / $data['total_inflow']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td>Total Income</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['total_inflow'] ?? 0) }}</td>
                <td>100%</td>
            </tr>
        </table>
    </div>

    <div class="section">
        <div class="section-title">Expense Breakdown</div>
        <table class="info-table">
            <tr>
                <th>Category</th>
                <th>Amount</th>
                <th>Percentage</th>
            </tr>
            <tr>
                <td>Loan Disbursements</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['loan_disbursements'] ?? 0) }}</td>
                <td>{{ $data['total_outflow'] > 0 ? number_format((($data['loan_disbursements'] ?? 0) / $data['total_outflow']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Purchase Expenses</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['purchase_expenses'] ?? 0) }}</td>
                <td>{{ $data['total_outflow'] > 0 ? number_format((($data['purchase_expenses'] ?? 0) / $data['total_outflow']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr>
                <td>Salary Expenses</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['salary_expenses'] ?? 0) }}</td>
                <td>{{ $data['total_outflow'] > 0 ? number_format((($data['salary_expenses'] ?? 0) / $data['total_outflow']) * 100, 1) : 0 }}%</td>
            </tr>
            <tr style="background-color: #f8f9fa; font-weight: bold;">
                <td>Total Expenses</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($data['total_outflow'] ?? 0) }}</td>
                <td>100%</td>
            </tr>
        </table>
    </div>

    <div class="total-amount">
        <strong>Net Position: {{ App\Services\PdfService::formatCurrency($data['net_cash_flow'] ?? 0) }}</strong>
        @if(($data['net_cash_flow'] ?? 0) >= 0)
            <div style="color: #10B981; font-size: 12px;">✓ Positive cash flow</div>
        @else
            <div style="color: #EF4444; font-size: 12px;">⚠ Negative cash flow</div>
        @endif
    </div>

    @if(isset($data['monthly_trends']) && count($data['monthly_trends']) > 0)
    <div class="section">
        <div class="section-title">Monthly Trends</div>
        <table class="info-table">
            <tr>
                <th>Month</th>
                <th>Disbursements</th>
                <th>Repayments</th>
                <th>Sales</th>
                <th>Net</th>
            </tr>
            @foreach($data['monthly_trends'] as $month)
            <tr>
                <td>{{ $month['month'] }}</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($month['disbursements']) }}</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($month['repayments']) }}</td>
                <td class="amount">{{ App\Services\PdfService::formatCurrency($month['sales']) }}</td>
                <td class="amount" style="color: {{ ($month['repayments'] + $month['sales'] - $month['disbursements']) >= 0 ? '#10B981' : '#EF4444' }}">
                    {{ App\Services\PdfService::formatCurrency($month['repayments'] + $month['sales'] - $month['disbursements']) }}
                </td>
            </tr>
            @endforeach
        </table>
    </div>
    @endif

    <div class="section">
        <div class="section-title">Key Performance Indicators</div>
        <table class="info-table">
            <tr>
                <td><strong>Cash Flow Ratio:</strong></td>
                <td>{{ $data['total_outflow'] > 0 ? number_format(($data['total_inflow'] / $data['total_outflow']), 2) : 'N/A' }}</td>
                <td><strong>Loan Recovery Rate:</strong></td>
                <td>{{ $data['loan_disbursements'] > 0 ? number_format(($data['loan_repayments'] / $data['loan_disbursements']) * 100, 1) : 0 }}%</td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>This report was generated automatically from the Agricultural Business Management System.</p>
        <p>Generated on: {{ App\Services\PdfService::formatDateTime(now()) }}</p>
        <p><em>Confidential - For internal use only</em></p>
    </div>
</body>
</html>