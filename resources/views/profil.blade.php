<x-layout>
    <x-slot:judul>{{ $title }}</x-slot:judul>
    <h1>Halaman Profil</h1>
    <p>Nama: {{ $nama }}</p>
    <p>Kelas: {{ $kelas }}</p>
    <p>Absen: {{ $absen }}</p>
    <p>Jurusan: {{ $jurusan }}</p>
    <p>Sekolah: {{ $sekolah }}</p>
</x-layout>