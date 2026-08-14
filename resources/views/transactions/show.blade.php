<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalhes da Transação #') }}{{ $transaction->id }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                <div class="grid grid-cols-2 gap-4">
                    <div><strong>Data de Criação:</strong> {{ $transaction->created_at->format('d/m/Y H:i') }}</div>
                    <div><strong>Valor:</strong> R$ {{ number_format($transaction->valor, 2, ',', '.') }}</div>
                    <div><strong>CPF:</strong> {{ $transaction->cpf }}</div>
                    <div><strong>Status:</strong> 
                        <span class="px-2 py-1 rounded text-sm font-bold
                            @if($transaction->status == 'Aprovada') bg-green-200 text-green-800
                            @elseif($transaction->status == 'Negada') bg-red-200 text-red-800
                            @else bg-yellow-200 text-yellow-800 @endif">
                            {{ $transaction->status }}
                        </span>
                    </div>
                    
                    @if($transaction->documento)
                    <div class="col-span-2 mt-4">
                        <strong>Comprovante:</strong>
                        <a href="{{ asset('storage/' . $transaction->documento) }}" target="_blank" class="text-blue-600 underline ml-2">Abrir Arquivo</a>
                    </div>
                    @endif
                </div>

                <div class="mt-8">
                    <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Voltar</a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>