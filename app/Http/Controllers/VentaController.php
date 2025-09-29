<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Dompdf\Dompdf;
use Dompdf\Options;
use LaravelDaily\LaravelCharts\Classes\LaravelChart;

class VentaController extends Controller
{
    public function index()
    {
        // Todas las ventas
        $ventas = Venta::orderByDesc('codigo')->get();

        // 1) Total unidades vendidas (SUM cantidad)
        $total_unidades = (int) Venta::select(DB::raw('COALESCE(SUM(cantidad),0) as total_unidades'))
            ->value('total_unidades');

        // 2) Total en dinero vendido (SUM cantidad * precio)
        $total_vendido = (float) Venta::select(DB::raw('COALESCE(SUM(cantidad * precio),0) as total'))
            ->value('total');

        // 3) Producto más vendido (por unidades) y su cantidad
        $productoRow = Venta::select('producto', DB::raw('SUM(cantidad) as total_cantidad'))
            ->groupBy('producto')
            ->orderByDesc('total_cantidad')
            ->first();
        $productoTop = $productoRow ? $productoRow->producto : null;
        $productoTopCantidad = $productoRow ? (int) $productoRow->total_cantidad : 0;

        // 4) Cliente que más gastó (monto total)
        $clientesTop = Venta::select('cliente', DB::raw('SUM(cantidad * precio) as total_gastado'))
        ->groupBy('cliente')
        ->orderByDesc('total_gastado')
        ->take(5)
        ->pluck('total_gastado', 'cliente');

        // Gráfico: Total vendido por producto (pastel)
        $chart_options = [
        'chart_title'        => 'Total Vendido por Producto',
        'chart_type'         => 'pie',
        'report_type'        => 'group_by_string',
        'model'              => 'App\Models\Venta',
        'group_by_field'     => 'producto',
        'aggregate_function' => 'sum',
        'aggregate_field'    => 'cantidad',
        'filter_field'       => 'fecha',
        'filter_days'        => 365,

        'chart_options' => [
            'chart' => [
                'height' => 300,
                'width'  => 300,
            ],
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'top',
                    'labels' => [
                        'font' => [
                            'size' => 12,
                            'weight' => 'bold',
                        ],
                        'color' => '#000',
                    ]
                ],
                'datalabels' => [
                    'color' => '#000',
                    'anchor' => 'center',
                    'align'  => 'center',
                    'font'   => [
                        'weight' => 'bold',
                        'size'   => 12,
                    ],
                    'formatter' => 'function(value, context) {
                        let label = context.chart.data.labels[context.dataIndex];
                        return label + ": " + value + " uds";
                    }'
                ]
            ]
        ]
    ];

    $chart = new LaravelChart($chart_options);

        return view('ventas.index', compact(
            'ventas',
            'total_unidades',
            'total_vendido',
            'productoTop',
            'productoTopCantidad',
            'clientesTop',
            'chart'
        ));
    }

    //Guardar nueva venta.
    public function create(Request $request)
    {
        $request->validate([
            'cliente' => 'required|string|max:255',
            'producto' => 'required|string|max:255',
            'cantidad' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0.01',
            'fecha' => 'required|date',
        ]);
        Venta::create($request->only(['cliente','producto','cantidad','precio','fecha']));

        return redirect()->route('ventas.index')->with('success', 'Venta registrada correctamente.');
    }

    // Exportar ventas a PDF
    public function exportarPdf()
    {
        $ventas = Venta::all();

        $options = new Options();
        $options->set('defaultFont', 'DejaVu Sans');
        $dompdf = new Dompdf($options);

        $html = view('ventas.pdf', compact('ventas'))->render();

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $output = $dompdf->output();
        file_put_contents(public_path('documents/ventas.pdf'), $output);

        return response()->download(public_path('documents/ventas.pdf'));
    }
}
