<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Client;

class ClienteController extends Controller
{
    public function store(Request $request)
    {
        // Validar los datos de entrada
        $validate = $request->validate(
            [
                'id_user' => 'required|integer',
                'name_client' => 'required|string|max:255',
                'name_brand' => 'nullable|string|max:255',
                'amount_debt' => 'nullable|numeric',
                'amount_deposited' => 'nullable|numeric',
                'status' => 'nullable|string|max:50'
            ],
            [
                'id_user.required' => 'El campo id_user es obligatorio.',
                'name_client.required' => 'El campo name_client es obligatorio.',
                'name_client.string' => 'El campo name_client debe ser una cadena de texto.',
                'name_client.max' => 'El campo name_client no puede tener más de 255 caracteres.',
                'name_brand.string' => 'El campo name_brand debe ser una cadena de texto.',
                'name_brand.max' => 'El campo name_brand no puede tener más de 255 caracteres.',
                'amount_debt.numeric' => 'El campo amount_debt debe ser un número.',
                'amount_deposited.numeric' => 'El campo amount_deposited debe ser un número.',
                'status.string' => 'El campo status debe ser una cadena de texto.',
                'status.max' => 'El campo status no puede tener más de 50 caracteres.'
            ]
        );

        $client = Client::create($validate);

        // Devolver una respuesta JSON con el cliente creado
        return response()->json([
            'status' => true,
            'data' => $client
        ], 201);
    }
    public function update(Request $request, $id)
    {
        $client = Client::find($id);

        $validate = $request->validate([
            'name_client' => 'sometimes|required|string|max:255',
            'name_brand' => 'sometimes|nullable|string|max:255',
        ]);

        $client->update($validate);

        return response()->json([
            'status' => 'success',
            'data' => $client
        ]);
    }

    public function show($id)
    {
        $client = Client::where('id_user', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $client
        ]);
    }
}
