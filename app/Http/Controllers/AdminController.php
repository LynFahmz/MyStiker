<?php
namespace App\Http\Controllers;

use App\Models\{Sticker, User};

class AdminController extends Controller
{
    public function index()
    {
        return view('admin', [
            'users' => User::withCount('stickers')->get(),
            'stickers' => Sticker::with('user')->latest()->paginate(12),
        ]);
    }

    public function sticker(Sticker $sticker)
    {
        $sticker->delete();
        return back()->with('status', 'Stiker dihapus.');
    }

    public function user(User $user)
    {
        abort_if($user->is_admin, 403);
        $user->stickers->each->delete();
        $user->delete();
        return back()->with('status', 'Pengguna dihapus.');
    }
}
