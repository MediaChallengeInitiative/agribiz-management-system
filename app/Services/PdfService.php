<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Employee;
use App\Models\SalaryPayment;

class PdfService
{
    public function generateLoanAgreement(Loan $loan): string
    {
        $html = view('pdf.loan-agreement', compact('loan'))->render();
        return $this->convertHtmlToPdf($html, "loan_agreement_{$loan->loan_number}.pdf");
    }

    public function generateLoanReceipt(LoanRepayment $repayment): string
    {
        $html = view('pdf.loan-receipt', compact('repayment'))->render();
        return $this->convertHtmlToPdf($html, "repayment_receipt_{$repayment->id}.pdf");
    }

    public function generatePurchaseReceipt(Purchase $purchase): string
    {
        $html = view('pdf.purchase-receipt', compact('purchase'))->render();
        return $this->convertHtmlToPdf($html, "purchase_receipt_{$purchase->id}.pdf");
    }

    public function generateSaleReceipt(Sale $sale): string
    {
        $html = view('pdf.sale-receipt', compact('sale'))->render();
        return $this->convertHtmlToPdf($html, "sale_receipt_{$sale->id}.pdf");
    }

    public function generatePayslip(Employee $employee, SalaryPayment $payment): string
    {
        $html = view('pdf.payslip', compact('employee', 'payment'))->render();
        return $this->convertHtmlToPdf($html, "payslip_{$employee->employee_number}_{$payment->period}.pdf");
    }

    public function generateFinancialReport($data, $period): string
    {
        $html = view('pdf.financial-report', compact('data', 'period'))->render();
        return $this->convertHtmlToPdf($html, "financial_report_{$period}.pdf");
    }

    public function generateLoanPortfolioReport($data, $branchName = 'All Branches'): string
    {
        $html = view('pdf.loan-portfolio-report', compact('data', 'branchName'))->render();
        return $this->convertHtmlToPdf($html, "loan_portfolio_report_" . now()->format('Y_m_d') . ".pdf");
    }

    private function convertHtmlToPdf(string $html, string $filename): string
    {
        // Since we can't use dompdf due to network issues, we'll create a basic HTML-to-PDF alternative
        // In production, you would use a proper PDF library or service
        
        // For now, return the HTML content with PDF-like styling
        $styledHtml = $this->addPdfStyling($html);
        
        // In a real implementation, you would:
        // 1. Use wkhtmltopdf via shell command
        // 2. Use a PDF generation service
        // 3. Install dompdf/tcpdf when network is available
        
        return $styledHtml;
    }

    private function addPdfStyling(string $html): string
    {
        $pdfStyles = '
        <style>
            @page {
                size: A4;
                margin: 1in;
            }
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                line-height: 1.4;
                color: #333;
            }
            .header {
                text-align: center;
                border-bottom: 2px solid #1B4F72;
                padding-bottom: 10px;
                margin-bottom: 20px;
            }
            .company-logo {
                font-size: 24px;
                font-weight: bold;
                color: #1B4F72;
                margin-bottom: 5px;
            }
            .document-title {
                font-size: 18px;
                font-weight: bold;
                margin: 20px 0;
                text-align: center;
                color: #1B4F72;
            }
            .section {
                margin: 15px 0;
            }
            .section-title {
                font-size: 14px;
                font-weight: bold;
                color: #1B4F72;
                border-bottom: 1px solid #ddd;
                padding-bottom: 5px;
                margin-bottom: 10px;
            }
            .info-table {
                width: 100%;
                border-collapse: collapse;
                margin: 10px 0;
            }
            .info-table th,
            .info-table td {
                border: 1px solid #ddd;
                padding: 8px;
                text-align: left;
            }
            .info-table th {
                background-color: #f8f9fa;
                font-weight: bold;
            }
            .amount {
                font-weight: bold;
                color: #2874A6;
            }
            .footer {
                margin-top: 30px;
                text-align: center;
                font-size: 10px;
                color: #666;
                border-top: 1px solid #ddd;
                padding-top: 10px;
            }
            .signature-section {
                margin-top: 40px;
                display: flex;
                justify-content: space-between;
            }
            .signature-box {
                width: 200px;
                text-align: center;
                border-top: 1px solid #333;
                padding-top: 5px;
                margin-top: 40px;
            }
            .total-amount {
                background-color: #E8F6F3;
                padding: 10px;
                border-left: 4px solid #10B981;
                margin: 10px 0;
                font-size: 14px;
                font-weight: bold;
            }
            .status-active {
                color: #10B981;
                font-weight: bold;
            }
            .status-overdue {
                color: #EF4444;
                font-weight: bold;
            }
            .status-cleared {
                color: #6B7280;
                font-weight: bold;
            }
            @media print {
                .no-print {
                    display: none;
                }
            }
        </style>';

        // Insert styles at the beginning of the HTML
        if (strpos($html, '<head>') !== false) {
            $html = str_replace('<head>', "<head>\n{$pdfStyles}", $html);
        } else {
            $html = $pdfStyles . $html;
        }

        return $html;
    }

    public function generateBulkPayslips(array $employees, int $month, int $year): string
    {
        $html = view('pdf.bulk-payslips', compact('employees', 'month', 'year'))->render();
        return $this->convertHtmlToPdf($html, "bulk_payslips_{$month}_{$year}.pdf");
    }

    public function generateInventoryReport($data, $branchName = 'All Branches'): string
    {
        $html = view('pdf.inventory-report', compact('data', 'branchName'))->render();
        return $this->convertHtmlToPdf($html, "inventory_report_" . now()->format('Y_m_d') . ".pdf");
    }

    public function generateCustomReport($title, $data, $template = 'custom-report'): string
    {
        $html = view("pdf.{$template}", compact('title', 'data'))->render();
        $filename = str_replace(' ', '_', strtolower($title)) . "_" . now()->format('Y_m_d') . ".pdf";
        return $this->convertHtmlToPdf($html, $filename);
    }

    public static function formatCurrency($amount): string
    {
        return 'KSH ' . number_format($amount, 2);
    }

    public static function formatDate($date): string
    {
        return $date ? $date->format('d/m/Y') : 'N/A';
    }

    public static function formatDateTime($datetime): string
    {
        return $datetime ? $datetime->format('d/m/Y H:i') : 'N/A';
    }
}