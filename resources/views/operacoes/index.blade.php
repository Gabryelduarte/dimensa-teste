@extends('layouts.app')
@section('title', 'Listagem de Operações')

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-2">
                <label class="form-label small fw-bold">Cód. Operação</label>
                <input type="text" name="codigo_operacao" class="form-control form-control-sm" value="{{ request('codigo_operacao') }}" placeholder="Ex: OP-123">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    @foreach(['digitando','pre-analise','em-analise','para-assinatura','assinatura-concluida','aprovada','cancelada','pago-ao-cliente'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst(str_replace('-', ' ', $s)) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Produto</label>
                <select name="produto" class="form-select form-select-sm">
                    <option value="">Todos</option>
                    <option value="consignado" {{ request('produto') == 'consignado' ? 'selected' : '' }}>Consignado</option>
                    <option value="nao_consignado" {{ request('produto') == 'nao_consignado' ? 'selected' : '' }}>Não Consignado</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Conveniada</label>
                <input type="text" name="conveniada" class="form-control form-control-sm" value="{{ request('conveniada') }}" placeholder="Buscar por nome...">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary btn-sm w-100"><i class="bi bi-search me-1"></i> Filtrar</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 border-0">Código</th>
                    <th class="border-0">Cliente</th>
                    <th class="border-0">Conveniada</th>
                    <th class="border-0">Valor</th>
                    <th class="border-0 text-center">Status</th>
                    <th class="pe-4 border-0 text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($operacoes as $op)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-dark small">{{ $op->codigo_operacao }}</span><br>
                        <small class="text-muted">{{ $op->data_criacao->format('d/m/Y') }}</small>
                    </td>
                    <td>{{ $op->cliente->nome }} <br> <small class="text-muted">{{ $op->cliente->cpf }}</small></td>
                    <td>{{ $op->conveniada->nome }}</td>
                    <td><span class="fw-bold">R$ {{ number_format($op->valor_requerido, 2, ',', '.') }}</span></td>
                    <td class="text-center">
                        @php
                            $color = match($op->status) {
                                'aprovada' => 'success',
                                'cancelada' => 'danger',
                                'pago-ao-cliente' => 'dark',
                                'digitando' => 'secondary',
                                'para-assinatura' => 'warning',
                                default => 'info'
                            };
                        @endphp
                        <span class="badge bg-{{ $color }} badge-status">
                            {{ str_replace('-', ' ', $op->status) }}
                        </span>
                    </td>
                    <td class="pe-4 text-end">
                        <a href="{{ route('operacoes.show', $op) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                            Ver Detalhes
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top-0 py-3 d-flex justify-content-center">
        {{ $operacoes->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection