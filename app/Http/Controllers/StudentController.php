<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function create()
    {
        $student = null;

        if (session('student_id')) {
            $student = User::find(session('student_id'));
        }

        return view('data-diri', compact('student'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'nim' => ['required', 'string', 'max:30'],
            'study_program' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
        ]);

        $student = User::updateOrCreate(
            ['email' => $request->email],
            [
                'name' => $request->name,
                'nim' => $request->nim,
                'study_program' => $request->study_program,
                'phone' => $request->phone,
                'password' => bcrypt('password'),
            ]
        );

        session(['student_id' => $student->id]);

        return redirect('/tempat-magang')->with('success', 'Data diri berhasil disimpan.');
    }
}
