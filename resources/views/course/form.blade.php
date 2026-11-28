@foreach($errors->all() as $error)
    <p>{{ $error }}</p>
@endforeach

@csrf
<p>Name: <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}"></p>
<p>Description: <textarea name="description">{{ old('description', $course->description ?? '') }}</textarea></p>
<p>Duration (weeks): <input type="number" name="duration" value="{{ old('duration', $course->duration ?? '') }}"></p>
<p>Fee: <input type="number" step="0.01" name="fee" value="{{ old('fee', $course->fee ?? '') }}"></p>
<p>Difficulty:
    <select name="difficulty">
        @foreach(['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') === $level)>{{ $level }}</option>
        @endforeach
    </select>
</p>
<p>
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $course->is_active ?? true))> Active
</p>
<button type="submit">Save</button>