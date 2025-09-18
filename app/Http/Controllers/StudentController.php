<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user', 'kelas')->get();
        return response()->json($students);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'class_id' => 'required|exists:class,id',
            'role' => 'required|in:student',
            'phone_number' => 'nullable|string',
        ]);

        $nisn = implode('', array_map(fn() => rand(0,9), range(1,10)));

        $lastUser = User::orderBy('id', 'desc')->first();
        $sequence = $lastUser ? intval(substr($lastUser->email, 4, 4)) + 1 : 1;
        $email = 'akun' . str_pad($sequence, 4, '0', STR_PAD_LEFT) . '@spp.com';

        $user = User::create([
            'name' => $request->name,
            'email' => $email,
            'password' => Hash::make('SiswaTB25!'),
            'role' => 'student',
        ]);

        $student = Student::create([
            'user_id' => $user->id,
            'nisn' => $nisn,
            'class_id' => $request->class_id,
            'phone_number' => $request->get('phone_number'),
        ]);

        return response()->json($student, 201);
    }

    public function show($id)
    {
        $student = Student::with('user', 'kelas')->findOrFail($id);
        return response()->json($student);
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);
        $user = $student->user;

        $request->validate([
            'name' => 'sometimes|required|string',
            'class_id' => 'sometimes|required|exists:class,id',
            'phone_number' => 'nullable|string',
        ]);

        if ($request->has('name')) {
            $user->name = $request->name;
            $user->save();
        }

        $student->update($request->only(['class_id', 'phone_number']));

        return response()->json($student);
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->user->delete();
        $student->delete();

        return response()->json(null, 204);
    }
}
