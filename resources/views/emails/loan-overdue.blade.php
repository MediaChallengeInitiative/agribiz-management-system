<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Payment Overdue</title>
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
            background-color: #EF4444;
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
        .alert {
            background-color: #FEF2F2;
            padding: 15px;
            border-left: 4px solid #EF4444;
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
            color: #EF4444;
        }
        .urgent {
            color: #EF4444;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>⚠️ Payment Overdue</h1>
        <p>Agricultural Business Management System</p>
    </div>

    <div class="content">
        <p>Dear {{ $farmer->full_name }},</p>

        <div class="alert">
            <p><strong class="urgent">URGENT:</strong> Your loan payment is overdue and requires immediate attention.</p>
        </div>

        <div class="details">
            <h3>Loan Details:</h3>
            <ul>
                <li><strong>Loan Number:</strong> {{ $loan->loan_number }}</li>
                <li><strong>Original Amount:</strong> KSH {{ number_format($loan->amount, 2) }}</li>
                <li><strong>Current Balance:</strong> <span class="amount">KSH {{ number_format($loan->balance, 2) }}</span></li>
                <li><strong>Due Date:</strong> <span class="urgent">{{ $loan->due_date->format('d/m/Y') }}</span></li>
                <li><strong>Days Overdue:</strong> <span class="urgent">{{ $loan->days_overdue }} days</span></li>
                <li><strong>Repayment Terms:</strong> {{ ucfirst($loan->repayment_terms) }}</li>
            </ul>
        </div>

        <div class="alert">
            <h4>Payment Options:</h4>
            <ul>
                <li><strong>Cash Payment:</strong> Visit any of our branch offices</li>
                @if($loan->repayment_terms === 'produce' || $loan->repayment_terms === 'mixed')
                <li><strong>Produce Payment:</strong> Deliver your produce to our collection centers</li>
                @endif
                <li><strong>Mobile Money:</strong> Contact your branch for mobile payment details</li>
                <li><strong>Bank Transfer:</strong> Ask for our bank account details</li>
            </ul>
        </div>

        <div class="details">
            <h4>Consequences of Non-Payment:</h4>
            <ul>
                <li>Additional interest charges may apply</li>
                <li>Your credit rating may be affected</li>
                <li>Future loan applications may be impacted</li>
                <li>Recovery action may be initiated</li>
            </ul>
        </div>

        <p><strong>Please make payment immediately to avoid further consequences.</strong></p>

        <p>If you're experiencing difficulties making payment, please contact us immediately to discuss alternative arrangements.</p>

        <p><strong>Branch Contact:</strong><br>
        {{ $loan->branch->name }}<br>
        {{ $loan->branch->address }}<br>
        Phone: {{ $loan->branch->phone ?? 'Contact main office' }}</p>

        <p>We're here to help you resolve this matter quickly.</p>

        <p>Regards,<br>
        <strong>Loans Department</strong><br>
        {{ $loan->branch->name }}</p>
    </div>

    <div class="footer">
        <p>This is an automated message. Please do not reply to this email.</p>
        <p>Agricultural Business Management System</p>
        <p><small>Generated on {{ now()->format('d/m/Y H:i') }}</small></p>
    </div>
</body>
</html>