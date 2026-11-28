<h1>Student Details</h1>
<p>{{ session('success') }}</p>
<p>ID: {{ $student->id }}</p>
<p>Name: {{ $student->name }}</p>
<p>Email: {{ $student->email }}</p>
<p>Phone: {{ $student->phone }}</p>
<p>Address: {{ $student->address }}</p>
<p>Date of Birth: {{ $student->date_of_birth }}</p>
<a href="/students/{{ $student->id }}/edit">Edit</a>
<a href="/students">Back</a>