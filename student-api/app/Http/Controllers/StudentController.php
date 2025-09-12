<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\StudentService;
use Illuminate\Validation\ValidationException;

class StudentController extends Controller
{
    protected $studentService;
    
    public function __construct(StudentService $studentService)
    {
        $this->studentService = $studentService;
    }

    public function index()
    {
        return response()->json($this->studentService->getAllStudents());
    }

    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'course' => 'required|string|max:255',
            ]);
        } catch (ValidationException $e) {
            return response()->json(['message' => 'Invalid Request'], 400);
        }

        $student = $this->studentService->createStudent($validated);
        return response()->json($student, 201);
    }



    public function show($id)
    {
        $student = $this->studentService->getStudentById($id);
        if ($student) {
            return response()->json($student, 200);
        }
        return response()->json(['message' => 'Student not found'], 404);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'course' => 'sometimes|required|string|max:255',
        ]);

        $student = $this->studentService->updateStudent($id, $validated);

        if ($student) {
            return response()->json($student, 200);
        }

        return response()->json(['message' => 'Student not found'], 404);
    }


    public function destroy($id)
    {
        $deleted = $this->studentService->deleteStudent($id);
        if ($deleted) {
            return response()->json(['message' => "Student ${id} deleted"], 200);
        }
        return response()->json(['message' => 'Student not found'], 404);
    }
}
