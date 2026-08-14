<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Lista de Transações') }}
            </h2>
            <!-- Botão que levará para a tela de cadastro -->
            <a href="{{ route('transactions.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Cadastrar Transação
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Data e Hora</th>
                                <th class="py-3 px-4 uppercase font-semibold text-sm">Valor da Transação</th>
                                <th class="py-3 px-4 uppercase font-semibold text-sm text-right">Opções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr class="border-b border-gray-200 hover:bg-gray-50">
                                    <td class="py-3 px-4">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="py-3 px-4">R$ {{ number_format($transaction->valor, 2, ',', '.') }}</td>
                                    <td class="py-3 px-4 text-right">
                                        
                                        <!-- Menu Dropdown (Três Pontos) -->
                                        <x-dropdown align="right" width="48">
                                            <x-slot name="trigger">
                                                <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                                                    <svg class="w-6 h-6 inline-block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                                                    </svg>
                                                </button>
                                            </x-slot>

                                            <x-slot name="content">
                                                <!-- Ver -->
                                                <x-dropdown-link :href="route('transactions.show', $transaction->id)">
                                                    Ver
                                                </x-dropdown-link>
                                                
                                                <!-- Editar -->
                                                <x-dropdown-link :href="route('transactions.edit', $transaction->id)">
                                                    Editar
                                                </x-dropdown-link>
                                                
                                                <!-- Excluir (Com o alerta JS exigido) -->
                                                <form method="POST" action="{{ route('transactions.destroy', $transaction->id) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <x-dropdown-link :href="route('transactions.destroy', $transaction->id)"
                                                            onclick="event.preventDefault(); if(confirm('Deseja realmente excluir esta transação?')) this.closest('form').submit();"
                                                            class="text-red-600">
                                                        Excluir
                                                    </x-dropdown-link>
                                                </form>
                                            </x-slot>
                                        </x-dropdown>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-4 px-4 text-center text-gray-500">Nenhuma transação encontrada.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>