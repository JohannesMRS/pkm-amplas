<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PersonRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EmployeeController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('q'));

        $employees = User::where('role', 'admin')
            ->search($search)
            ->orderBy('name')
            ->paginate(15)
            ->appends(array_filter(['q' => $search]));

        return view('admin.employees.index', compact('employees', 'search'));
    }

    public function show(User $employee): View
    {
        $this->ensureIsEmployee($employee);

        return view('admin.employees.show', compact('employee'));
    }

    public function edit(User $employee): View
    {
        $this->ensureIsEmployee($employee);

        return view('admin.employees.edit', compact('employee'));
    }

    public function update(PersonRequest $request, User $employee): RedirectResponse
    {
        $this->ensureIsEmployee($employee);

        $employee->update($request->validated());

        return redirect()
            ->route('admin.employees.show', $employee)
            ->with('status', "Data {$employee->name} berhasil diperbarui.");
    }

    private function ensureIsEmployee(User $employee): void
    {
        abort_unless($employee->role === 'admin', 404);
    }
}
