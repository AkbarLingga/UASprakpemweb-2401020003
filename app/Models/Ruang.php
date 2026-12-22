<?php

namespace App\Models;

use Database\Factories\RuangFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode', 'nama'])]
class Ruang extends Model
{
    /** @use HasFactory<RuangFactory> */
    use HasFactory;

    /**
     * Semua permintaan yang mengajukan ruang ini.
     *
     * @return HasMany<Permintaan, $this>
     */
    public function permintaans(): HasMany
    {
        return $this->hasMany(Permintaan::class);
    }
}
