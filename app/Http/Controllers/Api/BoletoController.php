<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Boleto;
use Illuminate\Http\Request;

class BoletoController extends Controller
{
    public function index()
    {
        return Boleto::all();
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric'
        ]);
        return Boleto::create($request->all());
    }

    public function show($id)
    {
        return Boleto::findOrFail($id);
    }

    public function update(Request $request, $id)
    {
        $boleto = Boleto::findOrFail($id);
        $boleto->update($request->all());
        return $boleto;
    }

    public function destroy($id)
    {
        return Boleto::destroy($id);
    }
}
