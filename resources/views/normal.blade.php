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
                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm">
                    Usia: {{ $user_age }} tahun
                </span>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
                <p class="text-lg text-green-800">{{ $message }}</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Halaman Normal</h3>
                    <p class="text-sm text-gray-600 mb-3">Dapat diakses semua usia</p>
                    <div class="bg-green-500 text-white px-3 py-1 rounded text-sm inline-block">
                        ✓ Sedang Diakses
                    </div>
                </div>

                <div class="border border-gray-200 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-700 mb-2">Halaman Dewasa</h3>
                    <p class="text-sm text-gray-600 mb-3">Hanya untuk usia 18+</p>
                    @if($user_age >= 18)
                        <a href="{{ route('adult.page') }}" 
                           class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600 inline-block">
                            → Akses Halaman
                        </a>
                    @else
                        <span class="bg-red-500 text-white px-3 py-1 rounded text-sm inline-block">
                            ✗ Tidak Diizinkan
                        </span>
                    @endif
                </div>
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