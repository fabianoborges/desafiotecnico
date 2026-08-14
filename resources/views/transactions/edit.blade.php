<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Transação') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <form method="POST" action="{{ route('transactions.update', $transaction->id) }}">
                    @csrf
                    @method('PUT') <!-- O Laravel exige isso para atualizações -->

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Valor da Transação (R$)</label>
                        <input type="number" step="0.01" name="valor" value="{{ $transaction->valor }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">CPF</label>
                        <input type="text" name="cpf" value="{{ $transaction->cpf }}" class="mt-1 block w-full border-gray-300 rounded-md" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" class="mt-1 block w-full border-gray-300 rounded-md" required>
                            <option value="Em processamento" {{ $transaction->status == 'Em processamento' ? 'selected' : '' }}>Em processamento</option>
                            <option value="Aprovada" {{ $transaction->status == 'Aprovada' ? 'selected' : '' }}>Aprovada</option>
                            <option value="Negada" {{ $transaction->status == 'Negada' ? 'selected' : '' }}>Negada</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-end mt-6">
                        <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 mr-4">Cancelar</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Atualizar</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>