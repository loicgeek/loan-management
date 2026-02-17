@extends('layouts.admin')

@section('title', 'Nouvelle demande de prêt')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('dashboard') }}" class="text-blue-600 hover:text-blue-800 text-sm">
            <i class="fas fa-arrow-left mr-1"></i> Retour au tableau de bord
        </a>
    </div>

    <div class="bg-white shadow rounded-lg">
        <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Nouvelle demande de prêt</h3>
            <p class="mt-1 text-sm text-gray-500">
                Remplissez le formulaire ci-dessous pour soumettre votre demande
            </p>
        </div>

        <form method="POST" action="{{ route('loans.store') }}" class="px-4 py-5 sm:p-6 space-y-6">
            @csrf

            <!-- Amount -->
            <div>
                <label for="amount" class="block text-sm font-medium text-gray-700">
                    Montant demandé (FCFA)
                </label>
                <input type="number" 
                       name="amount" 
                       id="amount" 
                       min="100"
                       max="{{ $eligibility['max_amount'] }}"
                       value="{{ old('amount') }}"
                       required
                       class="mt-1 block px-3 py-2 bg-gray-50 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('amount') border-red-300 @enderror">
                <p class="mt-1 text-sm text-gray-500">
                    Montant maximum autorisé : {{ number_format($eligibility['max_amount'], 0, ',', ' ') }} FCFA
                </p>
                @error('amount')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Duration -->
            <div>
                <label for="duration_months" class="block text-sm font-medium text-gray-700">
                    Durée de remboursement (mois)
                </label>
                <select name="duration_months" 
                        id="duration_months" 
                        required
                        class="mt-1 block px-3 py-2 bg-gray-50 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                    <option value="">Sélectionnez une durée</option>
                    @for($i = 3; $i <= 24; $i += 3)
                        <option value="{{ $i }}" {{ old('duration_months') == $i ? 'selected' : '' }}>
                            {{ $i }} mois
                        </option>
                    @endfor
                </select>
                @error('duration_months')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Reason -->
            <div>
                <label for="reason" class="block text-sm font-medium text-gray-700">
                    Motif du prêt
                </label>
                <textarea name="reason" 
                          id="reason" 
                          rows="4" 
                          required
                          minlength="10"
                          maxlength="500"
                          class="mt-1 block px-3 py-2 bg-gray-50 w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm @error('reason') border-red-300 @enderror"
                          placeholder="Expliquez brièvement la raison de votre demande...">{{ old('reason') }}</textarea>
                <p class="mt-1 text-sm text-gray-500">
                    Minimum 10 caractères, maximum 500 caractères
                </p>
                @error('reason')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Monthly payment preview -->
            <div id="payment-preview" class="hidden bg-blue-50 border border-blue-200 rounded-md p-4">
                <h4 class="text-sm font-medium text-blue-900 mb-2">Aperçu du remboursement</h4>
                <div class="text-sm text-blue-800">
                    Mensualité estimée : <span id="monthly-payment" class="font-semibold"></span> FCFA
                </div>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('dashboard') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                    Annuler
                </a>
                <button type="submit" class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                    Soumettre la demande
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const amountInput = document.getElementById('amount');
    const durationInput = document.getElementById('duration_months');
    const paymentPreview = document.getElementById('payment-preview');
    const monthlyPaymentSpan = document.getElementById('monthly-payment');

    function updatePreview() {
        const amount = parseFloat(amountInput.value);
        const duration = parseInt(durationInput.value);

        if (amount && duration) {
            const monthlyPayment = amount / duration;
            monthlyPaymentSpan.textContent = Math.round(monthlyPayment).toLocaleString('fr-FR');
            paymentPreview.classList.remove('hidden');
        } else {
            paymentPreview.classList.add('hidden');
        }
    }

    amountInput.addEventListener('input', updatePreview);
    durationInput.addEventListener('change', updatePreview);
</script>
@endpush
@endsection
