<?php

namespace App\Notifications;

use App\Models\Loan;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class LoanStatusNotification extends Notification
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
            'status' => $this->loan->status,
            'amount' => $this->loan->amount,
            'message' => $this->getMessage(),
        ];
    }

    private function getMessage(): string
    {
        return match($this->loan->status) {
            'approved' => 'Votre demande de prêt de ' . number_format($this->loan->amount, 0, ',', ' ') . ' FCFA a été approuvée.',
            'rejected' => 'Votre demande de prêt a été rejetée. Raison: ' . $this->loan->rejection_reason,
            'info_requested' => 'Information complémentaire requise pour votre demande de prêt.',
            'disbursed' => 'Votre prêt de ' . number_format($this->loan->amount, 0, ',', ' ') . ' FCFA a été décaissé.',
            'completed' => 'Félicitations! Votre prêt est entièrement remboursé.',
            default => 'Mise à jour de votre demande de prêt.',
        };
    }
}
