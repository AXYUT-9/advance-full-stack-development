<x-layouts.app title="Students">
    <div class="card">
        <div class="header"><h1>Students</h1><a class="btn" href="{{ route('students.create') }}">Add Student</a></div>
        <label for="student-search">Search students</label>
        <input id="student-search" type="search" placeholder="Search by name, email, or phone" autocomplete="off">
        <p id="student-error" role="alert" hidden></p>
        <table>
            <thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Date of Birth</th><th>Actions</th></tr></thead>
            <tbody id="student-table-body"></tbody>
        </table>
        <div class="pagination">
            <button id="students-previous" class="btn btn-secondary" type="button" disabled>Previous</button>
            <span id="students-page" aria-live="polite">Loading students...</span>
            <button id="students-next" class="btn btn-secondary" type="button" disabled>Next</button>
        </div>
    </div>
    <script>
        const studentSearch = document.getElementById('student-search');
        const studentTableBody = document.getElementById('student-table-body');
        const studentError = document.getElementById('student-error');
        const previousButton = document.getElementById('students-previous');
        const nextButton = document.getElementById('students-next');
        const studentPageLabel = document.getElementById('students-page');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        let currentPage = 1;
        let lastPage = 1;
        let studentSearchTimeout;
        let studentRequestController;

        function appendStudentLink(container, label, url, secondary = false) {
            const link = document.createElement('a');
            link.className = secondary ? 'btn btn-sm btn-secondary' : 'btn btn-sm';
            link.href = url;
            link.textContent = label;
            container.append(link);
        }

        function appendStudentDeleteForm(container, url) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = url;
            form.addEventListener('submit', event => {
                if (!window.confirm('Delete this student?')) event.preventDefault();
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

        function renderStudents(students) {
            studentTableBody.replaceChildren();

            if (students.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.textContent = 'No students found.';
                row.append(cell);
                studentTableBody.append(row);
                return;
            }

            for (const student of students) {
                const row = document.createElement('tr');
                const values = [student.name, student.email, student.phone, student.date_of_birth];

                for (const [index, value] of values.entries()) {
                    const cell = document.createElement('td');
                    cell.dataset.label = ['Name', 'Email', 'Phone', 'Date of Birth'][index];
                    cell.textContent = value;
                    row.append(cell);
                }

                const actionsCell = document.createElement('td');
                actionsCell.dataset.label = 'Actions';
                const actions = document.createElement('div');
                actions.className = 'actions';
                appendStudentLink(actions, 'View', student.show_url, true);
                appendStudentLink(actions, 'Edit', student.edit_url);
                appendStudentDeleteForm(actions, student.delete_url);
                actionsCell.append(actions);
                row.append(actionsCell);
                studentTableBody.append(row);
            }
        }

        async function loadStudents(page = 1) {
            studentRequestController?.abort();
            studentRequestController = new AbortController();
            const controller = studentRequestController;
            const url = new URL('{{ route('students.data') }}', window.location.origin);
            url.searchParams.set('page', page);
            url.searchParams.set('search', studentSearch.value);
            studentError.hidden = true;

            try {
                const response = await fetch(url, {
                    signal: controller.signal,
                    headers: { Accept: 'application/json' },
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const result = await response.json();
                if (controller.signal.aborted) return;

                currentPage = result.current_page;
                lastPage = result.last_page;
                renderStudents(result.data);
                studentPageLabel.textContent = `Page ${currentPage} of ${lastPage}`;
                previousButton.disabled = currentPage <= 1;
                nextButton.disabled = currentPage >= lastPage;
            } catch (error) {
                if (error.name === 'AbortError') return;
                studentError.textContent = 'Unable to load students. Please try again.';
                studentError.hidden = false;
            }
        }

        previousButton.addEventListener('click', () => {
            if (currentPage > 1) loadStudents(currentPage - 1);
        });

        nextButton.addEventListener('click', () => {
            if (currentPage < lastPage) loadStudents(currentPage + 1);
        });

        studentSearch.addEventListener('input', () => {
            window.clearTimeout(studentSearchTimeout);
            studentSearchTimeout = window.setTimeout(() => loadStudents(1), 300);
        });

        loadStudents();
    </script>
</x-layouts.app>
