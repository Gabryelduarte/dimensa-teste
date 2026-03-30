@extends('layouts.app')
@section('title', 'Detalhes da Operação')

@section('content')
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card h-100">
            <div class="card-body p-4">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6 class="text-uppercase text-muted small fw-bold">Código da Operação</h6>
                        <p class="h5 fw-bold text-primary">{{ $operacao->codigo_operacao }}</p>
                    </div>
                    <div class="col-md-6 text-md-end">
                        <h6 class="text-uppercase text-muted small fw-bold">Data de Criação</h6>
                        <p class="h5">{{ $operacao->data_criacao->format('d/m/Y') }}</p>
                    </div>
                </div>

                <div class="row g-3 py-3 border-top">
                    <div class="col-sm-6">
                        <label class="small text-muted d-block">Cliente</label>
                        <span class="fw-bold">{{ $operacao->cliente->nome }}</span>
                    </div>
                    <div class="col-sm-6 text-md-end">
                        <label class="small text-muted d-block">CPF</label>
                        <span class="fw-bold">{{ $operacao->cliente->cpf }}</span>
                    </div>
                    <div class="col-sm-4">
                        <label class="small text-muted d-block">Valor Requerido</label>
                        <span class="fw-bold text-success">R$ {{ number_format($operacao->valor_requerido, 2, ',', '.') }}</span>
                    </div>
                    <div class="col-sm-4">
                        <label class="small text-muted d-block">Taxa de Juros</label>
                        <span>{{ number_format($operacao->taxa_operacao, 2) }}% a.m.</span>
                    </div>
                    <div class="col-sm-4">
                        <label class="small text-muted d-block">Status Atual</label>
                        <span class="badge bg-primary">{{ strtoupper(str_replace('-', ' ', $operacao->status)) }}</span>
                    </div>
                </div>

                <h6 class="mt-4 mb-3 fw-bold"><i class="bi bi-list-check me-2"></i>Histórico de Status</h6>
                <div class="list-group list-group-flush border rounded">
                    @foreach($operacao->logStatus as $log)
                        <div class="list-group-item small py-3">
                            <div class="d-flex justify-content-between">
                                <span>Alterou de <strong>{{ $log->status_anterior }}</strong> para <strong>{{ $log->status_atual }}</strong></span>
                                <span class="text-muted">{{ \Carbon\Carbon::parse($log->alterado_em)->format('d/m/Y H:i') }}</span>
                            </div>
                            <small class="text-muted"><i class="bi bi-person me-1"></i>{{ $log->user->name }}</small>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4 border-primary">
            <div class="card-header bg-primary text-white py-3">
                <h6 class="mb-0 fw-bold">Gerenciar Status</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('operacoes.updateStatus', $operacao) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Novo Status</label>
                        <select name="status" class="form-select shadow-sm" {{ $operacao->status === 'pago-ao-cliente' ? 'disabled' : '' }}>
                            @foreach(['digitando','pre-analise','em-analise','para-assinatura','assinatura-concluida','aprovada','cancelada','pago-ao-cliente'] as $s)
                                <option value="{{ $s }}" {{ $operacao->status == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $s)) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold" {{ $operacao->status === 'pago-ao-cliente' ? 'disabled' : '' }}>
                        Atualizar Status
                    </button>
                </form>
            </div>
        </div>

        <div class="card bg-dark text-white p-4">
            <h6 class="text-secondary small fw-bold text-uppercase">Resumo das Parcelas</h6>
            <div class="d-flex justify-content-between align-items-center mt-2">
                <h3 class="mb-0 fw-bold">{{ $operacao->parcelas->count() }}</h3>
                <span class="small opacity-50">Parcelas geradas</span>
            </div>
            <a href="#" class="btn btn-sm btn-outline-light mt-3">Ver Fluxo de Caixa</a>
        </div>
    </div>
</div>
@endsection