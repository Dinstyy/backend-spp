<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KelasController extends Controller
{
    public function index()
    {
        $kelas = Kelas::with(['major', 'teacher.user', 'schoolYear'])->get();
        return response()->json($kelas);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'name' => 'required|string',
            'level' => 'required|string',
            'major_id' => 'required|exists:majors,id',
            'teacher_id' => 'required|exists:teachers,id',
            'school_year_id' => 'required|exists:school_years,id',
        ]);

        $kelas = Kelas::create($request->all());
        return response()->json($kelas, 201);
    }

    public function show($id)
    {
        $kelas = Kelas::with(['major', 'teacher.user', 'schoolYear'])->findOrFail($id);
        return response()->json($kelas);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kelas = Kelas::findOrFail($id);
        $kelas->update($request->all());
        return response()->json($kelas);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kelas = Kelas::findOrFail($id);
        $kelas->delete();
        return response()->json(null, 204);
    }
}
