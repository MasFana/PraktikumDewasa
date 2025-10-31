@extends('layout')

@section('body')
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full bg-white rounded-lg shadow-md p-6">
        <h1 class="text-2xl font-bold text-center text-gray-800 mb-6">Set Usia Anda</h1>

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @if(session('info'))
            <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
                {{ session('info') }}
            </div>
        @endif

        <form action="{{ route('process.age') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label for="age" class="block text-sm font-medium text-gray-700 mb-2">
                    Masukkan usia Anda:
                </label>
                <input 
                    type="number" 
                    id="age" 
                    name="age" 
                    min="1" 
                    max="120" 
                    required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Contoh: 18">
            </div>

            <button 
                type="submit"
                class="w-full bg-blue-500 text-white py-2 px-4 rounded-md hover:bg-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-200">
                Simpan Usia
            </button>
        </form>

        <div class="mt-6 p-4 bg-gray-50 rounded-md">
            <h3 class="font-semibold text-gray-700 mb-2">Informasi:</h3>
            <ul class="text-sm text-gray-600 space-y-1">
                <li>• Usia < 18: Akses halaman normal</li>
                <li>• Usia ≥ 18: Akses halaman normal & dewasa</li>
                <li>• Cookie akan tersimpan selama 60 menit</li>
            </ul>
        </div>

        @if(request()->cookie('user_age'))
            <div class="mt-4 text-center">
                <a href="{{ route('reset.age') }}" class="text-red-500 hover:text-red-700 text-sm">
                    Reset Cookie Usia
                </a>
            </div>
        @endif
    </div>
</body>
@endsection