<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CodigoDescuento;
use App\Models\Boleto;
use Illuminate\Http\Request;

class CodigoDescuentoController extends Controller
{
    public function index()
    {
        return CodigoDescuento::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'codigo' => 'required|unique:codigo_descuentos',
            'cantidad_descuento' => 'required|numeric'
        ]);
        return CodigoDescuento::create($request->all());
    }

    public function show($id)
    {
        return CodigoDescuento::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $codigo = CodigoDescuento::findOrFail($id);
        $codigo->update($request->all());
        return $codigo;
    }

    public function destroy($id)
    {
        return CodigoDescuento::destroy($id);
    }

    public function probarCodigo(Request $request)
    {
        $codigo = CodigoDescuento::where('codigo', $request->codigo)->first();
        $boleto = Boleto::find($request->boleto_id);

        if (!$codigo || !$boleto) {
            return response()->json(['error' => 'Código o boleto no encontrado'], 404);
        }

        $precio_final = $boleto->precio - $codigo->cantidad_descuento;
        if ($precio_final < 0) $precio_final = 0;

        return response()->json([
            'boleto' => $boleto->nombre,
            'precio_original' => $boleto->precio,
            'precio_con_descuento' => $precio_final
        ]);
    }
}
