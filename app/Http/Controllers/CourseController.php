<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        // Admin sees every course; a normal user sees only their own
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        // The search term, e.g. /courses/search?search=laravel
        $search = trim((string) $request->query('search', ''));

        // Same rule as index(): admin searches every course,
        // a normal user only searches their own
        $query = $request->user()->role === 'admin'
            ? Course::query()
            : $request->user()->courses();

        // Courses whose name contains the search term (an empty term matches all)
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $courses = $query->with('user:id,name')->latest()->get();

        return response()->json([
            'courses' => $courses->map(fn (Course $course) => [
                'id'         => $course->id,
                'name'       => $course->name,
                'duration'   => $course->duration,
                'fee'        => $course->fee,
                'difficulty' => $course->difficulty,
                'is_active'  => $course->is_active,
                'owner'      => $course->user->name,
            ]),
        ]);
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // The owner comes from the logged-in user, never from the form.
        // user_id is not in the validation rules, so a user_id sent by the
        // browser is dropped here.
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration'    => 'required|integer|min:1',
            'fee'         => 'required|numeric|min:0',
            'difficulty'  => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active'   => 'boolean',
        ];
    }
}
