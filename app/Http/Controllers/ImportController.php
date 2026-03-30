<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\Cliente;
use App\Models\Conveniada;
use App\Models\Operacao;
use App\Models\Parcela;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;

class ImportController extends Controller
{
    public function showForm()
    {
        return view('import');
    }

    public function upload(Request $request)
    {
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls',
        ]);

        $file = $request->file('file');
        $path = $file->getRealPath();
        $extension = strtolower($file->getClientOriginalExtension());

        $rows = 0;
        $inserted = 0;

        $header = [];
        $clienteCache = [];
        $conveniadaCache = [];
        $operacoesBatch = [];
        $parcelasBatch = [];
        $batchSize = 300;

        $statusMap = [
            1 => 'digitando',
            2 => 'pre-analise',
            3 => 'em-analise',
            4 => 'para-assinatura',
            5 => 'assinatura-concluida',
            6 => 'aprovada',
            7 => 'cancelada',
            8 => 'pago-ao-cliente',
        ];

        $normalizeSexo = function ($valor) {
            $valor = strtolower(trim((string) $valor));

            return match ($valor) {
                'm', 'masculino', 'male' => 'M',
                'f', 'feminino', 'female' => 'F',
                default => 'M',
            };
        };

        $normalizeDate = function ($value) {
            if (empty($value)) {
                return null;
            }

            try {
                if (is_numeric($value)) {
                    return Date::excelToDateTimeObject($value)->format('Y-m-d');
                }

                return Carbon::parse($value)->format('Y-m-d');
            } catch (\Exception $e) {
                return null;
            }
        };

        $flushOperacoes = function () use (&$operacoesBatch) {
            if (empty($operacoesBatch)) {
                return;
            }

            if (config('database.default') === 'sqlite') {
                 // SQLite has limited support for upsert in older versions
            }

            Operacao::upsert(
                $operacoesBatch,
                ['codigo_operacao'],
                [
                    'cliente_id',
                    'conveniada_id',
                    'valor_requerido',
                    'valor_desembolso',
                    'valor_total_juros',
                    'status',
                    'taxa_operacao',
                    'taxa_mora',
                    'taxa_multa',
                    'data_criacao',
                    'data_pagamento',
                    'produto',
                    'updated_at'
                ]
            );

            $operacoesBatch = [];
        };

        $flushParcelas = function () use (&$parcelasBatch) {
            if (empty($parcelasBatch)) {
                return;
            }

            $operacoesIds = Operacao::whereIn(
                'codigo_operacao',
                array_unique(array_column($parcelasBatch, 'codigo_operacao'))
            )->pluck('id', 'codigo_operacao');

            if ($operacoesIds->isEmpty()) {
                return;
            }

            $parcelasInsert = [];

            foreach ($parcelasBatch as $parcela) {
                $codigo = $parcela['codigo_operacao'];

                if (!isset($operacoesIds[$codigo])) {
                    continue;
                }

                $parcelasInsert[] = [
                    'operacao_id' => $operacoesIds[$codigo],
                    'numero' => $parcela['numero'],
                    'data_vencimento' => $parcela['data_vencimento'],
                    'valor' => $parcela['valor'],
                    'status' => $parcela['status'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            if (!empty($parcelasInsert)) {
                Parcela::upsert(
                    $parcelasInsert,
                    ['operacao_id', 'numero'],
                    ['data_vencimento', 'valor', 'status', 'updated_at']
                );
            }

            $parcelasBatch = [];
        };

        $processRow = function ($line) use (
            &$header,
            &$rows,
            &$inserted,
            &$clienteCache,
            &$conveniadaCache,
            &$operacoesBatch,
            &$parcelasBatch,
            $batchSize,
            $statusMap,
            $normalizeSexo,
            $normalizeDate,
            &$flushOperacoes,
            &$flushParcelas
        ) {
            if (empty(array_filter($line, fn($v) => $v !== null && $v !== ''))) {
                return;
            }

            if (empty($header)) {
                $header = array_map(
                    fn($h) => strtolower(trim((string) $h)),
                    $line
                );
                return;
            }

            $line = array_slice($line, 0, count($header));

            while (count($line) < count($header)) {
                $line[] = null;
            }

            $data = array_combine($header, $line);

            if (!$data) {
                return;
            }

            $rows++;

            $cpf = trim((string) ($data['cpf'] ?? ''));
            $clienteNome = trim((string) ($data['nome'] ?? 'N/A'));
            $conveniadaId = trim((string) ($data['conveniada_id'] ?? '1'));

            // ✅ CORREÇÃO PRINCIPAL
            if (empty($cpf)) {
                return;
            }

            if (!isset($clienteCache[$cpf])) {
                $clienteCache[$cpf] = Cliente::firstOrCreate(
                    ['cpf' => $cpf],
                    [
                        'nome' => $clienteNome,
                        'email' => $data['email'] ?? null,
                        'data_nascimento' => $normalizeDate($data['dt_nasc'] ?? null),
                        'sexo' => $normalizeSexo($data['sexo'] ?? null),
                    ]
                );
            }

            if (!isset($conveniadaCache[$conveniadaId])) {
                $conveniadaCache[$conveniadaId] = Conveniada::firstOrCreate(
                    ['codigo' => 'CONV-' . $conveniadaId],
                    [
                        'nome' => 'Conveniada ' . $conveniadaId,
                    ]
                );
            }

            $cliente = $clienteCache[$cpf];
            $conveniada = $conveniadaCache[$conveniadaId];

            $operacaoCodigo = $data['codigo_operacao'] ?? ('OP-' . md5(
                $cpf .
                ($data['data_criacao'] ?? 'now') .
                ($data['valor_requerido'] ?? 0) .
                $conveniadaId
            ));

            $statusId = (int) ($data['status_id'] ?? 1);
            $status = $statusMap[$statusId] ?? 'digitando';

            $operacoesBatch[] = [
                'codigo_operacao' => $operacaoCodigo,
                'cliente_id' => $cliente->id,
                'conveniada_id' => $conveniada->id,
                'valor_requerido' => (float) ($data['valor_requerido'] ?? 0),
                'valor_desembolso' => (float) ($data['valor_desembolso'] ?? 0),
                'valor_total_juros' => (float) ($data['total_juros'] ?? 0),
                'status' => $status,
                'taxa_operacao' => (float) ($data['taxa_juros (%)'] ?? 0),
                'taxa_mora' => (float) ($data['taxa_mora'] ?? 0),
                'taxa_multa' => (float) ($data['taxa_multa'] ?? 0),
                'data_criacao' => $normalizeDate($data['data_criacao'] ?? null),
                'data_pagamento' => $normalizeDate($data['data_pagamento'] ?? null),
                'produto' => Str::slug($data['produto'] ?? 'nao_consignado', '_'),
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if (!empty($data['quantidade_parcelas']) && !empty($data['valor_parcela'])) {
                $parcelas = (int) $data['quantidade_parcelas'];
                $valorParcela = (float) $data['valor_parcela'];
                $pagas = (int) ($data['quantidade_parcelas_pagas'] ?? 0);

                $primeiraData = $normalizeDate(
                    $data['data_primeiro_vencimento'] ?? null
                ) ?? now()->toDateString();

                for ($i = 1; $i <= $parcelas; $i++) {
                    $parcelasBatch[] = [
                        'codigo_operacao' => $operacaoCodigo,
                        'numero' => $i,
                        'data_vencimento' => Carbon::parse($primeiraData)
                            ->addMonths($i - 1)
                            ->format('Y-m-d'),
                        'valor' => $valorParcela,
                        'status' => $i <= $pagas ? 'pago' : 'pendente',
                    ];
                }
            }

            if (count($operacoesBatch) >= $batchSize) {
                $flushOperacoes();
            }

          if (count($parcelasBatch) >= ($batchSize * 20)) {
    $flushOperacoes();
    $flushParcelas();
}

            $inserted++;
        };

        DB::transaction(function () use (
            $extension,
            $path,
            $processRow,
            $flushOperacoes,
            $flushParcelas
        ) {
            if (in_array($extension, ['csv', 'txt'])) {
                $csv = new \SplFileObject($path);
                $csv->setFlags(\SplFileObject::READ_CSV);

                foreach ($csv as $line) {
                    $processRow($line);
                }
            } else {
                $reader = IOFactory::createReaderForFile($path);
                $reader->setReadDataOnly(true);

                $spreadsheet = $reader->load($path);
                $sheet = $spreadsheet->getActiveSheet();

                foreach ($sheet->getRowIterator() as $row) {
                    $line = [];

                    foreach ($row->getCellIterator() as $cell) {
                        $line[] = $cell->getValue();
                    }

                    $processRow($line);
                }

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);
            }

            $flushOperacoes();
            $flushParcelas();
        });

        return back()->with(
            'status',
            "Importação concluída! Linhas: {$rows}, importadas: {$inserted}"
        );
    }
}