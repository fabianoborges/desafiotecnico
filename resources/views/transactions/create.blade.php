<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cadastrar Nova Transação') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <!-- O enctype é obrigatório para formulários que enviam arquivos -->
                    <form method="POST" action="{{ route('transactions.store') }}" enctype="multipart/form-data">
                        @csrf

                        <!-- Campo Valor -->
                        <div class="mb-4">
                            <label for="valor" class="block text-sm font-medium text-gray-700">Valor da Transação (R$)</label>
                            <input type="number" step="0.01" name="valor" id="valor" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <!-- Campo CPF -->
                        <div class="mb-4">
                            <label for="cpf" class="block text-sm font-medium text-gray-700">CPF do Portador</label>
                            <input type="text" name="cpf" id="cpf" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        </div>

                        <!-- Campo Status -->
                        <div class="mb-4">
                            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" id="status" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                                <option value="Em processamento">Em processamento</option>
                                <option value="Aprovada">Aprovada</option>
                                <option value="Negada">Negada</option>
                            </select>
                        </div>

                        <!-- Campo Upload de Arquivo -->
                        <div class="mb-6">
                            <label for="documento" class="block text-sm font-medium text-gray-700">Comprovante (PDF ou Imagem)</label>
                            <input type="file" name="documento" id="documento" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <!-- Botões -->
                        <div class="flex items-center justify-end">
                            <a href="{{ route('dashboard') }}" class="text-gray-500 hover:text-gray-700 mr-4">Cancelar</a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                Salvar Transação
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>