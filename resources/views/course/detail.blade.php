<h1>{{ $course->name }}</h1>
<p>{{ session('success') }}</p>
<p>Description: {{ $course->description }}</p>
<p>Duration: {{ $course->duration }} weeks</p>
<p>Fee: {{ $course->fee }}</p>
<p>Difficulty: {{ $course->difficulty }}</p>
<p>Active: {{ $course->is_active ? 'Yes' : 'No' }}</p>
<a href="/courses/{{ $course->id }}/edit">Edit</a>
<a href="/courses">Back</a>