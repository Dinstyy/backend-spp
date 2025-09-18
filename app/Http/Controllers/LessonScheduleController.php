<?php

namespace App\Http\Controllers;

use App\Models\LessonSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LessonScheduleController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->role === 'admin') {
            $schedules = LessonSchedule::with(['kelas', 'subject', 'teacher'])->get();
        } elseif ($user->role === 'teacher') {
            $schedules = LessonSchedule::where('teacher_id', $user->teacher->id)->with(['kelas', 'subject', 'teacher'])->get();
        } elseif ($user->role === 'student') {
            $kelasId = $user->student->class_id;
            $schedules = LessonSchedule::where('class_id', $kelasId)->with(['kelas', 'subject', 'teacher'])->get();
        } else {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        return response()->json($schedules);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'class_id' => 'required|exists:class,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'room' => 'required|string',
            'day' => 'required|in:Monday,Tuesday,Wednesday,Thursday,Friday,Saturday',
            'start' => 'required|date_format:H:i',
            'end' => 'required|date_format:H:i|after:start',
        ]);

        $schedule = LessonSchedule::create($request->all());
        return response()->json($schedule, 201);
    }

    public function show($id)
    {
        $schedule = LessonSchedule::with(['kelas', 'subject', 'teacher'])->findOrFail($id);
        return response()->json($schedule);
    }

    public function update(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $schedule = LessonSchedule::findOrFail($id);
        $schedule->update($request->all());
        return response()->json($schedule);
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $schedule = LessonSchedule::findOrFail($id);
        $schedule->delete();
        return response()->json(null, 204);
    }
}
