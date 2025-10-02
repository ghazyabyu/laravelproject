<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">Daftar wali</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>Job</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Address</th>
           
                </tr>
            </thead>
            <tbody>
                @foreach($guardians as $Guardian)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $Guardian['name'] }}</td>
                        <td>{{ $Guardian['job'] }}</td>
                        <td>{{ $Guardian['phone'] }}</td>
                        <td>{{ $Guardian['email'] }}</td>
                        <td>{{ $Guardian['address'] }}</td>
                    
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layout>
