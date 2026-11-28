<h1>Courses</h1>
<p>{{ session('success') }}</p>
<a href="/courses/create">Create Course</a>

<table border="1" cellpadding="10">
    <tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Actions</th></tr>
    @forelse($courses as $course)
        <tr>
            <td>{{ $course->name }}</td>
            <td>{{ $course->duration }} weeks</td>
            <td>{{ $course->fee }}</td>
            <td>{{ $course->difficulty }}</td>
            <td>
                <a href="/courses/{{ $course->id }}">View</a>
                <a href="/courses/{{ $course->id }}/edit">Edit</a>
                <form action="/courses/{{ $course->id }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No courses found.</td></tr>
    @endforelse
</table>