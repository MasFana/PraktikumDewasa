<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DewasaController extends Controller
{

    public function setAge()
    {
        return view('setusia');
    }


    public function processAge(Request $request)
    {
        $request->validate([
            'age' => 'required|integer|min:1|max:120'
        ]);

        $age = $request->age;

        // Redirect berdasarkan usia
        if ($age >= 18) {
            return redirect('/dewasa')
                ->with('success', 'Cookie usia berhasil diset! Anda dapat mengakses halaman dewasa.')
                ->cookie('user_age', $age, 60); // Cookie berlaku 60 menit
        } else {
            return redirect('/normal')
                ->with('success', 'Cookie usia berhasil diset! Anda mengakses halaman normal.')
                ->cookie('user_age', $age, 60);
        }
    }

    public function normalPage()
    {
        $userAge = request()->cookie('user_age');

        return view('normal', [
            'user_age' => $userAge,
            'message' => 'Ini adalah halaman yang dapat diakses oleh semua usia.'
        ]);
    }


    public function adultPage()
    {
        $userAge = request()->cookie('user_age');

        return view('dewasa', [
            'user_age' => $userAge,
            'message' => 'Ini adalah halaman khusus untuk usia 18 tahun ke atas.'
        ]);
    }


    public function resetAge()
    {
        return redirect('/setusia')
            ->with('info', 'Cookie usia telah direset. Silakan set usia Anda kembali.')
            ->cookie('user_age', null, -1); // Hapus cookie
    }
}
