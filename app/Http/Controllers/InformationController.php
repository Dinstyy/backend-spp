<?php

namespace App\Http\Controllers;

use App\Models\Information;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InformationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin' || $user->role === 'student' || $user->role === 'teacher') {
            $information = Information::all();
            return response()->json($information);
        }

        return response()->json(['message' => 'Unauthorized'], 403);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'picture' => 'nullable|string',
            'category' => 'required|in:announcement,academic,general',
        ]);

        $information = Information::create(array_merge($request->all(), ['admin_id' => Auth::user()->admin->id]));
        return response()->json($information, 201);
    }

    public function show($id)
    {
        $information = Information::findOrFail($id);
        return response()->json($information);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $information = Information::findOrFail($id);
        $information->update($request->all());
        return response()->json($information);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $information = Information::findOrFail($id);
        $information->delete();
        return response()->json(null, 204);
    }
}
