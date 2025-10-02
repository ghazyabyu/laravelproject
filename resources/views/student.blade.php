<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">Daftar Student</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Email</th>
                    <th>Alamat</th>
                    <th>Tanggal Lahir</th>
                    <th>Jenis Kelamin</th>
                </tr>
            </thead>
            <tbody>
                @foreach($students as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $student['nama'] }}</td>
                        <td>{{ $student->classroom->name }}</td>
                        <td>{{ $student['email'] }}</td>
                        <td>{{ $student['alamat'] }}</td>
                        <td>{{ $student['birthday'] }}</td>
                        <td>{{ $student['gender'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
