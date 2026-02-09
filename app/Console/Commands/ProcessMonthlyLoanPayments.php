<?php

namespace App\Console\Commands;

use App\Models\LoanRepayment;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ProcessMonthlyLoanPayments extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'loans:process-payments 
                            {--date= : Date de traitement (Y-m-d), par défaut aujourd\'hui}
                            {--dry-run : Simulation sans enregistrer les paiements}';

    /**
     * The console command description.
     */
    protected $description = 'Traiter automatiquement les paiements mensuels des prêts (déduction sur salaire)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $date = $this->option('date') ? now()->parse($this->option('date')) : now();
        $dryRun = $this->option('dry-run');

        $this->info("=== Traitement des paiements pour le " . $date->format('d/m/Y') . " ===");
        
        if ($dryRun) {
            $this->warn("MODE SIMULATION - Aucun paiement ne sera enregistré");
        }

        // Récupérer les échéances du jour
        $repayments = LoanRepayment::where('status', 'pending')
            ->whereDate('due_date', '<=', $date)
            ->with('loan.user')
            ->get();

        if ($repayments->isEmpty()) {
            $this->info("Aucune échéance à traiter pour cette date.");
            return Command::SUCCESS;
        }

        $this->info("Échéances trouvées : " . $repayments->count());

        $processed = 0;
        $failed = 0;
        $totalAmount = 0;

        $this->output->progressStart($repayments->count());

        foreach ($repayments as $repayment) {
            try {
                DB::beginTransaction();

                $user = $repayment->loan->user;
                
                // Vérifier que l'employé est actif
                if (!$user->is_active) {
                    $this->warn("⚠️  #{$repayment->id} - {$user->name} : Compte inactif");
                    $failed++;
                    $this->output->progressAdvance();
                    continue;
                }

                // Vérifier que le salaire est suffisant
                if ($user->monthly_salary < $repayment->amount) {
                    $this->warn("⚠️  #{$repayment->id} - {$user->name} : Salaire insuffisant");
                    $failed++;
                    $this->output->progressAdvance();
                    continue;
                }

                if (!$dryRun) {
                    // Marquer comme payé
                    $repayment->markAsPaid();

                    // Logger l'opération
                    Log::info("Paiement automatique traité", [
                        'repayment_id' => $repayment->id,
                        'user_id' => $user->id,
                        'amount' => $repayment->amount,
                        'date' => $date->toDateString(),
                    ]);
                }

                $processed++;
                $totalAmount += $repayment->amount;

                DB::commit();

            } catch (\Exception $e) {
                DB::rollBack();
                $this->error("❌ Erreur pour l'échéance #{$repayment->id}: " . $e->getMessage());
                $failed++;
            }

            $this->output->progressAdvance();
        }

        $this->output->progressFinish();

        // Résumé
        $this->newLine();
        $this->info("=== RÉSUMÉ ===");
        $this->table(
            ['Statistique', 'Valeur'],
            [
                ['Total échéances', $repayments->count()],
                ['✅ Traités avec succès', $processed],
                ['❌ Échecs', $failed],
                ['💰 Montant total', number_format($totalAmount, 0, ',', ' ') . ' FCFA'],
            ]
        );

        if ($dryRun) {
            $this->warn("⚠️  SIMULATION UNIQUEMENT - Aucun paiement n'a été enregistré");
        }

        // Vérifier les retards et mettre à jour les statuts
        if (!$dryRun) {
            $this->info("Mise à jour des statuts en retard...");
            $overdueCount = $this->updateOverdueStatus();
            $this->info("$overdueCount échéance(s) marquée(s) comme en retard");
        }

        return Command::SUCCESS;
    }

    /**
     * Mettre à jour les statuts des échéances en retard
     */
    private function updateOverdueStatus(): int
    {
        return LoanRepayment::where('status', 'pending')
            ->where('due_date', '<', now())
            ->update(['status' => 'overdue']);
    }
}
