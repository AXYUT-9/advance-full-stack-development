<x-layouts.app title="Courses">
    <div class="card">
        <div class="header"><h1>Courses</h1><a class="btn" href="{{ route('courses.create') }}">Add Course</a></div>
        <label for="course-search">Search courses</label>
        <input id="course-search" type="search" placeholder="Search by course name" autocomplete="off">
        <p id="course-search-error" role="alert" hidden></p>
        <table>
            <thead><tr><th>Name</th><th>Duration</th><th>Fee</th><th>Difficulty</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody id="course-table-body">
                @if ($courses->isEmpty())
                    <tr><td colspan="6">No courses found.</td></tr>
                @else
                @foreach ($courses as $course)
                    <tr>
                        <td data-label="Name">{{ $course->name }}</td>
                        <td data-label="Duration">{{ $course->duration }} weeks</td>
                        <td data-label="Fee">${{ number_format($course->fee, 2) }}</td>
                        <td data-label="Difficulty">{{ $course->difficulty }}</td>
                        <td data-label="Status">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td data-label="Actions">
                            <div class="actions">
                                <a class="btn btn-sm btn-secondary" href="{{ route('courses.show', $course) }}">View</a>
                                <a class="btn btn-sm" href="{{ route('courses.edit', $course) }}">Edit</a>
                                <x-delete-form :action="route('courses.destroy', $course)" label="Delete" confirm-message="Delete this course?" />
                            </div>
                        </td>
                    </tr>
                @endforeach
                @endif
            </tbody>
        </table>
        @if ($courses->isNotEmpty())
            <div id="course-pagination" class="pagination">{{ $courses->links() }}</div>
        @endif
    </div>
    <script>
        const courseSearch = document.getElementById('course-search');
        const courseTableBody = document.getElementById('course-table-body');
        const courseSearchError = document.getElementById('course-search-error');
        const coursePagination = document.getElementById('course-pagination');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let courseSearchTimeout;
        let courseSearchController;

        function appendCourseLink(container, label, url, secondary = false) {
            const link = document.createElement('a');
            link.className = secondary ? 'btn btn-sm btn-secondary' : 'btn btn-sm';
            link.href = url;
            link.textContent = label;
            container.append(link);
        }

        function appendCourseDeleteForm(container, url) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.addEventListener('submit', event => {
                if (!window.confirm('Delete this course?')) event.preventDefault();
            });

            for (const [name, value] of [['_token', csrfToken], ['_method', 'DELETE']]) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = name;
                input.value = value;
                form.append(input);
            }

            const button = document.createElement('button');
            button.className = 'btn btn-sm btn-danger';
            button.type = 'submit';
            button.textContent = 'Delete';
            form.append(button);
            container.append(form);
        }

        function renderCourses(courses) {
            courseTableBody.replaceChildren();

            if (courses.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 6;
                cell.textContent = 'No courses found.';
                row.append(cell);
                courseTableBody.append(row);
                return;
            }

            for (const course of courses) {
                const row = document.createElement('tr');
                const values = [
                    course.name,
                    `${course.duration} weeks`,
                    `$${Number(course.fee).toFixed(2)}`,
                    course.difficulty,
                    course.is_active ? 'Active' : 'Inactive',
                ];

                for (const [index, value] of values.entries()) {
                    const cell = document.createElement('td');
                    cell.dataset.label = ['Name', 'Duration', 'Fee', 'Difficulty', 'Status'][index];
                    cell.textContent = value;
                    row.append(cell);
                }

                const actionsCell = document.createElement('td');
                actionsCell.dataset.label = 'Actions';
                const actions = document.createElement('div');
                actions.className = 'actions';
                appendCourseLink(actions, 'View', course.show_url, true);
                appendCourseLink(actions, 'Edit', course.edit_url);
                appendCourseDeleteForm(actions, course.delete_url);
                actionsCell.append(actions);
                row.append(actionsCell);
                courseTableBody.append(row);
            }
        }

        async function searchCourses() {
            courseSearchController?.abort();
            courseSearchController = new AbortController();
            const controller = courseSearchController;
            courseSearchError.hidden = true;

            try {
                const response = await fetch(
                    `{{ route('courses.search') }}?search=${encodeURIComponent(courseSearch.value)}`,
                    { signal: controller.signal, headers: { Accept: 'application/json' } }
                );

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const courses = await response.json();
                if (!controller.signal.aborted) {
                    renderCourses(courses);
                    if (coursePagination) coursePagination.hidden = true;
                }
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseSearchError.textContent = 'Unable to search courses. Please try again.';
                courseSearchError.hidden = false;
            }
        }

        courseSearch.addEventListener('input', () => {
            window.clearTimeout(courseSearchTimeout);
            courseSearchTimeout = window.setTimeout(searchCourses, 300);
        });
    </script>
</x-layouts.app>
