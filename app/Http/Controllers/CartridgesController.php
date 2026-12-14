<?php

namespace App\Http\Controllers;

use App\Models\Cartridges;
use App\Http\Requests\Cartridge\StoreCartridgeRequest;
use App\Http\Requests\Cartridge\UpdateCartridgeRequest;

class CartridgesController extends Controller
{
    public function index()
    {
        $cartridges = Cartridges::select([
            'id',
            'brand',
            'model',
            'serial_number',
            'status',
            'condition_status'
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $cartridges
        ]);
    }

    public function store(StoreCartridgeRequest $request)
    {
        $validated = $request->validate([
            'brand'            => 'required|string|max:100',
            'model'            => 'required|string|max:100',
            'serial_number'    => 'required|string|max:100|unique:cartridges,serial_number',
            'condition_status' => 'sometimes|in:working,broken',
        ]);

        $validated['status'] = 'in_stock';

        $cartridge = Cartridges::create($validated);

        return response()->json([
            'status' => 'created',
            'message' => 'Картридж зарегистрирован на складе',
            'data' => $cartridge
        ], 201);
    }

    public function show(string $id)
    {
        $cartridge = Cartridges::find($id);

        if (!$cartridge) {
            return response()->json(['message' => 'Картридж не найден'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $cartridge
        ]);
    }

    public function update(UpdateCartridgeRequest $request, string $id)
    {
        $cartridge = Cartridges::find($id);

        if (!$cartridge) {
            return response()->json(['message' => 'Картридж не найден'], 404);
        }

        $validated = $request->validate([
            'brand'            => 'required|string|max:100',
            'model'            => 'required|string|max:100',
            'serial_number'    => 'required|string|max:100|unique:cartridges,serial_number,' . $cartridge->id,
            'status'           => 'required|in:occupied,in_stock',
            'condition_status' => 'required|in:working,broken',
        ]);

        $cartridge->update($validated);

        return response()->json([
            'status' => 'updated',
            'message' => 'Данные полностью обновлены',
            'data' => $cartridge
        ]);
    }

    public function patch(UpdateCartridgeRequest $request, string $id)
    {
        $cartridge = Cartridges::find($id);

        if (!$cartridge) {
            return response()->json(['message' => 'Картридж не найден'], 404);
        }

        $validated = $request->validate([
            'brand'            => 'sometimes|required|string|max:100',
            'model'            => 'sometimes|required|string|max:100',
            'serial_number'    => 'sometimes|required|string|max:100|unique:cartridges,serial_number,' . $cartridge->id,
            'status'           => 'sometimes|required|in:occupied,in_stock',
            'condition_status' => 'sometimes|required|in:working,broken',
        ]);

        $cartridge->update($validated);

        return response()->json([
            'status' => 'patched',
            'message' => 'Данные частично обновлены',
            'data' => $cartridge
        ]);
    }

    public function delete($id)
    {
        Cartridges::destroy($id);

        return response()->noContent();
    }
}