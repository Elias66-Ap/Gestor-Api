<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\PurchasesItems;

class ItemsController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'purchases_id' => 'required|integer',
            'name_fruit' => 'required|string|max:400',
            'planned_box' => 'required|numeric|default:0',
            'planned_price' => 'required|numeric|default:0',
            'planned_weight' => 'required|numeric|default:0',
            'final_boxes' => 'nullable|numeric|default:0',
            'final_price' => 'nullable|numeric|default:0',
            'final_weight' => 'nullable|numeric|default:0',
            'subtotal' => 'nullable|numeric|default:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ]);
        }

        $item = PurchasesItems::create($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $item
        ]);
    }

    public function show($id)
    {
        $items = PurchasesItems::where('purchase_id', $id)->get();

        return response()->json([
            'status' => 'success',
            'data' => $items
        ]);
    }

    public function update(Request $request, $id)
    {
        $item = PurchasesItems::find($id);

        $validator = Validator::make($request->all(), [
            'name_fruit' => 'sometimes|required|string|max:400',
            'planned_box' => 'sometimes|required|numeric|default:0',
            'planned_price' => 'sometimes|required|numeric|default:0',
            'planned_weight' => 'sometimes|required|numeric|default:0',
            'final_boxes' => 'sometimes|nullable|numeric|default:0',
            'final_price' => 'sometimes|nullable|numeric|default:0',
            'final_weight' => 'sometimes|nullable|numeric|default:0',
            'subtotal' => 'sometimes|nullable|numeric|default:0'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ]);
        }

        $item->update($request->all());

        return response()->json([
            'status' => 'success',
            'data' => $item
        ]);
    }

    public function destroy($id)
    {
        $item = PurchasesItems::find($id);
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Articulo eliminado correctamente'
        ]);
    }
}
