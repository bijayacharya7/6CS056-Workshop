<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $students = $request->user()->role === 'admin'
            ? Student::latest()->get()
            : $request->user()->students()->latest()->get();

        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $student = $request->user()->role === 'admin'
            ? Student::create($request->validated())
            : $request->user()->students()->create($request->validated());

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Student $student): StudentResource
    {
        Gate::authorize('manage-student', $student);

        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, Student $student): StudentResource
    {
        Gate::authorize('manage-student', $student);

        $student->update($request->validated());

        return new StudentResource($student->fresh());
    }

    public function destroy(Student $student): JsonResponse
    {
        Gate::authorize('manage-student', $student);

        $student->delete();

        return response()->json(null, 204);
    }
}
