<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\StudentService;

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

    public function show($id)
    {
        $student = $this->studentService->getProductById($id);
        return $student ? response()->json($student) : response()->json(['message' => 'Mahasiswa tidak ditemukan'], 404);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nim' => 'required|string|unique:students,nim',
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'angkatan' => 'required|string|max:4',
        ]);

        $student = $this->studentService->createProduct($data);
        return response()->json($student, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'nim' => 'required|string|unique:students,nim,' . $id,
            'nama' => 'required|string|max:255',
            'jurusan' => 'required|string|max:255',
            'angkatan' => 'required|string|max:4',
        ]);

        $student = $this->studentService->updateProduct($id, $data);
        return $student ? response()->json($student) : response()->json(['message' => 'Mahasiswa tidak ditemukan'], 404);
    }

    public function destroy($id)
    {
        return $this->studentService->deleteProduct($id)
            ? response()->json(['message' => 'Data mahasiswa berhasil dihapus'])
            : response()->json(['message' => 'Mahasiswa tidak ditemukan'], 404);
    }
}