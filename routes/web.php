<?php
use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return redirect('/students');
});

Route::get('/students', function () {
    $students = Student::all();

    return view('student.list', [
        'students' => $students,
    ]);
})->name('students.index');

// This must come BEFORE /students/{id}, otherwise "create" is treated as an id
Route::get('/students/create', function () {
    return view('student.create');
});

Route::post('/students', function (Request $request) {
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:students',
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student = Student::create($validated);

    return redirect()->route('students.index')
        ->with('success', "Student {$student->name} created successfully!");
});

Route::get('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);

    return view('student.detail', [
        'student' => $student,
    ]);
});

Route::get('/students/{id}/edit', function ($id) {
    $student = Student::findOrFail($id);

    return view('student.edit', [
        'student' => $student,
    ]);
});

Route::put('/students/{id}', function (Request $request, $id) {
    $student = Student::findOrFail($id);

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student->id)],
        'phone' => 'required|string|max:20',
        'address' => 'nullable|string|max:500',
        'date_of_birth' => 'nullable|date',
    ]);

    $student->update($validated);

    return redirect('/students/' . $student->id)
        ->with('success', 'Student updated successfully!');
});

Route::delete('/students/{id}', function ($id) {
    $student = Student::findOrFail($id);
    $student->delete();

    return redirect('/students')
        ->with('success', 'Student deleted successfully!');
});
$courseRules = [
    'name' => 'required|string|max:255',
    'description' => 'nullable|string',
    'duration' => 'required|integer|min:1',
    'fee' => 'required|numeric|min:0|max:99999999',
    'difficulty' => 'required|in:Easy,Medium,Hard',
    'is_active' => 'required|boolean',
];

Route::get('/courses', fn () => view('course.list', ['courses' => Course::all()]));
Route::get('/courses/create', fn () => view('course.create'));
Route::post('/courses', function (Request $request) use ($courseRules) {
    Course::create($request->validate($courseRules));
    return redirect('/courses')->with('success', 'Course created successfully!');
});
Route::get('/courses/{id}', fn ($id) => view('course.detail', ['course' => Course::findOrFail($id)]));
Route::get('/courses/{id}/edit', fn ($id) => view('course.edit', ['course' => Course::findOrFail($id)]));
Route::put('/courses/{id}', function (Request $request, $id) use ($courseRules) {
    Course::findOrFail($id)->update($request->validate($courseRules));
    return redirect("/courses/{$id}")->with('success', 'Course updated successfully!');
});
Route::delete('/courses/{id}', function ($id) {
    Course::findOrFail($id)->delete();
    return redirect('/courses')->with('success', 'Course deleted successfully!');
});