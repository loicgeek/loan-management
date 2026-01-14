@extends('layouts.app')

@section('title', 'Gestion des remboursements')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Gestion des remboursements</h2>
        <a href="{{ route('hr.repayments.export', ['month' => now()->month, 'year' => now()->year]) }}" 
           class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
            <i class="fas fa-download mr-2"></i>
            Exporter CSV
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-md p-3">
                        <i class="fas fa-clock text-2xl text-yellow-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">En attente ce mois</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['pending_this_month'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-100 rounded-md p-3">
                        <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">En retard</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['overdue'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-md p-3">
                        <i class="fas fa-money-bill-wave text-2xl text-blue-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Montant en attente</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ number_format($stats['total_pending_amount'], 0, ',', ' ') }}</dd>
                            <dd class="text-xs text-gray-500">FCFA</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-md p-3">
                        <i class="fas fa-check-circle text-2xl text-green-600"></i>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Payés ce mois</dt>
                            <dd class="text-3xl font-semibold text-gray-900">{{ $stats['paid_this_month'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white shadow rounded-lg p-4">
        <form method="GET" action="{{ route('hr.repayments.index') }}" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <select name="status" class="w-full px-2 py-3 bg-gray-50 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Tous les statuts</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>En attente</option>
                    <option value="paid" {{ request('status') == 'paid' ? 'selected' : '' }}>Payé</option>
                    <option value="overdue" {{ request('status') == 'overdue' ? 'selected' : '' }}>En retard</option>
                </select>
            </div>
            <div class="min-w-[150px]">
                <select name="month" class="w-full px-2 py-3 bg-gray-50 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Tous les mois</option>
                    @for($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month', now()->month) == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">
                <i class="fas fa-filter mr-2"></i>Filtrer
            </button>
            @if(request()->hasAny(['status', 'month']))
                <a href="{{ route('hr.repayments.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium">
                    Réinitialiser
                </a>
            @endif
        </form>
    </div>

    <!-- Quick Actions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-sm font-medium text-blue-900">Actions rapides</h3>
                <p class="text-sm text-blue-700 mt-1">Marquez plusieurs paiements en une fois</p>
            </div>
            <button onclick="document.getElementById('bulk-payment-form').submit()" 
                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">
                <i class="fas fa-check-double mr-2"></i>
                Marquer sélectionnés comme payés
            </button>
        </div>
    </div>

    <!-- Repayments Table -->
    <div class="bg-white shadow rounded-lg overflow-hidden">
        @if($repayments->isEmpty())
            <div class="px-4 py-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Aucun remboursement trouvé</p>
            </div>
        @else
            <form id="bulk-payment-form" method="POST" action="{{ route('hr.repayments.bulk-mark-paid') }}">
                @csrf
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left">
                                    <input type="checkbox" id="select-all" 
                                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employé</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prêt</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Échéance</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($repayments as $repayment)
                            <tr class="hover:bg-gray-50 {{ $repayment->isOverdue() ? 'bg-red-50' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(!$repayment->isPaid())
                                    <input type="checkbox" name="repayment_ids[]" value="{{ $repayment->id }}"
                                           class="repayment-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $repayment->loan->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $repayment->loan->user->department->name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    <a href="{{ route('hr.loans.show', $repayment->loan) }}" class="text-blue-600 hover:text-blue-900">
                                        Prêt #{{ $repayment->loan_id }}
                                    </a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $repayment->due_date->format('d/m/Y') }}
                                    @if($repayment->isOverdue())
                                        <span class="ml-2 text-xs text-red-600">({{ $repayment->due_date->diffForHumans() }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($repayment->amount, 0, ',', ' ') }} FCFA
                                    @if($repayment->paid_amount > 0 && !$repayment->isPaid())
                                        <div class="text-xs text-gray-500">Payé: {{ number_format($repayment->paid_amount, 0, ',', ' ') }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $repayment->getStatusBadgeClass() }}">
                                        {{ $repayment->getStatusLabel() }}
                                    </span>
                                    @if($repayment->paid_date)
                                        <div class="text-xs text-gray-500 mt-1">{{ $repayment->paid_date->format('d/m/Y') }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                    @if(!$repayment->isPaid())
                                        <button type="button" 
                                                onclick="openPaymentModal({{ $repayment->id }}, {{ $repayment->amount }})"
                                                class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-check-circle"></i> Marquer payé
                                        </button>
                                    @else
                                        <form method="POST" action="{{ route('hr.repayments.cancel', $repayment) }}" 
                                              class="inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir annuler ce paiement ?')">
                                            @csrf
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-undo"></i> Annuler
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>

            <!-- Pagination -->
            @if($repayments->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $repayments->links() }}
                </div>
            @endif
        @endif
    </div>
</div>

<!-- Payment Modal -->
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
    // Select all checkboxes
    document.getElementById('select-all').addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.repayment-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
    });

    // Payment modal functions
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

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closePaymentModal();
        }
    });
</script>
@endpush
@endsection
