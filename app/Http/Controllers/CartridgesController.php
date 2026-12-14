<?php

namespace App\Http\Controllers;

use App\Http\Requests\Cartridge\StoreCartridgeRequest;
use App\Http\Requests\Cartridge\UpdateCartridgeRequest;
use App\Http\Resources\V1\CartridgeResource;
use App\Models\Cartridges;

class CartridgesController extends Controller
{
    public function index()
    {
        $cartridges = Cartridges::all();

        return CartridgeResource::collection($cartridges);
    }

    public function store(StoreCartridgeRequest $request)
    {
        $validated = $request->validated();
        $validated['status'] = 'in_stock';

        $cartridge = Cartridges::create($validated);

        return (new CartridgeResource($cartridge))
            ->additional(['message' => 'Картридж зарегистрирован на складе'])
            ->response()
            ->setStatusCode(201);
    }

    public function show(Cartridges $cartridge)
    {
        return new CartridgeResource($cartridge);
    }

    public function update(UpdateCartridgeRequest $request, Cartridges $cartridge)
    {
        $cartridge->update($request->validated());

        return (new CartridgeResource($cartridge))
            ->additional(['message' => 'Данные картриджа обновлены']);
    }

    public function destroy(Cartridges $cartridge)
    {
        $cartridge->delete();

        return response()->noContent();
    }
}
