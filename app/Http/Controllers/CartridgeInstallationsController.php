<?php

namespace App\Http\Controllers;

use App\Http\Requests\CartridgeInstallation\StoreCartridgeInstallationRequest;
use App\Http\Requests\CartridgeInstallation\UpdateCartridgeInstallationRequest;
use App\Models\CartridgeInstallation;

class CartridgeInstallationsController extends Controller
{
    public function index()
    {
        $installations = CartridgeInstallation::with([
            'printer',
            'cartridge',
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $installations,
        ]);
    }

public function store(StoreCartridgeInstallationRequest $request)    {
        $validated = $request->validated();

        $installation = CartridgeInstallation::create($validated);

        $installation->load([
            'printer',
            'cartridge',
        ]);

        return response()->json([
            'status' => 'created',
            'message' => 'Установка картриджа зарегистрирована',
            'data' => $installation,
        ], 201);
    }

    public function show(string $id)
    {
        $installation = CartridgeInstallation::with([
            'printer',
            'cartridge',
        ])->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => $installation,
        ]);
    }

    public function update(
        UpdateCartridgeInstallationRequest $request,
        string $id
    ) {
        $installation = CartridgeInstallation::findOrFail($id);

        $validated = $request->validated();

        $installation->update($validated);

        $installation->load([
            'printer',
            'cartridge',
        ]);

        return response()->json([
            'status' => 'updated',
            'message' => 'Данные установки обновлены',
            'data' => $installation,
        ]);
    }


    public function delete(string $id)
    {
        $installation = CartridgeInstallation::findOrFail($id);

        $installation->delete();

        return response()->noContent();
    }
}