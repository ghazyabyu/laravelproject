<h1>{{ $title }}</h1>

<ul>
    @foreach($guardians as $guardian)
        <li>{{ $guardian->name }}</li>
    @endforeach
</ul>
