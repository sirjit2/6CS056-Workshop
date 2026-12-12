<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    @php($isAdmin = auth()->user()->role === 'admin')

    <div class="form-group search-box">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name...">
    </div>

    <table>
        <thead>
            <tr><th>ID</th><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Active</th>@if($isAdmin)<th>Owner</th>@endif<th>Actions</th></tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>Rs. {{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    @if($isAdmin)
                        <td>{{ $course->user->name }}</td>
                    @endif
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="{{ $isAdmin ? 8 : 7 }}">No courses found.</td></tr>
            @endforelse
        </tbody>
    </table>

    <script>
        const IS_ADMIN = @json($isAdmin);
        const COLUMNS = IS_ADMIN ? 8 : 7;
        const SEARCH_URL = @json(route('courses.search'));

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let searchController = null;

        // Prevents data from the database being interpreted as HTML
        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function messageRow(text) {
            return `<tr><td colspan="${COLUMNS}">${escapeHtml(text)}</td></tr>`;
        }

        async function searchCourses(search) {
            // Abort the previous request so an old response cannot overwrite a newer one
            if (searchController) {
                searchController.abort();
            }
            searchController = new AbortController();

            try {
                const params = new URLSearchParams({ search: search });

                const response = await fetch(`${SEARCH_URL}?${params.toString()}`, {
                    headers: { 'Accept': 'application/json' },
                    signal: searchController.signal,
                });

                if (!response.ok) {
                    throw new Error(`Server responded with status ${response.status}`);
                }

                const courses = await response.json();

                if (courses.length === 0) {
                    courseResults.innerHTML = messageRow('No courses found.');
                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    return; // cancelled on purpose, not a real error
                }
                console.error(error);
                courseResults.innerHTML = messageRow('Something went wrong while searching. Please try again.');
            }
        }

        // Debounce: wait 400ms after the user stops typing
        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value.trim());
            }, 400);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const fee = Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const owner = IS_ADMIN ? `<td>${escapeHtml(course.user ? course.user.name : '')}</td>` : '';

            return `
                <tr>
                    <td>${escapeHtml(course.id)}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${escapeHtml(course.duration)} weeks</td>
                    <td>Rs. ${fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>
                    ${owner}
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }
    </script>
</x-layouts.app>
