<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Http\Requests\Employee\StoreEmployeeRequest;
use App\Http\Requests\Employee\UpdateEmployeeRequest;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::select([
            'id',
            'login',
            'full_name',
            'role',
            'office',
            'workplace_number'
        ])->get();

        return response()->json([
            'status' => 'success',
            'data' => $employees
        ]);
    }

    public function store(StoreEmployeeRequest $request)
    {
        $validated = $request->validate([
            'login'            => 'required|string|max:100|unique:employees,login',
            'password'         => 'required|string|min:6|max:255',
            'full_name'        => 'required|string|max:255',
            'role'             => 'sometimes|in:user,specialist',
            'office'           => 'required|string|max:50',
            'workplace_number' => 'required|integer',
        ]);

        $validated['role'] = $validated['role'] ?? 'user';

        $employee = Employee::create($validated);

        return response()->json([
            'status' => 'created',
            'message' => 'Сотрудник успешно зарегистрирован',
            'data' => $employee
        ], 201);
    }

    public function show(string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['message' => 'Сотрудник не найден'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $employee
        ]);
    }

    public function update(UpdateEmployeeRequest $request, string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['message' => 'Сотрудник не найден'], 404);
        }

        $validated = $request->validate([
            'login'            => 'required|string|max:100|unique:employees,login,' . $employee->id,
            'password'         => 'sometimes|nullable|string|min:6|max:255',
            'full_name'        => 'required|string|max:255',
            'role'             => 'required|in:user,specialist',
            'office'           => 'required|string|max:50',
            'workplace_number' => 'required|integer',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $employee->update($validated);

        return response()->json([
            'status' => 'updated',
            'message' => 'Данные сотрудника полностью обновлены',
            'data' => $employee
        ]);
    }

    public function patch(UpdateEmployeeRequest $request, string $id)
    {
        $employee = Employee::find($id);

        if (!$employee) {
            return response()->json(['message' => 'Сотрудник не найден'], 404);
        }

        $validated = $request->validate([
            'login'            => 'sometimes|required|string|max:100|unique:employees,login,' . $employee->id,
            'password'         => 'sometimes|nullable|string|min:6|max:255',
            'full_name'        => 'sometimes|required|string|max:255',
            'role'             => 'sometimes|required|in:user,specialist',
            'office'           => 'sometimes|required|string|max:50',
            'workplace_number' => 'sometimes|required|integer',
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $employee->update($validated);

        return response()->json([
            'status' => 'patched',
            'message' => 'Данные сотрудника частично обновлены',
            'data' => $employee
        ]);
    }

    public function delete($id)
    {
        Employee::destroy($id);

        return response()->noContent();
    }
}