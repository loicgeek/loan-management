@extends('layouts.admin')

@section('title', 'Historique des retraits')
@section('page-title', 'Historique des retraits')

@section('content')
<div class="space-y-6">
    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4">
        <form method="GET" class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" 
                       placeholder="Rechercher par nom..."
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            </div>
            <div class="min-w-[150px]">
                <input type="date" name="date" value="{{ request('date') }}"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
            </div>
            <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                <i class="fas fa-filter mr-2"></i>Filtrer
            </button>
            @if(request()->hasAny(['search', 'date']))
                <a href="{{ route('cashier.history') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                    Réinitialiser
                </a>
            @endif
        </form>
    </div>

    <!-- History Table -->
    <div class="bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold">Tous les retraits</h3>
        </div>
        
        @if($withdrawals->isEmpty())
            <div class="px-6 py-12 text-center">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                <p class="text-gray-500">Aucun retrait trouvé</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Employé</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Montant</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date & Heure</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Traité par</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($withdrawals as $withdrawal)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <span class="font-mono font-bold text-green-600">{{ $withdrawal->withdrawal_code }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $withdrawal->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $withdrawal->user->department->name }}</div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 text-xs rounded-full {{ $withdrawal->is_overdraft ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $withdrawal->is_overdraft ? 'Découvert' : 'Prêt' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-gray-900">
                                {{ number_format($withdrawal->amount, 0, ',', ' ') }} FCFA
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900">{{ $withdrawal->withdrawn_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-gray-500">{{ $withdrawal->withdrawn_at->format('H:i') }}</div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-500">
                                {{ $withdrawal->withdrawnBy->name }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($withdrawals->hasPages())
                <div class="px-4 py-3 border-t border-gray-200">
                    {{ $withdrawals->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection
