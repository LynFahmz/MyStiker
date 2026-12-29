<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Sticker extends Model
{
    protected $fillable = ['title', 'path'];

    protected static function booted(): void
    {
        static::deleted(fn ($s) => Storage::disk('public')->delete($s->path));
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
