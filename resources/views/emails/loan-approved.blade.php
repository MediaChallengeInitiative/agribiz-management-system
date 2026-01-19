<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Approved</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #1B4F72;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 8px 8px 0 0;
        }
        .content {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 0 0 8px 8px;
        }
        .highlight {
            background-color: #E8F6F3;
            padding: 15px;
            border-left: 4px solid #10B981;
            margin: 15px 0;
        }
        .details {
            background-color: white;
            padding: 15px;
            border-radius: 4px;
            margin: 15px 0;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #666;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            color: #2874A6;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎉 Loan Approved!</h1>
        <p>Agricultural Business Management System</p>
    </div>

    <div class="content">
        <p>Dear {{ $farmer->full_name }},</p>

        <div class="highlight">
            <p><strong>Great news!</strong> Your loan application has been approved.</p>
        </div>

        <div class="details">
            <h3>Loan Details:</h3>
            <ul>
                <li><strong>Loan Number:</strong> {{ $loan->loan_number }}</li>
                <li><strong>Farmer Code:</strong> {{ $farmer->farmer_code }}</li>
                <li><strong>Loan Type:</strong> {{ ucfirst($loan->type) }}</li>
                <li><strong>Amount Approved:</strong> <span class="amount">KSH {{ number_format($loan->amount, 2) }}</span></li>
                <li><strong>Interest Rate:</strong> {{ $loan->interest_rate }}% per annum</li>
                <li><strong>Total Amount to Repay:</strong> <span class="amount">KSH {{ number_format($loan->total_amount, 2) }}</span></li>
                <li><strong>Issue Date:</strong> {{ $loan->issue_date->format('d/m/Y') }}</li>
                <li><strong>Due Date:</strong> {{ $loan->due_date->format('d/m/Y') }}</li>
                <li><strong>Repayment Terms:</strong> {{ ucfirst($loan->repayment_terms) }}</li>
            </ul>

            @if($loan->purpose)
            <p><strong>Purpose:</strong> {{ $loan->purpose }}</p>
            @endif
        </div>

        <div class="highlight">
            <h4>Next Steps:</h4>
            <ol>
                <li>Visit your nearest branch to complete the loan documentation</li>
                <li>Bring your original national ID and any required documents</li>
                <li>The loan amount will be disbursed after document verification</li>
                <li>Ensure timely repayment to maintain good credit standing</li>
            </ol>
        </div>

        <p>If you have any questions about your loan, please contact your branch office or call our customer service.</p>

        <p><strong>Branch:</strong> {{ $loan->branch->name }}<br>
        <strong>Address:</strong> {{ $loan->branch->address }}</p>

        <p>Thank you for choosing our services!</p>

        <p>Best regards,<br>
        <strong>{{ $loan->branch->name }} Team</strong></p>
    </div>

    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>Agricultural Business Management System - Empowering Farmers</p>
        <p><small>Generated on {{ now()->format('d/m/Y H:i') }}</small></p>
    </div>
</body>
</html>