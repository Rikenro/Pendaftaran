<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(string $id): View
    {
        // Mengambil data dari Model
        $user = User::findOrFail($id);

        // Mengirim data ke View
        return view('user.profile', ['user' => $user]);
    }
}