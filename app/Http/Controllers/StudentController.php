<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    private const PER_PAGE = 10;

    // Only returns the page. Students are loaded by JavaScript from data().
    public function index()
    {
        return view('student.list');
    }

    public function data(Request $request)
    {
        // 1. Search term and requested page
        $search = trim((string) $request->query('search', ''));
        $page = max(1, (int) $request->query('page', 1));

        // 2. Student query
        $query = Student::query();

        // 3. Search condition (name, email or phone)
        if ($search !== '') {
            $escaped = addcslashes($search, '%_\\');
            $query->where(function ($q) use ($escaped) {
                $q->where('name', 'like', '%' . $escaped . '%')
                  ->orWhere('email', 'like', '%' . $escaped . '%')
                  ->orWhere('phone', 'like', '%' . $escaped . '%');
            });
        }

        // 4. Pagination with take() and skip()
        $total = (clone $query)->count();
        $lastPage = max(1, (int) ceil($total / self::PER_PAGE));

        $students = $query->orderBy('id')
            ->skip(($page - 1) * self::PER_PAGE)
            ->take(self::PER_PAGE)
            ->get(['id', 'name', 'email', 'phone']);

        // 5. JSON
        return response()->json([
            'students'     => $students,
            'current_page' => $page,
            'last_page'    => $lastPage,
        ]);
    }

    public function create()
    {
        return view('student.create');
    }

    public function store(Request $request)
    {
        $student = Student::create($request->validate($this->rules()));

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($request->validate($this->rules($student)));

        return redirect()->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', 'max:255', Rule::unique('students')->ignore($student?->id)],
            'phone'         => 'required|string|max:20',
            'address'       => 'nullable|string|max:500',
            'date_of_birth' => 'nullable|date',
        ];
    }
}
