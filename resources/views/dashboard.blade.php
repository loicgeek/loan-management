@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-900">Bienvenue, {{ $user->name }}</h2>
        @if($eligibility['eligible'])
            <a href="{{ route('loans.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                <i class="fas fa-plus mr-2"></i>
                Nouvelle demande
            </a>
        @endif
    </div>

    <!-- Eligibility Card -->
    <div class="bg-white overflow-hidden shadow rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-12 w-12 rounded-full flex items-center justify-center {{ $eligibility['eligible'] ? 'bg-green-100' : 'bg-red-100' }}">
                        <i class="fas {{ $eligibility['eligible'] ? 'fa-check' : 'fa-times' }} text-2xl {{ $eligibility['eligible'] ? 'text-green-600' : 'text-red-600' }}"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">
                            Éligibilité au prêt
                        </dt>
                        <dd class="mt-1">
                            @if($eligibility['eligible'])
                                <div class="text-lg font-semibold text-green-600">Vous êtes éligible</div>
                                <div class="text-sm text-gray-600 mt-1">
                                    Montant maximum : <span class="font-semibold">{{ number_format($eligibility['max_amount'], 0, ',', ' ') }} FCFA</span>
                                </div>
                            @else
                                <div class="text-lg font-semibold text-red-600">Non éligible</div>
                                <ul class="text-sm text-gray-600 mt-1 list-disc list-inside">
                                    @foreach($eligibility['errors'] as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <!-- Current Loan -->
    @if($currentLoan)
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Prêt en cours</h3>
        </div>
        <div class="px-4 py-5 sm:p-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                <div>
                    <p class="text-sm text-gray-500">Montant initial</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($currentLoan->amount, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Reste à payer</p>
                    <p class="text-xl font-semibold text-orange-600">{{ number_format($currentLoan->remaining_balance, 0, ',', ' ') }} FCFA</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Mensualité</p>
                    <p class="text-xl font-semibold text-gray-900">{{ number_format($currentLoan->monthly_payment, 0, ',', ' ') }} FCFA</p>
                </div>
                @if($currentLoan->withdrawal_code)
                <div>
                    <p class="text-sm text-gray-500">Code de retrait</p>
                    <p class="text-xl font-semibold text-green-600">{{ $currentLoan->withdrawal_code }}</p>
                </div>
                @endif
            </div>

            <div class="mb-4">
                <div class="flex justify-between text-sm text-gray-600 mb-1">
                    <span>Progression</span>
                    <span>{{ number_format($currentLoan->getProgressPercentage(), 1) }}%</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2.5">
                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $currentLoan->getProgressPercentage() }}%"></div>
                </div>
            </div>

            <a href="{{ route('loans.show', $currentLoan) }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                Voir les détails <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
    </div>
    @endif

    <!-- Loan History -->
    @if($totalLoans->isNotEmpty())
    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Historique des demandes</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Montant</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Durée</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code de retrait</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Statut</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($totalLoans as $loan)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $loan['type'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ $loan['created_at']->format('d/m/Y') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($loan['amount'], 0, ',', ' ') }} FCFA
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $loan['duration_months'] }} mois
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            {{ $loan['withdrawal_code'] }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $loan['status_badge_class'] }}">
                                {{ $loan['status_label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm">
                            <a href="{{ route('loans.show', $loan['id']) }}" class="text-blue-600 hover:text-blue-900">Détails</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection
