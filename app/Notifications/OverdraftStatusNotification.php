<?php

namespace App\Notifications;

use App\Models\Overdraft;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OverdraftStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Overdraft $overdraft,
        public ?string $withdrawalCode = null
    ) {
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toDatabase($notifiable): array
    {
        $data = [
            'overdraft_id' => $this->overdraft->id,
            'status' => $this->overdraft->status,
            'amount' => $this->overdraft->amount,
        ];

        $message = match($this->overdraft->status) {
            'approved' => "Votre demande de découvert de " . number_format($this->overdraft->amount, 0, ',', ' ') . 
                         " FCFA a été approuvée. Code de retrait: {$this->withdrawalCode}",
            'rejected' => "Votre demande de découvert a été rejetée. Raison: {$this->overdraft->rejection_reason}",
            'withdrawn' => "Votre découvert de " . number_format($this->overdraft->amount, 0, ',', ' ') . 
                          " FCFA a été retiré avec succès.",
            'repaid' => "Votre découvert a été remboursé. Merci!",
            default => "Statut de votre découvert mis à jour.",
        };

        $data['message'] = $message;

        if ($this->withdrawalCode) {
            $data['withdrawal_code'] = $this->withdrawalCode;
        }

        return $data;
    }
}
