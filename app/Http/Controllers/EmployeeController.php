<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Skill;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with('department', 'skills')->get();
        $departments = Department::all();
        return view('employees.index', compact('employees', 'departments'));
    }

    /**
     * AJAX filter employees by department and return table rows partial.
     */
    public function filter(Request $request)
    {
        $departmentId = $request->query('department_id');

        $query = Employee::with('department', 'skills');
        if ($departmentId) {
            $query->where('department_id', $departmentId);
        }

        $employees = $query->get();

        return view('employees._rows', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $departments = Department::all();
        $skills = Skill::all();
        return view('employees.create', compact('departments', 'skills'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:employees',
            'department_id' => 'required|exists:departments,id',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        $employee = Employee::create($request->only(['first_name', 'last_name', 'email', 'department_id']));
        $employee->skills()->sync($request->skills ?? []);

        return redirect()->route('employees.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::with('department', 'skills')->findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $employee = Employee::with('skills')->findOrFail($id);
        $departments = Department::all();
        $skills = Skill::all();
        return view('employees.edit', compact('employee', 'departments', 'skills'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $id,
            'department_id' => 'required|exists:departments,id',
            'skills' => 'array',
            'skills.*' => 'exists:skills,id',
        ]);

        $employee->update($request->only(['first_name', 'last_name', 'email', 'department_id']));
        $employee->skills()->sync($request->skills ?? []);

        return redirect()->route('employees.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();

        return redirect()->route('employees.index');
    }
}
