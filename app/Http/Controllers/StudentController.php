<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class StudentController extends Controller
{
    public function list()
    {
        return Student::all();
    }

    public function addStudent(Request $request)
    {
        try {
            $rules = [
                'first_name' => 'required | min:2 | max:10',
                'last_name' => 'required | min:2 | max:10',
                'email' => 'required | email | unique:students,email',
                'phone_number' => 'nullable | regex:/^[0-9]{10}$/',
                'date_of_birth' => 'nullable | date',
                'address' => 'nullable | max:255',
            ];
            $validation = Validator::make($request->all(), $rules);
            if ($validation->fails()) {
                return $validation->errors();
            } else {
                $student = new Student;
                $student->first_name = $request->first_name;
                $student->last_name = $request->last_name;
                $student->email = $request->email;
                $student->phone_number = $request->phone_number;
                $student->date_of_birth = $request->date_of_birth;
                $student->address = $request->address;

                $student->save();

                return response()->json([
                    'message' => 'Student added successfully',
                ]);
            }

        } catch (\Exception $e) {

            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function updateStudent(Request $request)
    {
        try {
            $student = Student::find($request->id);
            $student->first_name = $request->first_name;
            $student->last_name = $request->last_name;
            $student->email = $request->email;
            $student->phone_number = $request->phone_number;
            $student->date_of_birth = $request->date_of_birth;
            $student->address = $request->address;
            $student->save();

            return response()->json([
                'message' => 'Student updated successfully',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function deleteStudent($id)
    {
        try {
            $deleted = Student::destroy($id);

            if ($deleted) {
                return response()->json([
                    'message' => 'Student deleted successfully',
                ]);

            } else {

                return response()->json([
                    'message' => 'Student not found or already deleted',
                ], 404);

            }
        } catch (\Throwable $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function searchStudent($name)
    {
        $students = Student::where('first_name', 'like', "%$name%")->get();
        if ($students->isEmpty()) {
            return response()->json([
                'result' => 'No students found with the name: '.$name,
            ], 404);
        }

        return response()->json([
            'result' => $students,
        ]);
    }
}
