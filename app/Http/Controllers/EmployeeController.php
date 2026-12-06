<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use App\Models\Employee;
use App\Models\Position;

class EmployeeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Employee List';
        $employees = Employee::all();

        return view('employee.index', [
            'pageTitle' => $pageTitle,
            'employees' => $employees
        ]);
    }

    public function create()
    {
        $pageTitle = 'Create Employee';
        $positions = Position::all();

        return view('employee.create', compact('pageTitle', 'positions'));
    }

    public function store(Request $request)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka',
            'mimes' => 'File :attribute harus berformat PDF',
            'max' => 'Ukuran file :attribute maksimal 2 MB',
        ];

        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email',
            'age' => 'required|numeric',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ], $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $file = $request->file('cv');

        $employee = new Employee();
        $employee->firstname = $request->firstName;
        $employee->lastname = $request->lastName;
        $employee->email = $request->email;
        $employee->age = $request->age;
        $employee->position_id = $request->position;

        if ($file != null) {
            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = $file->hashName();

            $file->store('files');
        }

        $employee->save();

        return redirect()->route('employees.index');
    }

    // DOWNLOAD CV
    public function downloadFile(string $employeeId)
    {
        $employee = Employee::findOrFail($employeeId);

        if (!$employee->encrypted_filename) {
            return redirect()->route('employees.index')
                ->with('error', 'Employee belum memiliki CV.');
        }

        $filePath = 'files/' . $employee->encrypted_filename;

        if (!Storage::exists($filePath)) {
            abort(404, 'File CV tidak ditemukan.');
        }

        return Storage::download(
            $filePath,
            $employee->original_filename
        );
    }

    public function show(string $id)
    {
        $pageTitle = 'Employee Detail';
        $employee = Employee::findOrFail($id);

        return view('employee.show', compact('pageTitle', 'employee'));
    }

    // DELETE EMPLOYEE DAN CV
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);

        if ($employee->encrypted_filename) {
            Storage::delete('files/' . $employee->encrypted_filename);
        }

        $employee->delete();

        return redirect()->route('employees.index');
    }

    public function edit(string $id)
    {
        $pageTitle = 'Edit Employee';
        $employee = Employee::findOrFail($id);
        $positions = Position::all();

        return view('employee.edit', compact('pageTitle', 'employee', 'positions'));
    }

    // UPDATE EMPLOYEE DAN CV
    public function update(Request $request, string $id)
    {
        $messages = [
            'required' => ':Attribute harus diisi.',
            'email' => 'Isi :attribute dengan format yang benar',
            'numeric' => 'Isi :attribute dengan angka',
            'mimes' => 'File :attribute harus berformat PDF',
            'max' => 'Ukuran file :attribute maksimal 2 MB',
        ];

        $validator = Validator::make($request->all(), [
            'firstName' => 'required',
            'lastName' => 'required',
            'email' => 'required|email',
            'age' => 'required|numeric',
            'cv' => 'nullable|file|mimes:pdf|max:2048',
        ], $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $employee = Employee::findOrFail($id);

        $employee->firstname = $request->firstName;
        $employee->lastname = $request->lastName;
        $employee->email = $request->email;
        $employee->age = $request->age;
        $employee->position_id = $request->position;

        $file = $request->file('cv');

        if ($file != null) {

            // Hapus CV lama
            if ($employee->encrypted_filename) {
                Storage::delete('files/' . $employee->encrypted_filename);
            }

            // Simpan CV baru
            $employee->original_filename = $file->getClientOriginalName();
            $employee->encrypted_filename = $file->hashName();

            $file->store('files');
        }

        $employee->save();

        return redirect()->route('employees.index');
    }
}
