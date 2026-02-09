@extends('layouts.admin')

@section('title', 'Examiner le prêt')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('hr.dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Loan Details -->
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="px-4 py-5 sm:px-6 bg-gray-50 border-b border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h3 class="text-lg leading-6 font-medium text-gray-900">Prêt #{{ $loan->id }}</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                Demandé le {{ $loan->created_at->format('d/m/Y à H:i') }}
                            </p>
                        </div>
                        <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $loan->getStatusBadgeClass() }}">
                            {{ $loan->getStatusLabel() }}
                        </span>
                    </div>
                </div>

                <div class="px-4 py-5 sm:p-6">
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div>
                            <p class="text-sm text-gray-500">Montant demandé</p>
                            <p class="text-2xl font-bold text-gray-900">{{ number_format($loan->amount, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Durée</p>
                            <p class="text-2xl font-bold text-gray-900">{{ $loan->duration_months }} mois</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Mensualité</p>
                            <p class="text-lg font-semibold text-gray-900">{{ number_format($loan->amount / $loan->duration_months, 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>

                    <div class="mb-6">
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Motif du prêt</h4>
                        <div class="bg-gray-50 p-4 rounded-md">
                            <p class="text-sm text-gray-700">{{ $loan->reason }}</p>
                        </div>
                    </div>

                    @if($loan->rejection_reason)
                        <div class="bg-red-50 border border-red-200 rounded-md p-4">
                            <h4 class="text-sm font-medium text-red-800 mb-2">Motif du rejet</h4>
                            <p class="text-sm text-red-700">{{ $loan->rejection_reason }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Repayment Schedule (if exists) -->
            @if($loan->repayments->isNotEmpty())
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Plan de remboursement</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Échéance</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($loan->repayments->take(5) as $repayment)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $repayment->due_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($repayment->amount, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($repayment->isPaid())
                                        <span class="px-2 text-xs font-semibold rounded-full bg-green-100 text-green-800">Payé</span>
                                    @else
                                        <span class="px-2 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">En attente</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @if($loan->repayments->count() > 5)
                        <div class="px-4 py-3 bg-gray-50 text-center text-sm text-gray-500">
                            Et {{ $loan->repayments->count() - 5 }} autres échéances...
                        </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <!-- Employee Info -->
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Employé</h3>
                </div>
                <div class="px-4 py-5 sm:p-6">
                    <div class="space-y-3">
                        <div>
                            <p class="text-sm text-gray-500">Nom</p>
                            <p class="text-sm font-medium text-gray-900">{{ $loan->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Email</p>
                            <p class="text-sm text-gray-900">{{ $loan->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Département</p>
                            <p class="text-sm text-gray-900">{{ $loan->user->department->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Ancienneté</p>
                            <p class="text-sm text-gray-900">{{ $loan->user->getAnciennetyInYears() }} ans {{ $loan->user->getAnciennetyInMonths() % 12 }} mois</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Salaire mensuel</p>
                            <p class="text-sm font-medium text-gray-900">{{ number_format($loan->user->monthly_salary, 0, ',', ' ') }} FCFA</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Montant maximum autorisé</p>
                            <p class="text-sm font-medium text-green-600">{{ number_format($loan->user->getMaxLoanAmount(), 0, ',', ' ') }} FCFA</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            @if($loan->isPending())
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Actions</h3>
                </div>
                <div class="px-4 py-5 sm:p-6 space-y-3">
                    <!-- Approve -->
                    <form method="POST" action="{{ route('hr.loans.approve', $loan) }}" 
                          onsubmit="return confirm('Êtes-vous sûr de vouloir approuver ce prêt ?')">
                        @csrf
                        <button type="submit" class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700">
                            <i class="fas fa-check mr-2"></i> Approuver le prêt
                        </button>
                    </form>

                    <!-- Request Info -->
                    <button onclick="document.getElementById('info-modal').classList.remove('hidden')" 
                            class="w-full flex justify-center py-2 px-4 border border-orange-300 rounded-md shadow-sm text-sm font-medium text-orange-700 bg-white hover:bg-orange-50">
                        <i class="fas fa-info-circle mr-2"></i> Demander des infos
                    </button>

                    <!-- Reject -->
                    <button onclick="document.getElementById('reject-modal').classList.remove('hidden')" 
                            class="w-full flex justify-center py-2 px-4 border border-red-300 rounded-md shadow-sm text-sm font-medium text-red-700 bg-white hover:bg-red-50">
                        <i class="fas fa-times mr-2"></i> Rejeter le prêt
                    </button>
                </div>
            </div>
            @endif

            @if($loan->processed_at)
            <div class="bg-gray-50 rounded-lg p-4">
                <p class="text-sm text-gray-500">
                    Traité le {{ $loan->processed_at->format('d/m/Y à H:i') }}
                    @if($loan->processedBy)
                        par <span class="font-medium">{{ $loan->processedBy->name }}</span>
                    @endif
                </p>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div id="reject-modal" class="hidden fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="document.getElementById('reject-modal').classList.add('hidden')"></div>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="{{ route('hr.loans.reject', $loan) }}">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Rejeter le prêt</h3>
                    <div>
                        <label for="rejection_reason" class="block text-sm font-medium text-gray-700">Motif du rejet</label>
                        <textarea name="rejection_reason" id="rejection_reason" rows="4" required 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm"></textarea>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Rejeter
                    </button>
                    <button type="button" onclick="document.getElementById('reject-modal').classList.add('hidden')" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Info Request Modal -->
<div id="info-modal" class="hidden fixed z-10 inset-0 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="document.getElementById('info-modal').classList.add('hidden')"></div>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <form method="POST" action="{{ route('hr.loans.request-info', $loan) }}">
                @csrf
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Demander des informations complémentaires</h3>
                    <div>
                        <label for="info_message" class="block text-sm font-medium text-gray-700">Message pour l'employé</label>
                        <textarea name="info_message" id="info_message" rows="4" required 
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-orange-500 focus:ring-orange-500 sm:text-sm"></textarea>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="submit" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-700 sm:ml-3 sm:w-auto sm:text-sm">
                        Envoyer
                    </button>
                    <button type="button" onclick="document.getElementById('info-modal').classList.add('hidden')" 
                            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 sm:mt-0 sm:w-auto sm:text-sm">
                        Annuler
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
