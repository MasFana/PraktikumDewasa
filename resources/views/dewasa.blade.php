@extends('layout')

@section('body')
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
            <div class="flex justify-between items-center mb-6">
                <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm">
                    Usia: {{ $user_age }} tahun
                </span>
            </div>

            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <p class="text-lg text-red-800">{{ $message }}</p>
                <p class="text-sm text-red-600 mt-2">
                    <strong>Perhatian:</strong> Halaman ini hanya cocok untuk usia 18 tahun ke atas.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Halaman Normal</h3>
                    <p class="text-sm text-gray-600 mb-3">Dapat diakses semua usia</p>
                    <a href="{{ route('normal.page') }}" 
                       class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600 inline-block">
                        → Akses Halaman
                    </a>
                </div>

                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Halaman Dewasa</h3>
                    <p class="text-sm text-gray-600 mb-3">Hanya untuk usia 18+</p>
                    <div class="bg-red-500 text-white px-3 py-1 rounded text-sm inline-block">
                        ✓ Sedang Diakses
                    </div>
                </div>
            </div>

            <div class="border border-yellow-300 bg-yellow-50 rounded-lg p-4 mb-6">
                <h3 class="font-semibold text-yellow-800 mb-2">Konten Khusus Dewasa</h3>
                <p class="text-sm text-yellow-700">
                    Ini adalah contoh konten yang hanya sesuai untuk orang dewasa. 
                    Konten mungkin berisi materi yang tidak cocok untuk anak-anak di bawah 18 tahun.
                </p>
            </div>

            <div class="flex flex-col">
                <img class="rounded-xl border border-black" src="https://i.pinimg.com/736x/34/e5/06/34e5061af130db9565fdaff49d1ebc2d.jpg" alt="">
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                <a href="{{ route('set.age') }}" 
                   class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Ganti Usia
                </a>
                
                <a href="{{ route('reset.age') }}" 
                   class="text-red-500 hover:text-red-700 text-sm">
                    Reset Cookie
                </a>
            </div>
        </div>
    </div>
</body>
@endsection