<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Operacao;
use App\Models\LogStatus;

class OperacaoController extends Controller
{
    public function index(Request $request)
    {
        $query = Operacao::with(['cliente', 'conveniada']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('produto')) {
            $query->where('produto', $request->produto);
        }

        if ($request->filled('conveniada')) {
            $query->whereHas('conveniada', fn($q) => $q->where('nome', 'like', "%{$request->conveniada}%"));
        }

        if ($request->filled('codigo_operacao')) {
            $query->where('codigo_operacao', 'like', "%{$request->codigo_operacao}%");
        }

        $operacoes = $query->orderBy('data_criacao', 'desc')->paginate(25);

        return view('operacoes.index', compact('operacoes'));
    }

    public function show(Operacao $operacao)
    {
        $operacao->load(['cliente', 'conveniada', 'parcelas', 'logStatus.user']);
        return view('operacoes.show', compact('operacao'));
    }

    public function updateStatus(Request $request, Operacao $operacao)
    {
        $allowedStatuses = [
            'digitando',
            'pre-analise',
            'em-analise',
            'para-assinatura',
            'assinatura-concluida',
            'aprovada',
            'cancelada',
            'pago-ao-cliente',
        ];

        $data = $request->validate(['status' => 'required|in:' . implode(',', $allowedStatuses)]);

        $novoStatus = $data['status'];
        $statusAtual = $operacao->status;

        if ($statusAtual === 'pago-ao-cliente') {
            return back()->withErrors(['status' => 'Operação já finalizada como pago ao cliente e não pode ser alterada.']);
        }

        if ($novoStatus === 'pago-ao-cliente') {
            // A operação deve estar obrigatoriamente em APROVADA
            if ($statusAtual !== 'aprovada') {
                return back()->withErrors(['status' => 'A operação deve estar com status APROVADA para ser marcada como PAGO AO CLIENTE.']);
            }

            // Verifica se no histórico de logs existe o registro de ASSINATURA CONCLUÍDA
            $passouPorAssinatura = $operacao->logStatus()->where('status_atual', 'assinatura-concluida')->exists();
            if (!$passouPorAssinatura) {
                return back()->withErrors(['status' => 'A operação deve ter passado por ASSINATURA CONCLUÍDA antes de ser finalizada.']);
            }

            $operacao->data_pagamento = now()->toDateString();
        }

        DB::transaction(function () use ($operacao, $novoStatus, $statusAtual) {
            $operacao->status = $novoStatus;
            $operacao->save();

            LogStatus::create([
                'operacao_id' => $operacao->id,
                'status_anterior' => $statusAtual,
                'status_atual' => $novoStatus,
                'user_id' => Auth::id(),
                'alterado_em' => now(),
            ]);
        });

        return back()->with('status', 'Status atualizado.');
    }
}
