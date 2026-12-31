<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Media extends Model
{
    use HasFactory;

    // Nama tabel ditulis eksplisit karena "media" adalah bentuk jamak dari "medium".
    protected $table = 'media';

    protected $fillable = [
        'title',
        'type',
        'genre',
        'total_parts',
        'status',
        'description',
    ];

    protected $casts = [
        'total_parts' => 'integer',
    ];

    /** Satu Media bisa dikoleksi oleh banyak Pengguna. */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class)->withTimestamps();
    }

    /** Query scope: pencarian berdasarkan judul (?search=). */
    public function scopeSearch(Builder $query, ?string $keyword): Builder
    {
        return $query->when($keyword, fn ($q) => $q->where('title', 'like', "%{$keyword}%"));
    }

    /** Query scope: filter jenis media (?type=anime). */
    public function scopeOfType(Builder $query, ?string $type): Builder
    {
        return $query->when($type, fn ($q) => $q->where('type', $type));
    }
}
