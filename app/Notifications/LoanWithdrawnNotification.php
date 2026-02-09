<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LoanWithdrawnNotification extends Notification
{
    use Queueable;

    public function __construct(public Loan $loan)
    {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        return [
            'loan_id' => $this->loan->id,
            'amount' => $this->loan->amount,
            'withdrawal_code' => $this->loan->withdrawal_code,
            'withdrawn_at' => $this->loan->withdrawn_at,
            'message' => 'Votre prêt de ' . number_format($this->loan->amount, 0, ',', ' ') . 
                        ' FCFA a été retiré avec succès le ' . 
                        $this->loan->withdrawn_at->format('d/m/Y à H:i') . '.',
        ];
    }
}
