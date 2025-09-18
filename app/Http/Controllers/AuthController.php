<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Teacher;
use App\Models\Student;
use App\Models\Admin;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'identifier' => 'required|string',
            'password' => 'required|string',
        ]);

        $identifier = $request->identifier;
        $password = $request->password;

        $user = User::where('email', $identifier)->first();

        if (!$user) {
            $teacher = Teacher::where('nip', $identifier)->first();
            if ($teacher) {
                $user = $teacher->user;
            }
        }

        if (!$user) {
            $student = Student::where('nisn', $identifier)->first();
            if ($student) {
                $user = $student->user;
            }
        }

        if (!$user || !Hash::check($password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        $response = [
            'user' => $user,
            'token' => $token,
        ];

        if ($user->role === 'teacher' && $user->teacher && $user->teacher->is_walas) {
            $kelas = Kelas::where('teacher_id', $user->teacher->id)->first();
            if ($kelas) {
                $response['walas_class'] = $kelas->name;
                $response['students'] = $kelas->students->map(function ($student) {
                    return $student->user->name;
                });
            }
        }

        return response()->json($response);
    }

    public function logout(Request $request)
    {
        $token = $request->user()->currentAccessToken();
        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }

        return response()->json(['message' => 'Logged out']);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,teacher,student',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        if ($request->role === 'teacher') {
            $nip = implode('', array_map(fn() => rand(0, 9), range(1, 18)));
            Teacher::create([
                'user_id' => $user->id,
                'nip' => $nip,
                'position' => 'Default Position',
                'picture_url' => null,
                'is_walas' => false,
            ]);
        } elseif ($request->role === 'student') {
            $nisn = implode('', array_map(fn() => rand(0, 9), range(1, 10)));
            Student::create([
                'user_id' => $user->id,
                'nisn' => $nisn,
                'class_id' => null,
                'phone_number' => null,
            ]);
        } elseif ($request->role === 'admin') {
            Admin::create(['user_id' => $user->id]);
        }

        $token = $user->createToken('api-token')->plainTextToken;

        return response()->json([
            'message' => 'User registered successfully by admin',
            'user' => $user,
            'token' => $token,
        ], 201);
    }
}
