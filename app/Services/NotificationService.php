<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanRepayment;
use App\Models\Employee;
use App\Models\SalaryPayment;
use App\Models\Farmer;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class NotificationService
{
    public function sendLoanApprovalNotification(Loan $loan): bool
    {
        try {
            $farmer = $loan->farmer;
            $subject = "Loan Approved - {$loan->loan_number}";
            
            $data = [
                'farmer' => $farmer,
                'loan' => $loan,
                'message' => "Your loan application has been approved.",
            ];

            // Send to farmer if email exists
            if ($farmer->email) {
                Mail::send('emails.loan-approved', $data, function ($message) use ($farmer, $subject) {
                    $message->to($farmer->email, $farmer->full_name)
                            ->subject($subject);
                });
            }

            // Send SMS if phone exists
            if ($farmer->phone) {
                $smsMessage = "Dear {$farmer->full_name}, your loan {$loan->loan_number} of KSH " . number_format($loan->amount) . " has been approved.";
                $this->sendSMS($farmer->phone, $smsMessage);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send loan approval notification', [
                'loan_id' => $loan->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendLoanOverdueNotification(Loan $loan): bool
    {
        try {
            $farmer = $loan->farmer;
            $subject = "Loan Overdue - {$loan->loan_number}";
            
            $data = [
                'farmer' => $farmer,
                'loan' => $loan,
                'message' => "Your loan payment is overdue. Please make payment as soon as possible.",
            ];

            // Send to farmer if email exists
            if ($farmer->email) {
                Mail::send('emails.loan-overdue', $data, function ($message) use ($farmer, $subject) {
                    $message->to($farmer->email, $farmer->full_name)
                            ->subject($subject);
                });
            }

            // Send SMS
            if ($farmer->phone) {
                $smsMessage = "Dear {$farmer->full_name}, your loan {$loan->loan_number} is overdue. Balance: KSH " . number_format($loan->balance) . ". Please pay immediately.";
                $this->sendSMS($farmer->phone, $smsMessage);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send loan overdue notification', [
                'loan_id' => $loan->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendRepaymentReceiptNotification(LoanRepayment $repayment): bool
    {
        try {
            $farmer = $repayment->loan->farmer;
            $subject = "Payment Receipt - {$repayment->loan->loan_number}";
            
            $data = [
                'farmer' => $farmer,
                'loan' => $repayment->loan,
                'repayment' => $repayment,
                'message' => "Thank you for your payment.",
            ];

            // Send to farmer if email exists
            if ($farmer->email) {
                Mail::send('emails.repayment-receipt', $data, function ($message) use ($farmer, $subject) {
                    $message->to($farmer->email, $farmer->full_name)
                            ->subject($subject);
                });
            }

            // Send SMS
            if ($farmer->phone) {
                $smsMessage = "Payment received: KSH " . number_format($repayment->amount) . " for loan {$repayment->loan->loan_number}. Balance: KSH " . number_format($repayment->loan->balance) . ". Thank you!";
                $this->sendSMS($farmer->phone, $smsMessage);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send repayment receipt notification', [
                'repayment_id' => $repayment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendSalaryPaymentNotification(Employee $employee, SalaryPayment $payment): bool
    {
        try {
            $subject = "Salary Payment - {$payment->period}";
            
            $data = [
                'employee' => $employee,
                'payment' => $payment,
                'message' => "Your salary has been processed.",
            ];

            // Send to employee if email exists
            if ($employee->email) {
                Mail::send('emails.salary-payment', $data, function ($message) use ($employee, $subject) {
                    $message->to($employee->email, $employee->full_name)
                            ->subject($subject);
                });
            }

            // Send SMS
            if ($employee->phone) {
                $smsMessage = "Salary payment processed: KSH " . number_format($payment->amount) . " for {$payment->period}. Check your account.";
                $this->sendSMS($employee->phone, $smsMessage);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send salary payment notification', [
                'payment_id' => $payment->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendLowStockAlert($inventory): bool
    {
        try {
            // Send to branch managers and administrators
            $users = User::whereHas('role', function ($query) {
                $query->whereIn('name', ['administrator', 'branch_manager']);
            })->get();

            $subject = "Low Stock Alert - {$inventory->produceType->name}";
            
            foreach ($users as $user) {
                if ($user->email) {
                    $data = [
                        'user' => $user,
                        'inventory' => $inventory,
                        'message' => "Stock is running low and requires immediate attention.",
                    ];

                    Mail::send('emails.low-stock-alert', $data, function ($message) use ($user, $subject) {
                        $message->to($user->email, $user->name)
                                ->subject($subject);
                    });
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send low stock alert', [
                'inventory_id' => $inventory->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendDailyReportNotification($reportData): bool
    {
        try {
            // Send to administrators
            $users = User::whereHas('role', function ($query) {
                $query->where('name', 'administrator');
            })->get();

            $subject = "Daily Report - " . now()->format('Y-m-d');
            
            foreach ($users as $user) {
                if ($user->email) {
                    $data = [
                        'user' => $user,
                        'reportData' => $reportData,
                        'date' => now()->format('Y-m-d'),
                    ];

                    Mail::send('emails.daily-report', $data, function ($message) use ($user, $subject) {
                        $message->to($user->email, $user->name)
                                ->subject($subject);
                    });
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send daily report notification', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendBulkNotification($users, $subject, $template, $data): bool
    {
        try {
            foreach ($users as $user) {
                if ($user->email) {
                    $notificationData = array_merge($data, ['user' => $user]);
                    
                    Mail::send("emails.{$template}", $notificationData, function ($message) use ($user, $subject) {
                        $message->to($user->email, $user->name ?? $user->full_name)
                                ->subject($subject);
                    });
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send bulk notification', [
                'template' => $template,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    private function sendSMS($phoneNumber, $message): bool
    {
        try {
            // SMS integration would go here
            // For now, we'll just log the SMS
            Log::info('SMS sent', [
                'phone' => $phoneNumber,
                'message' => $message
            ]);

            // In production, you would integrate with SMS providers like:
            // - Twilio
            // - Africa's Talking
            // - Safaricom SMS API
            // - etc.

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send SMS', [
                'phone' => $phoneNumber,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendLoanReminderNotifications(): int
    {
        $sentCount = 0;
        
        // Get loans due in 3 days
        $upcomingDueLoans = Loan::whereIn('status', ['active', 'partial'])
            ->whereBetween('due_date', [now()->addDays(3)->startOfDay(), now()->addDays(3)->endOfDay()])
            ->get();

        foreach ($upcomingDueLoans as $loan) {
            if ($this->sendLoanReminderNotification($loan)) {
                $sentCount++;
            }
        }

        return $sentCount;
    }

    private function sendLoanReminderNotification(Loan $loan): bool
    {
        try {
            $farmer = $loan->farmer;
            $subject = "Loan Payment Reminder - {$loan->loan_number}";
            
            $data = [
                'farmer' => $farmer,
                'loan' => $loan,
                'message' => "Your loan payment is due soon.",
            ];

            // Send email reminder
            if ($farmer->email) {
                Mail::send('emails.loan-reminder', $data, function ($message) use ($farmer, $subject) {
                    $message->to($farmer->email, $farmer->full_name)
                            ->subject($subject);
                });
            }

            // Send SMS reminder
            if ($farmer->phone) {
                $smsMessage = "Reminder: Your loan {$loan->loan_number} of KSH " . number_format($loan->balance) . " is due on " . $loan->due_date->format('d/m/Y') . ".";
                $this->sendSMS($farmer->phone, $smsMessage);
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send loan reminder notification', [
                'loan_id' => $loan->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function sendOverdueLoansNotifications(): int
    {
        $sentCount = 0;
        
        // Get overdue loans
        $overdueLoans = Loan::whereIn('status', ['active', 'partial'])
            ->where('due_date', '<', now())
            ->get();

        foreach ($overdueLoans as $loan) {
            if ($this->sendLoanOverdueNotification($loan)) {
                $sentCount++;
                
                // Update loan status to overdue
                $loan->update(['status' => 'overdue']);
            }
        }

        return $sentCount;
    }

    public function sendBirthdayNotifications(): int
    {
        $sentCount = 0;
        
        // Get employees with birthdays today
        $birthdayEmployees = Employee::whereMonth('hire_date', now()->month)
            ->whereDay('hire_date', now()->day)
            ->where('status', 'active')
            ->get();

        foreach ($birthdayEmployees as $employee) {
            if ($this->sendWorkAnniversaryNotification($employee)) {
                $sentCount++;
            }
        }

        return $sentCount;
    }

    private function sendWorkAnniversaryNotification(Employee $employee): bool
    {
        try {
            $yearsWorked = $employee->hire_date->diffInYears(now());
            $subject = "Work Anniversary - {$yearsWorked} Years";
            
            $data = [
                'employee' => $employee,
                'yearsWorked' => $yearsWorked,
                'message' => "Congratulations on your work anniversary!",
            ];

            // Send to employee
            if ($employee->email) {
                Mail::send('emails.work-anniversary', $data, function ($message) use ($employee, $subject) {
                    $message->to($employee->email, $employee->full_name)
                            ->subject($subject);
                });
            }

            // Notify HR/Managers
            $managers = User::whereHas('role', function ($query) {
                $query->whereIn('name', ['administrator', 'branch_manager']);
            })->get();

            foreach ($managers as $manager) {
                if ($manager->email) {
                    Mail::send('emails.work-anniversary-manager', $data, function ($message) use ($manager, $subject) {
                        $message->to($manager->email, $manager->name)
                                ->subject($subject);
                    });
                }
            }

            return true;
        } catch (\Exception $e) {
            Log::error('Failed to send work anniversary notification', [
                'employee_id' => $employee->id,
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}