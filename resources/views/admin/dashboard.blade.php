@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Vue d\'ensemble')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-blue-100">
                    <i class="fas fa-users text-2xl text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Utilisateurs</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_users'] }}</p>
                    <p class="text-xs text-gray-500">{{ $stats['active_users'] }} actifs</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-green-100">
                    <i class="fas fa-building text-2xl text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Départements</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_departments'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-yellow-100">
                    <i class="fas fa-file-invoice-dollar text-2xl text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Prêts totaux</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_loans'] }}</p>
                    <p class="text-xs text-gray-500">{{ $stats['pending_loans'] }} en attente</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-purple-100">
                    <i class="fas fa-money-bill-wave text-2xl text-purple-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total décaissé</p>
                    <p class="text-xl font-bold text-gray-900">{{ number_format($stats['total_disbursed'], 0, ',', ' ') }}</p>
                    <p class="text-xs text-gray-500">FCFA</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-orange-100">
                    <i class="fas fa-hourglass-half text-2xl text-orange-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">En attente de retrait</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['pending_withdrawals'] }}</p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center">
                <div class="p-3 rounded-full bg-teal-100">
                    <i class="fas fa-hand-holding-usd text-2xl text-teal-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Prêts actifs</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $stats['active_loans'] }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Users by Role Chart -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Utilisateurs par rôle</h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                @foreach($usersByRole as $roleData)
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <span class="px-3 py-1 text-sm rounded-full 
                            {{ $roleData->role == 'admin' ? 'bg-purple-100 text-purple-800' : '' }}
                            {{ $roleData->role == 'hr' ? 'bg-blue-100 text-blue-800' : '' }}
                            {{ $roleData->role == 'cashier' ? 'bg-green-100 text-green-800' : '' }}
                            {{ $roleData->role == 'finance' ? 'bg-yellow-100 text-yellow-800' : '' }}
                            {{ $roleData->role == 'employee' ? 'bg-gray-100 text-gray-800' : '' }}">
                            {{ ucfirst($roleData->role) }}
                        </span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-48 bg-gray-200 rounded-full h-2 mr-3">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($roleData->count / $stats['total_users']) * 100 }}%"></div>
                        </div>
                        <span class="text-sm font-semibold text-gray-900">{{ $roleData->count }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Loans -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h3 class="text-lg font-semibold">Prêts récents</h3>
            <a href="{{ route('hr.loans') }}" class="text-sm text-blue-600 hover:text-blue-800">
                Voir tout <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        @if($recentLoans->isEmpty())
            <div class="px-6 py-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Aucun prêt</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durée</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Statut</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($recentLoans as $loan)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $loan->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $loan->user->department->name }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                {{ number_format($loan->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $loan->duration_months }} mois
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full {{ $loan->getStatusBadgeClass() }}">
                                    {{ $loan->getStatusLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $loan->created_at->format('d/m/Y') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
