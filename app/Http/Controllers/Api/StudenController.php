<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudenController extends Controller
{
 
    public function index()
    {
        return response()->json(Student::all(), 200);
    }

   
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'surname'  => 'required|string|max:255',
            'email'    => 'required|email|unique:students,email',
            'phone'    => 'required|string|unique:students,phone',
            'password' => 'required|string|min:6',
        ]);

        $student = Student::create([
            'name'     => $request->name,
            'surname'  => $request->surname,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        return response()->json($student, 201);
    }

   
    public function show($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student topilmadi'], 404);
        }
        return response()->json($student, 200);
    }

  
    public function update(Request $request, $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student topilmadi'], 404);
        }

        $request->validate([
            'name'     => 'sometimes|string|max:255',
            'surname'  => 'sometimes|string|max:255',
            'email'    => 'sometimes|email|unique:students,email,' . $id,
            'phone'    => 'sometimes|string|unique:students,phone,' . $id,
            'password' => 'sometimes|string|min:6',
        ]);

        $student->update([
            'name'     => $request->name ?? $student->name,
            'surname'  => $request->surname ?? $student->surname,
            'email'    => $request->email ?? $student->email,
            'phone'    => $request->phone ?? $student->phone,
            'password' => $request->password ? Hash::make($request->password) : $student->password,
        ]);

        return response()->json($student, 200);
    }


    public function destroy($id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json(['message' => 'Student topilmadi'], 404);
        }

        $student->delete();
        return response()->json(['message' => 'Student o‘chirildi'], 200);
    }
}
