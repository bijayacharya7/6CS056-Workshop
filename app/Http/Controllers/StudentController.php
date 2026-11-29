<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        return view('student.list', [
            'students' => $request->user()->role === 'admin'
                ? Student::latest()->get()
                : $request->user()->students()->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('student.create', [
            'student' => new Student,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $attributes = $request->validate($this->rules());
        $student = $request->user()->role === 'admin'
            ? Student::create($attributes)
            : $request->user()->students()->create($attributes);

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student): View
    {
        Gate::authorize('manage-student', $student);

        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student): View
    {
        Gate::authorize('manage-student', $student);

        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        Gate::authorize('manage-student', $student);

        $student->update($request->validate($this->rules($student)));

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        Gate::authorize('manage-student', $student);

        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student?->id),
            ],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ];
    }
}
