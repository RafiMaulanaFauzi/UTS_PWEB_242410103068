@php
    $username = request()->query('username');
@endphp

<header class="bg-blue-600 text-white shadow">
    <div class="container mx-auto flex justify-between items-center p-4">
        <h1 class="text-2xl font-bold tracking-wide">Sistem Surat Karyawan</h1>

        <nav class="space-x-4 text-sm md:text-base">
            <a href="{{ route('dashboard', ['username' => $username]) }}" class="hover:underline font-semibold">Dashboard</a>
            <a href="{{ route('pengelolaan', ['username' => $username]) }}" class="hover:underline">Tambah Surat</a>
            <a href="{{ route('profil', ['username' => $username]) }}" class="hover:underline">Profil</a>
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-red-500 px-3 py-1 rounded hover:bg-red-600 text-white font-medium">Logout</button>
            </form>
        </nav>
    </div>
</header>
