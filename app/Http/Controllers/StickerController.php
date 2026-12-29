<?php
namespace App\Http\Controllers;

use App\Models\Sticker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StickerController extends Controller
{
    public function index(Request $r)
    {
        $stickers = $r->user()->stickers()
            ->where('title', 'like', '%'.$r->query('q').'%')
            ->latest()->paginate(12)->withQueryString();
        return view('gallery', compact('stickers'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'title' => 'required|string|max:40',
            'image' => 'required|file|mimes:webp,png|max:100|dimensions:width=512,height=512',
        ]);
        $r->user()->stickers()->create([
            'title' => $r->title,
            'path' => $r->file('image')->store('stickers', 'public'),
        ]);
        return response()->json(['ok' => true], 201);
    }

    public function update(Request $r, Sticker $sticker)
    {
        $this->milik($r, $sticker);
        $sticker->update($r->validate(['title' => 'required|string|max:40']));
        return back()->with('status', 'Judul diubah.');
    }

    public function destroy(Request $r, Sticker $sticker)
    {
        $this->milik($r, $sticker);
        $sticker->delete();
        return back()->with('status', 'Stiker dihapus.');
    }

    public function download(Request $r, Sticker $sticker)
    {
        $this->milik($r, $sticker);
        return Storage::disk('public')->download($sticker->path, 'mystiker-'.$sticker->id.'.'.pathinfo($sticker->path, PATHINFO_EXTENSION));
    }

    private function milik(Request $r, Sticker $sticker): void
    {
        abort_unless($sticker->user_id === $r->user()->id, 403);
    }
}
