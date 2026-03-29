<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Purchases;

class ComprasController extends Controller
{
    public function store(Request $request){
        $validate = $request->validate([
            'id_user' => 'required|integer',
            'id_client' => 'required|integer',
            'purchase_date' => 'nullable|date|defaults:today'
        ],[
            'id_user.required' => 'El campo id_user es obligatorio.',
            'id_user.integer' => 'El campo id_user debe ser un número entero.',
            'id_client.required' => 'El campo id_client es obligatorio.',
            'id_client.integer' => 'El campo id_client debe ser un número entero.',
            'purchase_date.date' => 'El campo purchase_date debe ser una fecha válida.'
        ]);

        $compra = Purchases::create($validate);

        return response()->json([
            'status' => true,
            'data' => $compra
        ], 201);
    }

    public function show($id){
        $compras = Purchases::where('id_user', $id)->with('client')->get();
        return response()->json([
            'status' => true,
            'data' => $compras
        ]);
    }

    public function update(Request $request, $id){
        $compra = Purchases::find($id);
        
        $compra->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $compra
        ]);
    }

    public function destroy($id){
        $compra = Purchases::find($id);
        $compra->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Compra eliminida correctamente'
        ]);
    }
}
