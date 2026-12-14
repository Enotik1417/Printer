<?php

namespace App\Http\Controllers;

use App\Http\Requests\Printer\StorePrinterRequest;
use App\Http\Requests\Printer\UpdatePrinterRequest;
use App\Http\Resources\V1\PrinterResource;
use App\Models\Printer;

class PrinterController extends Controller
{
    public function index()
    {
        $printers = Printer::all();

        return response()->json([
            'status' => 'success',
            'data' => PrinterResource::collection($printers),
        ]);
    }

    public function store(StorePrinterRequest $request)
    {
        $validated = $request->validated();

        $validated['status'] = 'in_stock';

        $printer = Printer::create($validated);

        $printer->refresh();

        return response()->json([
            'status' => 'created',
            'message' => 'Принтер зарегистрирован на складе',
            'data' => new PrinterResource($printer),
        ], 201);
    }

    public function show(string $id)
    {
        $printer = Printer::findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => new PrinterResource($printer),
        ]);
    }

    public function update(UpdatePrinterRequest $request, string $id)
    {
        $printer = Printer::findOrFail($id);

        $printer->update($request->validated());

        return response()->json([
            'status' => 'updated',
            'message' => 'Данные полностью обновлены',
            'data' => new PrinterResource($printer),
        ]);
    }

    public function patch(UpdatePrinterRequest $request, string $id)
    {
        $printer = Printer::findOrFail($id);

        $printer->update($request->validated());

        return response()->json([
            'status' => 'patched',
            'message' => 'Данные частично обновлены',
            'data' => new PrinterResource($printer),
        ]);
    }

    public function delete(string $id)
    {
        $printer = Printer::findOrFail($id);

        $printer->delete();

        return response()->noContent();
    }
}