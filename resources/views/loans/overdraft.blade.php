@extends('layouts.admin')

@section('title', 'Découvert rapide d\'urgence')
@section('page-title', 'Découvert d\'urgence')

@section('content')
<div class="flex justify-center align-center">
    <div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800">
            <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
        </a>
    </div>

    <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
        <div class="flex items-start">
            <i class="fas fa-exclamation-triangle text-red-600 text-2xl mt-1 mr-3"></i>
            <div>
                <h3 class="font-semibold text-red-900">Découvert d'urgence</h3>
                <p class="text-sm text-red-700 mt-1">
                    Ce type de prêt est réservé aux situations d'urgence uniquement. Il est approuvé automatiquement 
                    mais limité à votre salaire mensuel et doit être remboursé en 3 mois maximum.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form method="POST" action="{{ route('overdraft.store') }}" class="space-y-6">
            @csrf

            <!-- Amount -->
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">
                    Montant demandé (FCFA)
                </label>
                <input type="number" 
                       name="amount" 
                       id="amount" 
                       min="50000"
                       max="{{ $maxAmount }}"
                       value="{{ old('amount') }}"
                       required
                       class="mt-1 block px-3 py-2 bg-gray-50 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm @error('amount') border-red-300 @enderror">
                <p class="mt-1 text-sm text-gray-500">
                    Minimum : 50,000 FCFA | Maximum : {{ number_format($maxAmount, 0, ',', ' ') }} FCFA (votre salaire)
                </p>
                @error('amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Duration (fixed) -->
            <div>
                <label class="block text-sm font-medium text-gray-700">
                    Durée de remboursement
                </label>
                <div class="mt-1 px-4 py-3 bg-gray-50 rounded-md">
                    <p class="text-sm text-gray-900">
                        <i class="fas fa-info-circle text-blue-500 mr-2"></i>
                        <span class="font-semibold">3 mois (fixe)</span> - Non modifiable pour les découverts d'urgence
                    </p>
                </div>
            </div>

            <!-- Urgency Reason -->
            <div>
                <label for="emergency_reason" class="block text-sm font-medium text-gray-700">
                    Raison de l'urgence <span class="text-red-500">*</span>
                </label>
                <textarea name="emergency_reason" 
                          id="emergency_reason" 
                          rows="4" 
                          required
                          minlength="20"
                          maxlength="500"
                          class="mt-1 block px-3 py-2 bg-gray-50 w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 sm:text-sm @error('emergency_reason') border-red-300 @enderror"
                          placeholder="Expliquez en détail la nature de l'urgence...">{{ old('emergency_reason') }}</textarea>
                <p class="mt-1 text-sm text-gray-500">
                    Minimum 20 caractères. Soyez précis sur la nature de l'urgence.
                </p>
                @error('emergency_reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Monthly payment preview -->
            <div id="payment-preview" class="hidden bg-red-50 border border-red-200 rounded-md p-4">
                <h4 class="text-sm font-medium text-red-900 mb-2">Aperçu du remboursement</h4>
                <div class="text-sm text-red-800">
                    Mensualité : <span id="monthly-payment" class="font-semibold"></span> FCFA
                </div>
                <p class="text-xs text-red-600 mt-1">
                    Ce montant sera automatiquement déduit de votre salaire pendant 3 mois
                </p>
            </div>

            <!-- Warning -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-md p-4">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-yellow-600 mt-1 mr-3"></i>
                    <div class="text-sm text-yellow-800">
                        <p class="font-semibold mb-1">Important :</p>
                        <ul class="list-disc list-inside space-y-1">
                            <li>Ce découvert est approuvé automatiquement</li>
                            <li>Un code de retrait vous sera fourni immédiatement</li>
                            <li>Présentez-vous à la caisse avec votre code</li>
                            <li>Remboursement automatique sur 3 mois (non modifiable)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-500 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-red-600 hover:bg-red-700">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Demander le découvert
                </button>
            </div>
        </form>
    </div>
</div>

</div>

@push('scripts')
<script>
    const amountInput = document.getElementById('amount');
    const paymentPreview = document.getElementById('payment-preview');
    const monthlyPaymentSpan = document.getElementById('monthly-payment');

    function updatePreview() {
        const amount = parseFloat(amountInput.value);

        if (amount >= 50000) {
            const monthlyPayment = amount / 3; // Toujours 3 mois
            monthlyPaymentSpan.textContent = Math.round(monthlyPayment).toLocaleString('fr-FR');
            paymentPreview.classList.remove('hidden');
        } else {
            paymentPreview.classList.add('hidden');
        }
    }

    amountInput.addEventListener('input', updatePreview);
</script>
@endpush
@endsection
