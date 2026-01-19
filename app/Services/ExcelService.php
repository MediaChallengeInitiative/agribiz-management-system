<?php

namespace App\Services;

use App\Models\Farmer;
use App\Models\Loan;
use App\Models\Employee;
use App\Models\Purchase;
use App\Models\Sale;

class ExcelService
{
    public function generateFarmersExcel($farmers, $filename = null): string
    {
        $filename = $filename ?? 'farmers_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $data = [
            'title' => 'Farmers Export',
            'headers' => [
                'Farmer Code', 'First Name', 'Last Name', 'National ID', 'Phone', 
                'Email', 'Location', 'Branch', 'Status', 'Registration Date', 
                'Total Loans', 'Outstanding Balance'
            ],
            'rows' => []
        ];

        foreach ($farmers as $farmer) {
            $data['rows'][] = [
                $farmer->farmer_code,
                $farmer->first_name,
                $farmer->last_name,
                $farmer->national_id,
                $farmer->phone ?? '',
                $farmer->email ?? '',
                $farmer->location,
                $farmer->branch->name,
                $farmer->status,
                $farmer->registration_date->format('Y-m-d'),
                $farmer->total_loans,
                $farmer->outstanding_balance,
            ];
        }

        return $this->createExcelFile($data, $filename);
    }

    public function generateLoansExcel($loans, $filename = null): string
    {
        $filename = $filename ?? 'loans_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $data = [
            'title' => 'Loans Export',
            'headers' => [
                'Loan Number', 'Farmer Code', 'Farmer Name', 'Branch', 'Type', 
                'Amount', 'Interest Rate', 'Total Amount', 'Amount Paid', 'Balance', 
                'Issue Date', 'Due Date', 'Status', 'Repayment Terms', 'Approved By', 'Days Overdue'
            ],
            'rows' => []
        ];

        foreach ($loans as $loan) {
            $data['rows'][] = [
                $loan->loan_number,
                $loan->farmer->farmer_code,
                $loan->farmer->full_name,
                $loan->branch->name,
                $loan->type,
                $loan->amount,
                $loan->interest_rate,
                $loan->total_amount,
                $loan->amount_paid,
                $loan->balance,
                $loan->issue_date->format('Y-m-d'),
                $loan->due_date->format('Y-m-d'),
                $loan->status,
                $loan->repayment_terms,
                $loan->approvedBy->name ?? '',
                $loan->days_overdue,
            ];
        }

        return $this->createExcelFile($data, $filename);
    }

    public function generateEmployeesExcel($employees, $filename = null): string
    {
        $filename = $filename ?? 'employees_export_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $data = [
            'title' => 'Employees Export',
            'headers' => [
                'Employee Number', 'First Name', 'Last Name', 'National ID', 'Phone', 
                'Email', 'Position', 'Department', 'Branch', 'Base Salary', 
                'Hire Date', 'Termination Date', 'Status', 'Total Salary Paid'
            ],
            'rows' => []
        ];

        foreach ($employees as $employee) {
            $data['rows'][] = [
                $employee->employee_number,
                $employee->first_name,
                $employee->last_name,
                $employee->national_id,
                $employee->phone ?? '',
                $employee->email ?? '',
                $employee->position,
                $employee->department,
                $employee->branch->name,
                $employee->base_salary,
                $employee->hire_date->format('Y-m-d'),
                $employee->termination_date?->format('Y-m-d') ?? '',
                $employee->status,
                $employee->getTotalSalaryPaid(),
            ];
        }

        return $this->createExcelFile($data, $filename);
    }

    public function generateFinancialReportExcel($data, $period, $filename = null): string
    {
        $filename = $filename ?? 'financial_report_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $excelData = [
            'title' => 'Financial Summary Report',
            'subtitle' => "Period: $period",
            'headers' => ['Category', 'Amount', 'Percentage'],
            'rows' => [
                ['INCOME', '', ''],
                ['Loan Repayments', $data['loan_repayments'] ?? 0, $this->calculatePercentage($data['loan_repayments'] ?? 0, $data['total_inflow'] ?? 1)],
                ['Sale Revenues', $data['sale_revenues'] ?? 0, $this->calculatePercentage($data['sale_revenues'] ?? 0, $data['total_inflow'] ?? 1)],
                ['Total Income', $data['total_inflow'] ?? 0, '100%'],
                ['', '', ''],
                ['EXPENSES', '', ''],
                ['Loan Disbursements', $data['loan_disbursements'] ?? 0, $this->calculatePercentage($data['loan_disbursements'] ?? 0, $data['total_outflow'] ?? 1)],
                ['Purchase Expenses', $data['purchase_expenses'] ?? 0, $this->calculatePercentage($data['purchase_expenses'] ?? 0, $data['total_outflow'] ?? 1)],
                ['Salary Expenses', $data['salary_expenses'] ?? 0, $this->calculatePercentage($data['salary_expenses'] ?? 0, $data['total_outflow'] ?? 1)],
                ['Total Expenses', $data['total_outflow'] ?? 0, '100%'],
                ['', '', ''],
                ['NET POSITION', '', ''],
                ['Net Cash Flow', $data['net_cash_flow'] ?? 0, ''],
                ['Outstanding Loans', $data['outstanding_loans'] ?? 0, ''],
            ]
        ];

        return $this->createExcelFile($excelData, $filename);
    }

    public function generateSalesReportExcel($salesData, $period, $filename = null): string
    {
        $filename = $filename ?? 'sales_report_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $excelData = [
            'title' => 'Sales Report',
            'subtitle' => "Period: $period",
            'headers' => ['Produce Type', 'Quantity Sold', 'Total Amount', 'Sale Count'],
            'rows' => []
        ];

        foreach ($salesData as $sale) {
            $excelData['rows'][] = [
                $sale->produceType->name ?? 'N/A',
                $sale->total_quantity,
                $sale->total_amount,
                $sale->sale_count,
            ];
        }

        return $this->createExcelFile($excelData, $filename);
    }

    private function createExcelFile(array $data, string $filename): string
    {
        // Since we can't use Laravel Excel package, we'll create a simple XML-based Excel file
        // This creates a basic .xml file that Excel can open
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<?mso-application progid="Excel.Sheet"?>' . "\n";
        $xml .= '<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:o="urn:schemas-microsoft-com:office:office"' . "\n";
        $xml .= ' xmlns:x="urn:schemas-microsoft-com:office:excel"' . "\n";
        $xml .= ' xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet"' . "\n";
        $xml .= ' xmlns:html="http://www.w3.org/TR/REC-html40">' . "\n";

        // Document Properties
        $xml .= '<DocumentProperties xmlns="urn:schemas-microsoft-com:office:office">' . "\n";
        $xml .= '<Title>' . htmlspecialchars($data['title']) . '</Title>' . "\n";
        $xml .= '<Author>Agricultural Business Management System</Author>' . "\n";
        $xml .= '<Created>' . date('Y-m-d\TH:i:s\Z') . '</Created>' . "\n";
        $xml .= '</DocumentProperties>' . "\n";

        // Styles
        $xml .= '<Styles>' . "\n";
        $xml .= '<Style ss:ID="HeaderStyle">' . "\n";
        $xml .= '<Font ss:Bold="1" ss:Size="12"/>' . "\n";
        $xml .= '<Interior ss:Color="#1B4F72" ss:Pattern="Solid"/>' . "\n";
        $xml .= '<Font ss:Color="#FFFFFF"/>' . "\n";
        $xml .= '</Style>' . "\n";
        $xml .= '<Style ss:ID="TitleStyle">' . "\n";
        $xml .= '<Font ss:Bold="1" ss:Size="16"/>' . "\n";
        $xml .= '</Style>' . "\n";
        $xml .= '<Style ss:ID="CurrencyStyle">' . "\n";
        $xml .= '<NumberFormat ss:Format="Currency"/>' . "\n";
        $xml .= '</Style>' . "\n";
        $xml .= '</Styles>' . "\n";

        // Worksheet
        $xml .= '<Worksheet ss:Name="' . htmlspecialchars($data['title']) . '">' . "\n";
        $xml .= '<Table>' . "\n";

        // Title row
        $xml .= '<Row>' . "\n";
        $xml .= '<Cell ss:StyleID="TitleStyle"><Data ss:Type="String">' . htmlspecialchars($data['title']) . '</Data></Cell>' . "\n";
        $xml .= '</Row>' . "\n";

        // Subtitle if exists
        if (isset($data['subtitle'])) {
            $xml .= '<Row>' . "\n";
            $xml .= '<Cell><Data ss:Type="String">' . htmlspecialchars($data['subtitle']) . '</Data></Cell>' . "\n";
            $xml .= '</Row>' . "\n";
        }

        // Empty row
        $xml .= '<Row></Row>' . "\n";

        // Header row
        $xml .= '<Row>' . "\n";
        foreach ($data['headers'] as $header) {
            $xml .= '<Cell ss:StyleID="HeaderStyle"><Data ss:Type="String">' . htmlspecialchars($header) . '</Data></Cell>' . "\n";
        }
        $xml .= '</Row>' . "\n";

        // Data rows
        foreach ($data['rows'] as $row) {
            $xml .= '<Row>' . "\n";
            foreach ($row as $cell) {
                $cellValue = $cell ?? '';
                $dataType = is_numeric($cellValue) ? 'Number' : 'String';
                $styleId = is_numeric($cellValue) && strpos($cell, '.') !== false ? 'CurrencyStyle' : '';
                
                $xml .= '<Cell' . ($styleId ? ' ss:StyleID="' . $styleId . '"' : '') . '>';
                $xml .= '<Data ss:Type="' . $dataType . '">' . htmlspecialchars($cellValue) . '</Data>';
                $xml .= '</Cell>' . "\n";
            }
            $xml .= '</Row>' . "\n";
        }

        $xml .= '</Table>' . "\n";
        $xml .= '</Worksheet>' . "\n";
        $xml .= '</Workbook>' . "\n";

        return $xml;
    }

    private function calculatePercentage($value, $total): string
    {
        if ($total == 0) return '0%';
        return number_format(($value / $total) * 100, 1) . '%';
    }

    public function downloadExcel($content, $filename): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        return response()->stream(
            function() use ($content) {
                echo $content;
            },
            200,
            $headers
        );
    }

    public function generateInventoryExcel($inventory, $filename = null): string
    {
        $filename = $filename ?? 'inventory_report_' . now()->format('Y_m_d_H_i_s') . '.xlsx';
        
        $data = [
            'title' => 'Inventory Report',
            'headers' => [
                'Produce Type', 'Branch', 'Total Quantity', 'Available Quantity', 
                'Reserved Quantity', 'Minimum Stock', 'Stock Status'
            ],
            'rows' => []
        ];

        foreach ($inventory as $item) {
            $data['rows'][] = [
                $item->produceType->name,
                $item->branch->name,
                $item->quantity,
                $item->available_quantity,
                $item->reserved_quantity,
                $item->minimum_stock,
                ucfirst(str_replace('_', ' ', $item->stock_status)),
            ];
        }

        return $this->createExcelFile($data, $filename);
    }
}