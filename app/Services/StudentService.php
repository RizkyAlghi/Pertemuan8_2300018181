<?php

namespace App\Services;

use App\Models\Student;
use Illuminate\Database\Eloquent\Collection;

class StudentService
{
    // Mengambil semua data mahasiswa
    public function getAllStudents(): Collection
    {
        return Student::all();
    }

    // Mengambil data mahasiswa berdasarkan ID
    public function getProductById(int $id): ?Student
    {
        return Student::find($id);
    }

    // Menambah data mahasiswa baru
    public function createProduct(array $data): Student
    {
        return Student::create($data);
    }

    // Mengubah data mahasiswa berdasarkan ID
    public function updateProduct(int $id, array $data): ?Student
    {
        $student = Student::find($id);
        if ($student) {
            $student->update($data);
        }
        return $student;
    }

    // Menghapus data mahasiswa berdasarkan ID
    public function deleteProduct(int $id): bool
    {
        $student = Student::find($id);
        if ($student) {
            return $student->delete();
        }
        return false;
    }
}