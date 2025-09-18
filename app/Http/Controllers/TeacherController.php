<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kelas;
use App\Models\Teacher;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->get();
        return response()->json($teachers);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'position' => 'required|string',
            'is_walas' => 'required|boolean',
            'role' => 'required|in:teacher',
            'picture_url' => 'nullable|string',
        ]);

        $nip = Str::random(18);
        $nip = implode('', array_map(fn() => rand(0,9), range(1,18)));

        $lastUser = User::orderBy('id', 'desc')->first();
        $sequence = $lastUser ? intval(substr($lastUser->email, 4, 4)) + 1 : 1;
        $email = 'akun' . str_pad($sequence, 4, '0', STR_PAD_LEFT) . '@spp.com';

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make('GurusTB25!'),
            'role' => 'teacher',
        ]);

        $teacher = Teacher::create([
            'user_id' => $user->id,
            'nip' => $nip,
            'position' => $request->position,
            'picture_url' => $request->get('picture_url'),
            'is_walas' => $request->is_walas,
        ]);

        return response()->json($teacher, 201);
    }

    public function show($id)
    {
        $teacher = Teacher::with('user')->findOrFail($id);
        return response()->json($teacher);
    }

    public function update(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);
        $user = $teacher->user;

        $request->validate([
            'name' => 'sometimes|required|string',
            'position' => 'sometimes|required|string',
            'is_walas' => 'sometimes|required|boolean',
            'picture_url' => 'nullable|string',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
            $user->save();
        }

        $teacher->update($request->only(['position', 'is_walas', 'picture_url']));

        return response()->json($teacher);
    }

    public function destroy($id)
    {
        $teacher = Teacher::findOrFail($id);
        $teacher->user->delete();
        $teacher->delete();

        return response()->json(null, 204);
    }

    public function getClassStudents()
    {
        $user = Auth::user();
        if ($user->role !== 'teacher' || !$user->teacher->is_walas) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $kelas = Kelas::where('teacher_id', $user->teacher->id)->first();
        if (!$kelas) {
            return response()->json(['message' => 'No class assigned'], 404);
        }

        $students = $kelas->students->load('user');
        return response()->json($students);
    }
}
