<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Operacao;
use Carbon\Carbon;

class RelatorioController extends Controller
{
    public function index(Request $request)
    {
        $query = Operacao::with(['cliente', 'conveniada', 'parcelas']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('produto')) {
            $query->where('produto', $request->produto);
        }

        if ($request->filled('codigo_operacao')) {
            $query->where('codigo_operacao', 'like', "%{$request->codigo_operacao}%");
        }

        if ($request->filled('conveniada')) {
            $query->whereHas('conveniada', function ($q) use ($request) {
                $q->where('nome', 'like', "%{$request->conveniada}%");
            });
        }

        $operacoes = $query
            ->orderBy('data_criacao', 'desc')
            ->paginate(25);

        $operacoes->getCollection()->transform(function ($operacao) {
            $operacao->valor_presente = $this->calcularValorPresente($operacao);
            return $operacao;
        });

        return view('relatorio.index', compact('operacoes'));
    }

    /**
     * Fórmulas:
     * ATRASO:
     * VP = V + (V * m) + (V * (j/30) * d)
     *
     * ADIANTAMENTO:
     * VP = V / (1 + i)^(d/30)
     */
   private function calcularValorPresente(Operacao $operacao): float
{
    $valorPresente = 0;
    $hoje = Carbon::today();

    $i = floatval($operacao->taxa_operacao) / 100;
    $m = floatval($operacao->taxa_multa) / 100;
    $j = floatval($operacao->taxa_mora) / 100;

    foreach ($operacao->parcelas as $parcela) {
        $v = floatval($parcela->valor);

        $dataVencimento = Carbon::parse($parcela->data_vencimento);
        $d = $hoje->diffInDays($dataVencimento, false);

        if ($d < 0) {
            $dias = abs($d);

            $valorPresente +=
                $v +
                ($v * $m) +
                ($v * ($j / 30) * $dias);

        } elseif ($d > 0) {
            $valorPresente +=
                $v / pow((1 + $i), ($d / 30));

        } else {
            $valorPresente += $v;
        }
    }

    return round($valorPresente, 2);
}

    public function export(Request $request)
    {
        $format = strtolower($request->get('format', 'csv'));

        $query = Operacao::with(['cliente', 'conveniada', 'parcelas']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('produto')) {
            $query->where('produto', $request->produto);
        }

        if ($request->filled('codigo_operacao')) {
            $query->where('codigo_operacao', 'like', "%{$request->codigo_operacao}%");
        }

        if ($request->filled('conveniada')) {
            $query->whereHas('conveniada', function ($q) use ($request) {
                $q->where('nome', 'like', "%{$request->conveniada}%");
            });
        }

        if ($format === 'excel') {
            return $this->exportExcel($query);
        }

        return $this->exportCsv($query);
    }

    private function exportCsv($query)
    {
        $fileName = 'relatorio_operacoes_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($query) {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'codigo_operacao',
                'cliente',
                'cpf',
                'conveniada',
                'valor_requerido',
                'status',
                'produto',
                'valor_presente'
            ]);

            foreach ($query->cursor() as $op) {
                $op->loadMissing(['cliente', 'conveniada', 'parcelas']);

                $valorPresente = $this->calcularValorPresente($op);

                fputcsv($handle, [
                    $op->codigo_operacao,
                    $op->cliente?->nome ?? '',
                    $op->cliente?->cpf ?? '',
                    $op->conveniada?->nome ?? '',
                    $op->valor_requerido,
                    $op->status,
                    $op->produto,
                    $valorPresente,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    private function exportExcel($query)
    {
        $fileName = 'relatorio_operacoes_' . now()->format('Ymd_His') . '.xls';

        $headers = [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => "attachment; filename={$fileName}",
        ];

        $callback = function () use ($query) {
            echo '<table border="1">';
            echo '<tr>
                    <th>codigo_operacao</th>
                    <th>cliente</th>
                    <th>cpf</th>
                    <th>conveniada</th>
                    <th>valor_requerido</th>
                    <th>status</th>
                    <th>produto</th>
                    <th>valor_presente</th>
                  </tr>';

            foreach ($query->cursor() as $op) {
                $op->loadMissing(['cliente', 'conveniada', 'parcelas']);

                $valorPresente = $this->calcularValorPresente($op);

                echo '<tr>';
                echo '<td>' . e($op->codigo_operacao) . '</td>';
                echo '<td>' . e($op->cliente?->nome ?? '') . '</td>';
                echo '<td>' . e($op->cliente?->cpf ?? '') . '</td>';
                echo '<td>' . e($op->conveniada?->nome ?? '') . '</td>';
                echo '<td>' . e($op->valor_requerido) . '</td>';
                echo '<td>' . e($op->status) . '</td>';
                echo '<td>' . e($op->produto) . '</td>';
                echo '<td>' . e($valorPresente) . '</td>';
                echo '</tr>';
            }

            echo '</table>';
        };

        return response()->stream($callback, 200, $headers);
    }
}