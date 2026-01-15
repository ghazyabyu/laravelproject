<x-admin.layout>
    <x-slot name="title">Student Management</x-slot>

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">
            Student List
        </h1>

        <!-- Add Button -->
        <button id="openModalBtn"
            class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:ring-2 focus:ring-blue-400 dark:bg-blue-500 dark:hover:bg-blue-600 rounded-lg shadow transition">
            + Add Student
        </button>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <div class="mb-4 p-4 rounded-lg bg-green-100 dark:bg-green-900/30 border border-green-400 dark:border-green-700">
        <p class="text-sm text-green-700 dark:text-green-300">{{ session('success') }}</p>
    </div>
    @endif

    <!-- Search Box -->
    <div class="mb-6">
        <form action="{{ route('admin.student.index') }}" method="GET" class="flex flex-col md:flex-row gap-3">
            <div class="relative flex-1">
                <input 
                    type="text" 
                    name="search" 
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, telepon, atau kelas..." 
                    class="w-full px-4 py-2.5 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 border border-gray-300 dark:border-gray-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <svg xmlns="http://www.w3.org/2000/svg" class="absolute right-3 top-3 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <button type="submit" class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600 text-white rounded-lg font-medium transition shadow">
                Cari
            </button>
            @if(request('search'))
                <a href="{{ route('admin.student.index') }}" class="px-6 py-2.5 bg-gray-500 hover:bg-gray-600 dark:bg-gray-600 dark:hover:bg-gray-700 text-white rounded-lg font-medium transition shadow">
                    Reset
                </a>
            @endif
        </form>
        
        @if(request('search'))
        <p class="text-gray-600 dark:text-gray-400 mt-3 text-sm">
            Menampilkan hasil pencarian untuk: <span class="font-semibold text-gray-900 dark:text-gray-100">"{{ request('search') }}"</span>
            <span class="text-blue-600 dark:text-blue-400">({{ $studentsList->total() }} data ditemukan)</span>
        </p>
        @endif
    </div>

    <!-- Table -->
    <div class="w-full overflow-x-auto">
        <div class="inline-block min-w-full overflow-visible rounded-xl shadow border border-gray-300 dark:border-gray-700 pb-16">
            <table id="studentTable"
                class="min-w-full divide-y divide-gray-300 dark:divide-gray-700 text-sm">
                <thead class="bg-gradient-to-r from-gray-100 to-gray-200 dark:from-gray-800 dark:to-gray-700">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">No</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Nama</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Email</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Kelas</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Alamat</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Telepon</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Jenis Kelamin</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Tanggal Lahir</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-800 dark:text-gray-200 uppercase">Action</th>
                    </tr>
                </thead>

                <tbody class="bg-white dark:bg-gray-900 divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse ($studentsList as $student)
                        <tr class="hover:bg-blue-100 dark:hover:bg-blue-900/30 transition-all">

                            <td class="px-4 py-4 font-medium text-gray-900 dark:text-gray-100">
                                {{ $loop->iteration + ($studentsList->currentPage() - 1) * $studentsList->perPage() }}
                            </td>

                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->nama }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->email }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->classroom->name }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300 max-w-[200px] truncate" title="{{ $student->address }}">
                                {{ $student->address }}
                            </td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->phone }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->gender }}</td>
                            <td class="px-4 py-4 text-gray-800 dark:text-gray-300">{{ $student->date_of_birth }}</td>

                            <td class="px-4 py-4 text-right relative">

                                <!-- TOMBOL TITIK TIGA -->
                                <button class="menuBtn text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition"
                                    data-id="{{ $student->id }}"
                                    data-nama="{{ $student->nama }}"
                                    data-email="{{ $student->email }}"
                                    data-classroom="{{ $student->classroom_id }}"
                                    data-address="{{ $student->address }}"
                                    data-phone="{{ $student->phone }}"
                                    data-gender="{{ $student->gender }}"
                                    data-date="{{ $student->date_of_birth }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 6v.01M12 12v.01M12 18v.01" />
                                    </svg>
                                </button>

                                <!-- Dropdown -->
                                <div class="menuDropdown hidden absolute right-0 mt-2 w-32 bg-white dark:bg-gray-800 
                                            rounded-lg shadow-lg border border-gray-200 dark:border-gray-700 z-[9999]">

                                    <button class="updateBtn w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-200 
                                            hover:bg-emerald-100 dark:hover:bg-emerald-700/40"
                                        data-id="{{ $student->id }}"
                                        data-nama="{{ $student->nama }}"
                                        data-email="{{ $student->email }}"
                                        data-classroom="{{ $student->classroom_id }}"
                                        data-address="{{ $student->address }}"
                                        data-phone="{{ $student->phone }}"
                                        data-gender="{{ $student->gender }}"
                                        data-date="{{ $student->date_of_birth }}">
                                        Update
                                    </button>

                                    <button class="deleteBtn w-full text-left px-4 py-2 text-sm text-red-600 dark:text-red-400 
                                            hover:bg-red-100 dark:hover:bg-red-800/40"
                                        data-id="{{ $student->id }}">
                                        Delete
                                    </button>
                                </div>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                @if(request('search'))
                                    <div class="flex flex-col items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                        </svg>
                                        <p class="text-lg font-medium">Tidak ada data yang ditemukan</p>
                                        <p class="text-sm mt-1">Pencarian untuk "{{ request('search') }}" tidak menghasilkan data</p>
                                    </div>
                                @else
                                    <div class="flex flex-col items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                        </svg>
                                        <p class="text-lg font-medium">Belum ada data siswa</p>
                                        <p class="text-sm mt-1">Klik tombol "Add Student" untuk menambah data</p>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $studentsList->links('pagination::tailwind') }}
        </div>

        <div class="mt-2 text-xs text-gray-500 dark:text-gray-400 text-center lg:hidden">
            ← Geser ke kanan untuk melihat kolom lainnya →
        </div>
    </div>

    <!-- Modal Add Student -->
    <div id="addStudentModal"
        class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm">
        <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-2xl w-full max-w-2xl p-6 relative transform transition-all duration-300 scale-100 opacity-100 animate-fade-in">
            <button id="closeModalBtn"
                class="absolute top-3 right-4 text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 text-2xl font-bold transition">
                &times;
            </button>

            <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-4 border-b border-gray-200 dark:border-gray-700 pb-2">
                Tambah Student
            </h2>

            @include('admin.student.form')
        </div>
    </div>

    <!-- Modal Update -->
    @include('admin.student.update')

    <!-- Modal Delete -->
    @include('admin.student.delete')

    <!-- ================= SCRIPT ================= -->
    <script>
        const openModalBtn = document.getElementById('openModalBtn');
        const closeModalBtn = document.getElementById('closeModalBtn');
        const modalAdd = document.getElementById('addStudentModal');

        const updateModal = document.getElementById('updateStudentModal');
        const closeUpdateModalBtn = document.getElementById('closeUpdateStudentBtn');
        const cancelUpdateBtn = document.getElementById('cancelUpdateStudentBtn');
        const updateForm = document.getElementById('updateStudentForm');

        const deleteModal = document.getElementById('deleteModal');
        const closeDeleteModalBtn = document.getElementById('closeDeleteStudentBtn');
        const cancelDeleteBtn = document.getElementById('cancelDeleteStudentBtn');
        const deleteForm = document.getElementById('deleteStudentForm');

        const menuButtons = document.querySelectorAll('.menuBtn');
        const dropdowns = document.querySelectorAll('.menuDropdown');

        // Toggle dropdown titik tiga
        menuButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.stopPropagation();
                const dropdown = btn.nextElementSibling;
                dropdowns.forEach(d => d.classList.add('hidden'));
                dropdown.classList.toggle('hidden');
            });
        });

        // Tutup dropdown saat klik di luar
        window.addEventListener('click', () => dropdowns.forEach(d => d.classList.add('hidden')));

        // Buka modal tambah
        openModalBtn.addEventListener('click', () => modalAdd.classList.remove('hidden'));

        // Tutup modal tambah
        closeModalBtn.addEventListener('click', () => modalAdd.classList.add('hidden'));
        window.addEventListener('click', (e) => {
            if (e.target === modalAdd) modalAdd.classList.add('hidden');
        });

        // Buka modal update
        document.querySelectorAll('.updateBtn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                const id = btn.dataset.id;

                updateModal.classList.remove('hidden');
                updateForm.action = `/admin/student/${id}`;

                document.getElementById('updateStudentNama').value = btn.dataset.nama || '';
                document.getElementById('updateStudentEmail').value = btn.dataset.email || '';
                document.getElementById('updateStudentClassroom').value = btn.dataset.classroom || '';
                document.getElementById('updateStudentAddress').value = btn.dataset.address || '';
                document.getElementById('updateStudentPhone').value = btn.dataset.phone || '';
                document.getElementById('updateStudentGender').value = btn.dataset.gender || '';
                document.getElementById('updateStudentDOB').value = btn.dataset.date || '';
            });
        });

        // Tutup modal update
        [closeUpdateModalBtn, cancelUpdateBtn].forEach(el => {
            el.addEventListener('click', () => updateModal.classList.add('hidden'));
        });

        // Tutup saat klik di luar modal update
        window.addEventListener('click', e => {
            if (e.target === updateModal) updateModal.classList.add('hidden');
        });

        // Buka modal delete
        document.querySelectorAll('.deleteBtn').forEach(btn => {
            btn.addEventListener('click', e => {
                e.stopPropagation();
                const id = btn.dataset.id;

                deleteModal.classList.remove('hidden');
                deleteForm.action = `/admin/student/${id}`;
            });
        });

        // Tutup modal delete
        [closeDeleteModalBtn, cancelDeleteBtn].forEach(el => {
            el.addEventListener('click', () => deleteModal.classList.add('hidden'));
        });

        // Tutup saat klik di luar modal delete
        window.addEventListener('click', e => {
            if (e.target === deleteModal) deleteModal.classList.add('hidden');
        });
    </script>

</x-admin.layout>