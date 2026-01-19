<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Receipt</title>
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
            background-color: #10B981;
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
        .success {
            background-color: #F0FDF4;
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
            color: #10B981;
        }
        .receipt-number {
            background-color: #E5E7EB;
            padding: 10px;
            text-align: center;
            border-radius: 4px;
            margin: 15px 0;
            font-family: monospace;
            font-size: 16px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>✅ Payment Received</h1>
        <p>Agricultural Business Management System</p>
    </div>

    <div class="content">
        <p>Dear {{ $farmer->full_name }},</p>

        <div class="success">
            <p><strong>Thank you!</strong> Your payment has been successfully received and processed.</p>
        </div>

        <div class="receipt-number">
            Receipt No: RCT-{{ str_pad($repayment->id, 6, '0', STR_PAD_LEFT) }}
        </div>

        <div class="details">
            <h3>Payment Details:</h3>
            <ul>
                <li><strong>Loan Number:</strong> {{ $loan->loan_number }}</li>
                <li><strong>Payment Date:</strong> {{ $repayment->payment_date->format('d/m/Y') }}</li>
                <li><strong>Amount Paid:</strong> <span class="amount">KSH {{ number_format($repayment->amount, 2) }}</span></li>
                <li><strong>Payment Method:</strong> {{ ucfirst(str_replace('_', ' ', $repayment->payment_method)) }}</li>
                @if($repayment->payment_method === 'produce')
                <li><strong>Produce Type:</strong> {{ $repayment->produce_type ?? 'N/A' }}</li>
                <li><strong>Quantity:</strong> {{ $repayment->produce_quantity ?? 'N/A' }} units</li>
                <li><strong>Price per Unit:</strong> KSH {{ number_format($repayment->produce_price ?? 0, 2) }}</li>
                @endif
                <li><strong>Received By:</strong> {{ $repayment->receiver->name ?? 'System' }}</li>
            </ul>
        </div>

        <div class="details">
            <h3>Loan Summary:</h3>
            <ul>
                <li><strong>Original Loan Amount:</strong> KSH {{ number_format($loan->amount, 2) }}</li>
                <li><strong>Total Amount to Repay:</strong> KSH {{ number_format($loan->total_amount, 2) }}</li>
                <li><strong>Amount Paid to Date:</strong> KSH {{ number_format($loan->amount_paid, 2) }}</li>
                <li><strong>Remaining Balance:</strong> <span class="amount">KSH {{ number_format($loan->balance, 2) }}</span></li>
                <li><strong>Loan Status:</strong> {{ ucfirst($loan->status) }}</li>
            </ul>
        </div>

        @if($loan->balance > 0)
        <div class="success">
            <h4>Next Payment:</h4>
            <p>Your remaining balance is <strong>KSH {{ number_format($loan->balance, 2) }}</strong></p>
            @if($loan->due_date->isFuture())
            <p>Next payment due: <strong>{{ $loan->due_date->format('d/m/Y') }}</strong></p>
            @else
            <p><strong>Payment is overdue. Please pay as soon as possible.</strong></p>
            @endif
        </div>
        @else
        <div class="success">
            <h4>🎉 Congratulations!</h4>
            <p><strong>Your loan has been fully paid off!</strong> Thank you for your timely payments.</p>
        </div>
        @endif

        @if($repayment->notes)
        <div class="details">
            <h4>Notes:</h4>
            <p>{{ $repayment->notes }}</p>
        </div>
        @endif

        <p>Keep this receipt for your records. If you have any questions about your payment or loan, please contact us.</p>

        <p><strong>Branch:</strong> {{ $loan->branch->name }}<br>
        <strong>Address:</strong> {{ $loan->branch->address }}</p>

        <p>Thank you for your business!</p>

        <p>Best regards,<br>
        <strong>{{ $loan->branch->name }} Team</strong></p>
    </div>

    <div class="footer">
        <p>This is an automated receipt. Please do not reply to this email.</p>
        <p>Agricultural Business Management System</p>
        <p><small>Generated on {{ now()->format('d/m/Y H:i') }}</small></p>
    </div>
</body>
</html>