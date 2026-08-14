<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;

class TransactionController extends Controller
{
    public function index()
    {
        // Busca as transações no banco, da mais recente para a mais antiga
        $transactions = Transaction::latest()->get();
        
        // Envia a variável $transactions para a tela do dashboard
        return view('dashboard', compact('transactions'));
    }
    // Mostra o formulário de cadastro
    public function create()
    {
        return view('transactions.create');
    }

    // Recebe os dados do formulário e salva no banco
    public function store(Request $request)
    {
        // 1. Valida se os dados enviados estão corretos
        $validated = $request->validate([
            'valor' => 'required|numeric',
            'cpf' => 'required|string|max:14',
            'documento' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:2048', // Aceita PDF ou Imagem até 2MB
            'status' => 'required|in:Em processamento,Aprovada,Negada',
        ]);

        // 2. Faz o upload do arquivo (se o usuário enviou um)
        $caminhoDocumento = null;
        if ($request->hasFile('documento')) {
            // Salva dentro da pasta storage/app/public/documentos
            $caminhoDocumento = $request->file('documento')->store('documentos', 'public');
        }

        // 3. Salva tudo no banco de dados
        Transaction::create([
            'user_id' => auth()->id(), // Pega o ID do usuário que está logado
            'valor' => $validated['valor'],
            'cpf' => $validated['cpf'],
            'documento' => $caminhoDocumento,
            'status' => $validated['status'],
        ]);

        // 4. Volta para o Dashboard
        return redirect()->route('dashboard');
    }
// 1. Mostrar os detalhes de uma transação (Ver)
    public function show(Transaction $transaction)
    {
        return view('transactions.show', compact('transaction'));
    }

    // 2. Mostrar a tela de edição (Editar)
    public function edit(Transaction $transaction)
    {
        return view('transactions.edit', compact('transaction'));
    }

    // 3. Salvar as alterações feitas na edição
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'valor' => 'required|numeric',
            'cpf' => 'required|string|max:14',
            'status' => 'required|in:Em processamento,Aprovada,Negada',
        ]);

        // Atualiza os dados no banco
        $transaction->update($validated);

        return redirect()->route('dashboard');
    }

    // 4. Excluir a transação (Como usamos SoftDeletes, ela só será ocultada)
    public function destroy(Transaction $transaction)
    {
        $transaction->delete(); // Exclusão suave
        
        return redirect()->route('dashboard');
    }    
}