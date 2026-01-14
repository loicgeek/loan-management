@extends('layouts.app')

@section('title', 'Échéances en retard')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">Échéances en retard</h2>
            <p class="mt-1 text-sm text-gray-500">Paiements dont la date d'échéance est dépassée</p>
        </div>
        <a href="{{ route('hr.repayments.index') }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
            <i class="fas fa-arrow-left mr-2"></i>
            Retour aux remboursements
        </a>
    </div>

    <!-- Alert Card -->
    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
            </div>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800">
                    Attention : {{ $overdueRepayments->total() }} échéance(s) en retard
                </h3>
                <div class="mt-2 text-sm text-red-700">
                    <p>Montant total en retard : <span class="font-semibold">{{ number_format($totalOverdueAmount, 0, ',', ' ') }} FCFA</span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Overdue Repayments Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($overdueRepayments->isEmpty())
            <div class="px-4 py-12 text-center">
                <i class="fas fa-check-circle text-4xl text-green-300 mb-3"></i>
                <p class="text-gray-500">Aucune échéance en retard</p>
                <p class="text-sm text-gray-400 mt-2">Tous les paiements sont à jour !</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employé</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prêt</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Échéance</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Retard</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($overdueRepayments as $repayment)
                        <tr class="bg-red-50 hover:bg-red-100">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $repayment->loan->user->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $repayment->loan->user->email }}</div>
                                        <div class="text-sm text-gray-500">{{ $repayment->loan->user->department->name }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <a href="{{ route('hr.loans.show', $repayment->loan) }}" 
                                   class="text-blue-600 hover:text-blue-900 font-medium">
                                    #{{ $repayment->loan_id }}
                                </a>
                                <div class="text-xs text-gray-500">
                                    Montant prêt: {{ number_format($repayment->loan->amount, 0, ',', ' ') }} FCFA
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $repayment->due_date->format('d/m/Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                    {{ $repayment->due_date->diffForHumans() }}
                                </span>
                                <div class="text-xs text-gray-500 mt-1">
                                    {{ now()->diffInDays($repayment->due_date) }} jour(s)
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($repayment->amount, 0, ',', ' ') }} FCFA
                                </div>
                                @if($repayment->paid_amount > 0)
                                    <div class="text-xs text-gray-500">
                                        Payé: {{ number_format($repayment->paid_amount, 0, ',', ' ') }}
                                    </div>
                                    <div class="text-xs text-orange-600 font-medium">
                                        Reste: {{ number_format($repayment->amount - $repayment->paid_amount, 0, ',', ' ') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                <button type="button" 
                                        onclick="openPaymentModal({{ $repayment->id }}, {{ $repayment->amount }})"
                                        class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-check-circle"></i> Marquer payé
                                </button>
                                <a href="{{ route('hr.loans.show', $repayment->loan) }}" 
                                   class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-eye"></i> Voir prêt
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($overdueRepayments->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $overdueRepayments->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<!-- Payment Modal (réutilisé depuis index.blade.php) -->
<div id="payment-modal" class="hidden fixed z-10 inset-0 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closePaymentModal()"></div>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form id="payment-form" method="POST" action="">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Enregistrer le paiement</h3>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Montant de l'échéance</label>
                            <p id="total-amount" class="text-2xl font-bold text-gray-900 mt-1"></p>
                        </div>

                        <div>
                            <label for="paid_amount" class="block text-sm font-medium text-gray-700">
                                Montant payé (FCFA)
                            </label>
                            <input type="number" 
                                   name="paid_amount" 
                                   id="paid_amount"
                                   step="0.01"
                                   class="mt-1 px-2 py-3 bg-gray-50 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                   placeholder="Laisser vide pour paiement complet">
                            <p class="mt-1 text-sm text-gray-500">Laisser vide pour enregistrer le paiement complet</p>
                        </div>

                        <div>
                            <label for="payment_note" class="block text-sm font-medium text-gray-700">
                                Note (optionnel)
                            </label>
                            <textarea name="payment_note" 
                                      id="payment_note" 
                                      rows="2"
                                      class="mt-1 px-2 py-3 bg-gray-50 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                                      placeholder="Remarques sur ce paiement..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 sm:ml-3 sm:w-auto sm:text-sm">
                        <i class="fas fa-check mr-2"></i>Confirmer le paiement
                    </button>
                    <button type="button" onclick="closePaymentModal()" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openPaymentModal(repaymentId, amount) {
        document.getElementById('payment-modal').classList.remove('hidden');
        document.getElementById('payment-form').action = `/hr/repayments/${repaymentId}/mark-paid`;
        document.getElementById('total-amount').textContent = amount.toLocaleString('fr-FR') + ' FCFA';
        document.getElementById('paid_amount').value = '';
        document.getElementById('paid_amount').setAttribute('max', amount);
        document.getElementById('payment_note').value = '';
    }

    function closePaymentModal() {
        document.getElementById('payment-modal').classList.add('hidden');
    }

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePaymentModal();
        }
    });
</script>
@endpush
@endsection
