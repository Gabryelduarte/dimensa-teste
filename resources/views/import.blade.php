@extends('layouts.app')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-md-8 col-lg-6">
        @if (session('status'))
            <div class="alert alert-success border-0 shadow-sm mb-4 text-center">
                {{ session('status') }}
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-header bg-white border-bottom-0 pt-4 px-4">
                <h4 class="fw-bold mb-0">Importação de Operações</h4>
                <p class="text-muted small mt-1">Carregue arquivos CSV ou XLSX para processamento em massa.</p>
            </div>
            <div class="card-body px-4 pb-4">
                <div class="bg-light p-3 rounded-3 mb-4 border">
                    <h6 class="small fw-bold mb-2 text-uppercase text-secondary">Instruções</h6>
                    <p class="small mb-0 text-muted">
                        O arquivo deve conter colunas como: <code>cliente_cpf</code>, <code>valor_requerido</code>, <code>status</code> e <code>data_criacao</code>.
                    </p>
                </div>

                <form action="{{ route('import.upload') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">Selecione o arquivo</label>
                        <input type="file" class="form-control" name="file" accept=".csv,.xls,.xlsx" required>
                        <div class="form-text small">Tamanho máximo recomendado: 10MB</div>
                    </div>
                    <button class="btn btn-primary w-100 py-2 fw-bold">
                        Processar e Importar
                    </button>
                </form>

                @if (session('errors') && is_array(session('errors')))
                    <div class="mt-4 alert alert-warning border-0 shadow-sm">
                        <h6 class="small fw-bold mb-2">Atenção: Erros na Importação</h6>
                        <ul class="mb-0 small">
                            @foreach (session('errors') as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
