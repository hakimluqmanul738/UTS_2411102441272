<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Internship;
use App\Models\User;
use Illuminate\Http\Request;

class InternshipController extends Controller
{
    public function index()
    {
        $internships = Internship::with('company')->latest()->get();
        $student = null;

        if (session('student_id')) {
            $student = User::find(session('student_id'));
        }

        return view('tempat-magang', compact('internships', 'student'));
    }

    public function apply(Request $request, Internship $internship)
    {
        if (! session('student_id')) {
            return redirect('/data-diri')->with('error', 'Isi data diri dulu sebelum mendaftar.');
        }

        Application::updateOrCreate(
            [
                'student_id' => session('student_id'),
                'internship_id' => $internship->id,
            ],
            [
                'status' => 'submitted',
                'submitted_at' => now()->toDateString(),
                'notes' => $request->notes,
            ]
        );

        return back()->with('success', 'Berhasil mendaftar ke ' . $internship->title . '.');
    }
}
