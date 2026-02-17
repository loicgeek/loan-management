@extends('layouts.admin')

@section('title', 'Détails du prêt')

@section('content')
<div class="max-w-5xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
        </a>
    </div>

    <div class="bg-white shadow rounded-lg overflow-hidden">
        <div class="px-4 py-5 sm:px-6 bg-gray-50 border-b border-gray-200">
            <div class="flex justify-between items-center">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Détails du prêt #{{ $loan->id }}</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Demandé le {{ $loan->created_at->format('d/m/Y à H:i') }}
                    </p>
                </div>
                @if($loan->withdrawal_code && $loan->user_id == Auth::user()->id)
                <div>
                    <p class="text-sm text-gray-500">Code de retrait</p>
                    <p class="text-xl font-semibold text-green-600">{{ $loan->withdrawal_code }}</p>
                </div>
                @endif
                <span class="px-3 py-1 text-sm font-semibold rounded-full {{ $loan->getStatusBadgeClass() }}">
                    {{ $loan->getStatusLabel() }}
                </span>
            </div>
        </div>

        <div class="px-4 py-5 sm:p-6">
            <!-- Loan Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-3">Informations du prêt</h4>
                    <dl class="space-y-2">
                        <div>
                            <dt class="text-sm text-gray-600">Montant</dt>
                            <dd class="text-lg font-semibold text-gray-900">{{ number_format($loan->amount, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-600">Durée</dt>
                            <dd class="text-sm text-gray-900">{{ $loan->duration_months }} mois</dd>
                        </div>
                        @if($loan->monthly_payment)
                        <div>
                            <dt class="text-sm text-gray-600">Mensualité</dt>
                            <dd class="text-sm text-gray-900">{{ number_format($loan->monthly_payment, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        @endif
                        @if($loan->remaining_balance !== null)
                        <div>
                            <dt class="text-sm text-gray-600">Reste à payer</dt>
                            <dd class="text-sm font-semibold text-orange-600">{{ number_format($loan->remaining_balance, 0, ',', ' ') }} FCFA</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <div>
                    <h4 class="text-sm font-medium text-gray-500 mb-3">Motif</h4>
                    <p class="text-sm text-gray-700 bg-gray-50 p-3 rounded">{{ $loan->reason }}</p>
                </div>
            </div>

            <!-- Status Messages -->
            @if($loan->rejection_reason)
            <div class="mb-6 bg-red-50 border border-red-200 rounded-md p-4">
                <h4 class="text-sm font-medium text-red-800 mb-2">Motif du rejet</h4>
                <p class="text-sm text-red-700">{{ $loan->rejection_reason }}</p>
            </div>
            @endif

            @if($loan->additional_info)
            <div class="mb-6 bg-orange-50 border border-orange-200 rounded-md p-4">
                <h4 class="text-sm font-medium text-orange-800 mb-2">Information complémentaire demandée</h4>
                <p class="text-sm text-orange-700">{{ $loan->additional_info }}</p>
            </div>
            @endif

            <!-- Repayment Schedule -->
            @if($loan->repayments->isNotEmpty())
            <div class="mt-6">
                <h4 class="text-sm font-medium text-gray-900 mb-3">Plan de remboursement</h4>
                
                <div class="mb-4">
                    <div class="flex justify-between text-sm text-gray-600 mb-1">
                        <span>Progression du remboursement</span>
                        <span>{{ number_format($loan->getProgressPercentage(), 1) }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                        <div class="bg-blue-600 h-2.5 rounded-full transition-all" style="width: {{ $loan->getProgressPercentage() }}%"></div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Échéance</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payé</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date de paiement</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($loan->repayments as $repayment)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $repayment->due_date->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($repayment->amount, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ number_format($repayment->paid_amount, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($repayment->isPaid())
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            Payé
                                        </span>
                                    @elseif($repayment->isOverdue())
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                            En retard
                                        </span>
                                    @else
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            En attente
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $repayment->paid_date ? $repayment->paid_date->format('d/m/Y') : '-' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <!-- Processing Info -->
            @if($loan->processed_at)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-sm text-gray-500">
                    Traité le {{ $loan->processed_at->format('d/m/Y à H:i') }}
                    @if($loan->processedBy)
                        par {{ $loan->processedBy->name }}
                    @endif
                </p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
