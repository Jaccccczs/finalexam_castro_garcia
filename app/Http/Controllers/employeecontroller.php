<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;

class EmployeeController extends Controller
{
    public function index()
    {
        $employee = Employee::all();
        return view('employee.index', compact('employee'));
    }

    public function create()
    {
        return view('employee.create');
    }

    public function store(Request $request)
    {
        $employee = new Employee();
        $employee->fname = $request->input('fname');
        $employee->mname = $request->input('mname');
        $employee->lname = $request->input('lname');
        $employee->address = $request->input('address');
        $employee->dob = $request->input('dob');
        $employee->contact = $request->input('contact');
        $employee->save();
    }

    public function edit(int $id)
    {
        $employee = Employee::findOrFail($id);
        return view('employee.edit', compact('employee'));
    }

    public function update(Request $request, int $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->fname = $request->input('fname');
        $employee->mname = $request->input('mname');
        $employee->lname = $request->input('lname');
        $employee->address = $request->input('address');
        $employee->dob = $request->input('dob');
        $employee->contact = $request->input('contact');
        $employee->save();
    }

    public function destroy(int $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
    }
}
