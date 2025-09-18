<?php

namespace App\Http\Controllers;

use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MajorController extends Controller
{
    public function index()
    {
        $majors = Major::all();
        return response()->json($majors);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'code' => 'required|unique:majors',
            'name' => 'required|string',
            'description' => 'nullable|text',
        ]);

        $major = Major::create($request->all());
        return response()->json($major, 201);
    }

    public function show($id)
    {
        $major = Major::findOrFail($id);
        return response()->json($major);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $major = Major::findOrFail($id);
        $major->update($request->all());
        return response()->json($major);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $major = Major::findOrFail($id);
        $major->delete();
        return response()->json(null, 204);
    }
}
