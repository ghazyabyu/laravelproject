<x-admin.layout>
    <x-slot name="title">Teacher Management</x-slot>

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">Teacher List</h1>

        <!-- Add Button -->
        <button id="openModalBtn"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg shadow transition">
            + Add Teacher
        </button>
    </div>

    <!-- Table -->
    <div class="w-full overflow-x-auto">
        <div class="inline-block min-w-full overflow-visible rounded-xl shadow border border-gray-300 dark:border-gray-700 pb-16">
            <table id="teacherTable"
                class="min-w-full divide-y divide-gray-300 dark:divide-gray-700 text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Mata Pelajaran</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Alamat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Telepon</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @foreach ($teachersList as $teacher)
                        <tr class="hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all">

                            <td class="px-4 py-4 font-medium text-gray-900 dark:text-gray-100">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $teacher->name }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $teacher->subject->name ?? '-' }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $teacher->email }}</td>

                            <td class="px-4 py-4 max-w-[200px] truncate text-gray-800 dark:text-gray-300"
                                title="{{ $teacher->address }}">
                                {{ $teacher->address }}
                            </td>

                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $teacher->phone }}</td>

                            <!-- Action Button -->
                            <td class="px-4 py-4 text-right relative">

                                <button class="menuBtn text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition"
                                    data-id="{{ $teacher->id }}"
                                    data-name="{{ $teacher->name }}"
                                    data-email="{{ $teacher->email }}"
                                    data-subject="{{ $teacher->subject_id }}"
                                    data-address="{{ $teacher->address }}"
                                    data-phone="{{ $teacher->phone }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v.01M12 12v.01M12 18v.01" />
                                    </svg>
                                </button>

                                <div class="menuDropdown hidden absolute right-0 mt-2 w-32 bg-white dark:bg-gray-800 rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-[9999]">

                                    <button class="updateBtn w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-emerald-100 dark:hover:bg-emerald-700/40"
                                        data-id="{{ $teacher->id }}"
                                        data-name="{{ $teacher->name }}"
                                        data-email="{{ $teacher->email }}"
                                        data-subject="{{ $teacher->subject_id }}"
                                        data-address="{{ $teacher->address }}"
                                        data-phone="{{ $teacher->phone }}">
                                        Update
                                    </button>

                                    <button class="deleteBtn w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-100 dark:hover:bg-red-800/40"
                                        data-id="{{ $teacher->id }}">
                                        Delete
                                    </button>

                                </div>
                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Add -->
    <div id="addTeacherModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative">
            <button id="closeModalBtn"
                class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 text-2xl font-bold transition">
                &times;
            </button>

            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                Tambah Teacher
            </h2>

            @include('admin.teacher.form')
        </div>
    </div>

    @include('admin.teacher.update')
    @include('admin.teacher.delete')

    <!-- ================= SCRIPT ================= -->
    <script>
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const modalAdd = document.getElementById('addTeacherModal');

        const updateModal = document.getElementById('updateTeacherModal');
        const closeUpdateModalBtn = document.getElementById('closeUpdateTeacherBtn');
        const cancelUpdateBtn = document.getElementById('cancelUpdateTeacherBtn');
        const updateForm = document.getElementById('updateTeacherForm');

        const deleteModal = document.getElementById('deleteTeacherModal');
        const closeDeleteModalBtn = document.getElementById('closeDeleteTeacherBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteTeacherBtn');
        const deleteForm = document.getElementById('deleteTeacherForm');

        const menuButtons = document.querySelectorAll('.menuBtn');
        const dropdowns = document.querySelectorAll('.menuDropdown');

        // Toggle titik tiga
        menuButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const dropdown = btn.nextElementSibling;
                dropdowns.forEach(d => d.classList.add('hidden'));
                dropdown.classList.toggle('hidden');
            });
        });

        window.addEventListener('click', () => dropdowns.forEach(d => d.classList.add('hidden')));

        // ----------------- Add Modal -----------------
        openModalBtn.addEventListener('click', () => modalAdd.classList.remove('hidden'));
        closeModalBtn.addEventListener('click', () => modalAdd.classList.add('hidden'));
        window.addEventListener('click', (e) => { if (e.target === modalAdd) modalAdd.classList.add('hidden'); });

        // ----------------- Update Modal -----------------
        document.querySelectorAll('.updateBtn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();

                const id = btn.dataset.id;

                updateModal.classList.remove('hidden');
                updateForm.action = `/admin/teacher/${id}`;

                document.getElementById('updateTeacherName').value = btn.dataset.name;
                document.getElementById('updateTeacherEmail').value = btn.dataset.email;
                document.getElementById('updateTeacherSubject').value = btn.dataset.subject;
                document.getElementById('updateTeacherAddress').value = btn.dataset.address;
                document.getElementById('updateTeacherPhone').value = btn.dataset.phone;
            });
        });

        [closeUpdateModalBtn, cancelUpdateBtn].forEach(btn => {
            btn.addEventListener('click', () => updateModal.classList.add('hidden'));
        });

        window.addEventListener('click', (e) => { if (e.target === updateModal) updateModal.classList.add('hidden'); });

        // ----------------- Delete Modal -----------------
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                const id = btn.dataset.id;

                deleteModal.classList.remove('hidden');
                deleteForm.action = `/admin/teacher/${id}`;
            });
        });

        [closeDeleteModalBtn, cancelDeleteBtn].forEach(btn => {
            btn.addEventListener('click', () => deleteModal.classList.add('hidden'));
        });

        window.addEventListener('click', e => { if (e.target === deleteModal) deleteModal.classList.add('hidden'); });
    </script>

</x-admin.layout>
