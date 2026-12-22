<?php

namespace App\Models;

use Database\Factories\PermintaanFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['kode', 'user_id', 'ruang_id', 'catatan', 'status', 'catatan_admin'])]
class Permintaan extends Model
{
    /** @use HasFactory<PermintaanFactory> */
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    /**
     * Helper starter: membentuk kode permintaan berikutnya (RS01, RS02, RS03, ...).
     */
    public static function buatKodeBaru(): string
    {
        $kodeTerakhir = static::query()->where('kode', 'like', 'RS%')->orderByDesc('id')->value('kode');
        $nomorBerikutnya = $kodeTerakhir ? ((int) substr($kodeTerakhir, 2)) + 1 : 1;

        return 'RS'.str_pad((string) $nomorBerikutnya, 2, '0', STR_PAD_LEFT);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
