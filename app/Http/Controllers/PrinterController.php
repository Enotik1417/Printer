<?php

namespace App\Http\Controllers;

use App\Models\Printer;
use App\Http\Requests\Printer\StorePrinterRequest;
use App\Http\Requests\Printer\UpdatePrinterRequest;

class PrinterController extends Controller
{
    public function index()
    {
        $printers = Printer::select([
            'id',
            'brand',
            'model',
            'serial_number',
            'status',
            'condition_status'
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $printers
        ]);
    }

    public function store(StorePrinterRequest $request)
    {
        $validated = $request->validate([
            'brand'            => 'required|string|max:100',
            'model'            => 'required|string|max:100',
            'serial_number'    => 'required|string|max:100|unique:printers,serial_number',
            'condition_status' => 'sometimes|in:working,broken',
            'office'           => 'nullable|string|max:50',
            'workplace_number' => 'nullable|integer',
        ]);

        $validated['status'] = 'in_stock';

        $printer = Printer::create($validated);

        return response()->json([
            'status' => 'created',
            'message' => 'Принтер зарегистрирован на складе',
            'data' => $printer
        ], 201);
    }

    public function show(string $id)
    {
        $printer = Printer::find($id);

        if (!$printer) {
            return response()->json(['message' => 'Принтер не найден'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $printer
        ]);
    }

    public function update(UpdatePrinterRequest $request, string $id)
    {
        $printer = Printer::find($id);

        if (!$printer) {
            return response()->json(['message' => 'Принтер не найден'], 404);
        }

        $validated = $request->validate([
            'brand'            => 'required|string|max:100',
            'model'            => 'required|string|max:100',
            'serial_number'    => 'required|string|max:100|unique:printers,serial_number,' . $printer->id,
            'status'           => 'required|in:occupied,in_stock',
            'condition_status' => 'required|in:working,broken',
            'office'           => 'nullable|string|max:50',
            'workplace_number' => 'nullable|integer',
        ]);

        $printer->update($validated);

        return response()->json([
            'status' => 'updated',
            'message' => 'Данные полностью обновлены',
            'data' => $printer
        ]);
    }

    public function patch(UpdatePrinterRequest $request, string $id)
    {
        $printer = Printer::find($id);

        if (!$printer) {
            return response()->json(['message' => 'Принтер не найден'], 404);
        }

        $validated = $request->validate([
            'brand'            => 'sometimes|required|string|max:100',
            'model'            => 'sometimes|required|string|max:100',
            'serial_number'    => 'sometimes|required|string|max:100|unique:printers,serial_number,' . $printer->id,
            'status'           => 'sometimes|required|in:occupied,in_stock',
            'condition_status' => 'sometimes|required|in:working,broken',
            'office'           => 'sometimes|nullable|string|max:50',
            'workplace_number' => 'sometimes|nullable|integer',
        ]);

        $printer->update($validated);

        return response()->json([
            'status' => 'patched',
            'message' => 'Данные частично обновлены',
            'data' => $printer
        ]);
    }

    public function delete($id)
    {
        Printer::destroy($id);

        return response()->noContent();
    }
}