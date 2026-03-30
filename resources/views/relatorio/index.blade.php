@extends('layouts.app')
@section('title', 'Relatórios Analíticos')

@section('content')
<div class="card mb-4 border-0 shadow-sm">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0 text-dark">Filtros Avançados</h5>
            <div class="d-flex gap-2">
                <a href="{{ route('relatorio.export', array_merge(request()->query(), ['format'=>'csv'])) }}" class="btn btn-sm btn-outline-success">
                    <i class="bi bi-filetype-csv me-1"></i> Exportar CSV
                </a>
                <a href="{{ route('relatorio.export', array_merge(request()->query(), ['format'=>'excel'])) }}" class="btn btn-sm btn-success">
                    <i class="bi bi-file-earmark-excel me-1"></i> Exportar Excel
                </a>
            </div>
        </div>
        
        <form class="row g-3" method="GET" action="{{ route('relatorio.index') }}">
            <div class="col-md-2">
                <label class="form-label small fw-bold">Status</label>
                <input class="form-control form-control-sm" name="status" placeholder="Ex: Aprovada" value="{{ request('status') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Produto</label>
                <input class="form-control form-control-sm" name="produto" placeholder="Ex: Consignado" value="{{ request('produto') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold">Conveniada</label>
                <input class="form-control form-control-sm" name="conveniada" placeholder="Nome da prefeitura..." value="{{ request('conveniada') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold">Código</label>
                <input class="form-control form-control-sm" name="codigo_operacao" placeholder="OP-XXXX" value="{{ request('codigo_operacao') }}">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-primary btn-sm px-3 flex-grow-1"><i class="bi bi-filter me-1"></i> Filtrar</button>
                <a href="{{ route('relatorio.index') }}" class="btn btn-light btn-sm border px-3 text-muted">Limpar</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="small text-uppercase fw-bold text-muted">
                    <th class="ps-4 py-3">Operação</th>
                    <th class="py-3">Cliente</th>
                    <th class="py-3">Status</th>
                    <th class="py-3">Produto / Conv.</th>
                    <th class="py-3">Valor Requerido</th>
                    <th class="py-3 text-primary">Valor Presente</th>
                </tr>
            </thead>
            <tbody>
                @foreach($operacoes as $op)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-dark">{{ $op->codigo_operacao }}</span><br>
                            <small class="text-muted">{{ $op->data_criacao?->format('d/m/Y') }}</small>
                        </td>
                        <td>{{ $op->cliente->nome ?? '-' }}<br><small class="text-muted">{{ $op->cliente->cpf ?? '-' }}</small></td>
                        <td><span class="badge bg-light text-dark border">{{ ucfirst(str_replace('-', ' ', $op->status)) }}</span></td>
                        <td>{{ ucfirst(str_replace('_', ' ', $op->produto)) }}<br><small class="text-muted">{{ $op->conveniada->nome ?? '-' }}</small></td>
                        <td><span class="small">R$</span> {{ number_format($op->valor_requerido, 2, ',', '.') }}</td>
                        <td><span class="fw-bold text-primary">R$ {{ number_format($op->valor_presente ?? 0, 2, ',', '.') }}</span></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white border-top-0 py-4 d-flex justify-content-center">
        {{ $operacoes->withQueryString()->links() }}
    </div>
</div>
@endsection
