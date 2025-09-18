<?php

namespace App\Http\Controllers;

use App\Models\SchoolYear;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SchoolYearController extends Controller
{
    public function index()
    {
        $schoolYears = SchoolYear::all();
        return response()->json($schoolYears);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'year' => 'required|string',
            'status' => 'in:active,inactive',
        ]);

        $schoolYear = SchoolYear::create($request->all());
        return response()->json($schoolYear, 201);
    }

    public function show($id)
    {
        $schoolYear = SchoolYear::findOrFail($id);
        return response()->json($schoolYear);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $schoolYear = SchoolYear::findOrFail($id);
        $schoolYear->update($request->all());
        return response()->json($schoolYear);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $schoolYear = SchoolYear::findOrFail($id);
        $schoolYear->delete();
        return response()->json(null, 204);
    }
}
