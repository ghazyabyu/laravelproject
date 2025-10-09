<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>

    <div class="container mt-4">
        <h1 class="mb-4">teacher</h1>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Name</th>
                    <th>subject</th>
                    <th>phone</th>
                    <th>address</th>
                   
               </tr>
             </thead>
               <tbody>
    @foreach ($teachers as $c)
    <tr>
        <td>{{ $loop->iteration }}</td>
         <td>{{ $c->name_id }}</td>
        <td>{{ $c->subject_id }}</td>
        <td>{{ $c->phone }}</td>
        <td>{{ $c->address }}</td>
    </tr>
    @endforeach
    </tbody>

        </table>
    </div>
</x-layout>
