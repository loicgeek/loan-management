<?php

namespace App\Notifications;

use App\Models\LoanRepayment;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class PaymentRecordedNotification extends Notification
{
    use Queueable;

    public function __construct(public LoanRepayment $repayment)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'repayment_id' => $this->repayment->id,
            'loan_id' => $this->repayment->loan_id,
            'amount' => $this->repayment->paid_amount,
            'due_date' => $this->repayment->due_date,
            'message' => "Votre paiement de " . number_format($this->repayment->paid_amount, 0, ',', ' ') . 
                        " FCFA a été enregistré pour l'échéance du " . 
                        $this->repayment->due_date->format('d/m/Y') . ".",
        ];
    }
}
