<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PegawaiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PegawaiController extends Controller
{
    protected $pegawaiService;

    public function __construct(PegawaiService $pegawaiService)
    {
        $this->pegawaiService = $pegawaiService;
    }

    public function index()
    {
        return response()->json($this->pegawaiService->getAll(), 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip',
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pegawai = $this->pegawaiService->create($request->all());
        return response()->json(['message' => 'Pegawai berhasil ditambahkan!', 'data' => $pegawai], 201);
    }

    public function show($id)
    {
        $pegawai = $this->pegawaiService->getById($id);
        return response()->json($pegawai, 200);
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'nip'          => 'required|numeric|digits_between:8,18|unique:pegawais,nip,' . $id,
            'nama_lengkap' => 'required|string|min:3|max:100',
            'jabatan'      => 'required|string|min:3|max:50',
            'email'        => 'required|email|unique:pegawais,email,' . $id,
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $pegawai = $this->pegawaiService->update($id, $request->all());
        return response()->json(['message' => 'Data pegawai berhasil diubah!', 'data' => $pegawai], 200);
    }

    public function destroy($id)
    {
        $this->pegawaiService->delete($id);
        return response()->json(['message' => 'Pegawai berhasil dihapus!'], 200);
    }
}