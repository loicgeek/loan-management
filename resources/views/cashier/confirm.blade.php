@extends('layouts.admin')

@section('title', 'Confirmer le retrait')
@section('page-title', 'Confirmation de retrait')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-lg overflow-hidden">
        <div class="bg-green-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white">Code de retrait trouvé!</h3>
        </div>

        <div class="p-8 space-y-6">
            <!-- Code Display -->
            <div class="text-center py-6 bg-gray-50 rounded-lg">
                <p class="text-sm text-gray-600 mb-2">Code de retrait</p>
                <p class="text-4xl font-mono font-bold text-green-600 tracking-widest">
                    {{ $loan->withdrawal_code }}
                </p>
            </div>

            <!-- Loan Details -->
            <div class="border-t border-b py-6 space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Employé</span>
                    <span class="font-semibold text-gray-900">{{ $loan->user->name }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Département</span>
                    <span class="font-semibold text-gray-900">{{ $loan->user->department->name }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Email</span>
                    <span class="font-semibold text-gray-900">{{ $loan->user->email }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Type</span>
                    <span class="px-2 py-1 text-xs rounded-full {{ $loan->is_overdraft ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800' }}">
                        {{ $loan->is_overdraft ? 'Découvert d\'urgence' : 'Prêt standard' }}
                    </span>
                </div>
            </div>

            <!-- Amount Display -->
            <div class="bg-blue-50 rounded-lg p-6 text-center">
                <p class="text-sm text-gray-600 mb-2">Montant à remettre</p>
                <p class="text-5xl font-bold text-blue-600">
                    {{ number_format($loan->amount, 0, ',', ' ') }}
                </p>
                <p class="text-sm text-gray-600 mt-2">FCFA</p>
            </div>

            <!-- Action Buttons -->
            <form method="POST" action="{{ route('cashier.process-withdrawal') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="withdrawal_code" value="{{ $loan->withdrawal_code }}">
                <button type="submit" 
                        class="w-full py-4 bg-green-600 text-white rounded-lg hover:bg-green-700 text-lg font-semibold"
                        onclick="return confirm('Confirmez-vous avoir remis {{ number_format($loan->amount, 0, ', ', ' ') }} FCFA à {{ $loan->user->name }} ?')">
                    <i class="fas fa-check-circle mr-2"></i>
                    Confirmer le retrait
                </button>
                
                <a href="{{ route('cashier.dashboard') }}" 
                   class="block w-full py-4 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 text-center font-semibold">
                    <i class="fas fa-times-circle mr-2"></i>
                    Annuler
                </a>
            </form>
        </div>
    </div>
</div>
@endsection
