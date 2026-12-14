<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Http\Requests\Ticket\StoreTicketRequest;
use App\Http\Requests\Ticket\UpdateTicketRequest;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = Ticket::with([
            'applicant:id,full_name,office',
            'specialist:id,full_name',
            'printer:id,brand,model,serial_number',
            'installedCartridge:id,brand,model,serial_number',
            'removedCartridge:id,brand,model,serial_number',
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $tickets
        ]);
    }

    public function store(StoreTicketRequest $request)
    {
        $validated = $request->validate([
            'applicant_id'           => 'required|integer|exists:employees,id',
            'specialist_id'          => 'nullable|integer|exists:employees,id',
            'printer_id'             => 'required|integer|exists:printers,id',
            'installed_cartridge_id' => 'nullable|integer|exists:cartridges,id',
            'removed_cartridge_id'   => 'nullable|integer|exists:cartridges,id',
            'broken_at'              => 'required|date',
            'closed_at'              => 'nullable|date',
            'problem_description'    => 'required|string',
            'work_done'              => 'nullable|string',
            'status'                 => 'sometimes|in:new,in_progress,completed',
        ]);

        $validated['status'] = $validated['status'] ?? 'new';

        $ticket = Ticket::create($validated);

        return response()->json([
            'status' => 'created',
            'message' => 'Заявка успешно создана',
            'data' => $ticket
        ], 201);
    }

    public function show(string $id)
    {
        $ticket = Ticket::with([
            'applicant',
            'specialist',
            'printer',
            'installedCartridge',
            'removedCartridge',
        ])->find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Заявка не найдена'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $ticket
        ]);
    }

    public function update(UpdateTicketRequest $request, string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Заявка не найдена'], 404);
        }

        $validated = $request->validate([
            'applicant_id'           => 'required|integer|exists:employees,id',
            'specialist_id'          => 'nullable|integer|exists:employees,id',
            'printer_id'             => 'required|integer|exists:printers,id',
            'installed_cartridge_id' => 'nullable|integer|exists:cartridges,id',
            'removed_cartridge_id'   => 'nullable|integer|exists:cartridges,id',
            'broken_at'              => 'required|date',
            'closed_at'              => 'nullable|date',
            'problem_description'    => 'required|string',
            'work_done'              => 'nullable|string',
            'status'                 => 'required|in:new,in_progress,completed',
        ]);

        $ticket->update($validated);

        return response()->json([
            'status' => 'updated',
            'message' => 'Заявка полностью обновлена',
            'data' => $ticket
        ]);
    }

    public function patch(UpdateTicketRequest $request, string $id)
    {
        $ticket = Ticket::find($id);

        if (!$ticket) {
            return response()->json(['message' => 'Заявка не найдена'], 404);
        }

        $validated = $request->validate([
            'applicant_id'           => 'sometimes|required|integer|exists:employees,id',
            'specialist_id'          => 'sometimes|nullable|integer|exists:employees,id',
            'printer_id'             => 'sometimes|required|integer|exists:printers,id',
            'installed_cartridge_id' => 'sometimes|nullable|integer|exists:cartridges,id',
            'removed_cartridge_id'   => 'sometimes|nullable|integer|exists:cartridges,id',
            'broken_at'              => 'sometimes|required|date',
            'closed_at'              => 'sometimes|nullable|date',
            'problem_description'    => 'sometimes|required|string',
            'work_done'              => 'sometimes|nullable|string',
            'status'                 => 'sometimes|required|in:new,in_progress,completed',
        ]);

        $ticket->update($validated);

        return response()->json([
            'status' => 'patched',
            'message' => 'Заявка частично обновлена',
            'data' => $ticket
        ]);
    }

    public function delete($id)
    {
        Ticket::destroy($id);

        return response()->noContent();
    }
}