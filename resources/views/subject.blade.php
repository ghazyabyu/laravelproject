<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">subject</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>subject</th>
                    <th>deskripsi</th>
                   
                   
               </tr>
             </thead>
               <tbody>
    @foreach ($subjects as $c)
    <tr>
        <td>{{ $loop->iteration }}</td>
         <td>{{ $c->teachers->name_id }}</td>
        <td>{{ $c->teachers->subject_id}}</td>
        <td>{{ $c->deskripsi }}</td>
    </tr>
    @endforeach
    </tbody>

        </table>
    </div>
</x-layout>
