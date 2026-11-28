<h1>Edit Course</h1>
<form action="/courses/{{ $course->id }}" method="POST">
    @method('PUT')
    @include('course.form')
</form>
<a href="/courses">Back</a>