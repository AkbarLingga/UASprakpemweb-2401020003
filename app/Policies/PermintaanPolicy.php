<?php

namespace App\Policies;

use App\Models\Permintaan;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PermintaanPolicy
{
    /**
     * Detail hanya untuk admin atau pemilik permintaan.
     */
    public function view(User $user, Permintaan $permintaan): bool
    {
        return $user->isAdmin() || $permintaan->user_id === $user->id;
    }

    /**
     * Hanya pemohon yang mengajukan permintaan.
     */
    public function create(User $user): bool
    {
        return ! $user->isAdmin();
    }

    /**
     * Pemohon hanya boleh membatalkan miliknya sendiri yang masih menunggu.
     */
    public function batal(User $user, Permintaan $permintaan): Response
    {
        if ($permintaan->user_id !== $user->id) {
            return Response::deny('Anda hanya dapat membatalkan permintaan milik sendiri.');
        }

        return $permintaan->masihMenunggu()
            ? Response::allow()
            : Response::deny('Permintaan yang sudah diputuskan tidak dapat dibatalkan.');
    }

    /**
     * Hanya admin yang memutuskan, dan hanya selama status masih menunggu.
     */
    public function putuskan(User $user, Permintaan $permintaan): Response
    {
        if (! $user->isAdmin()) {
            return Response::deny('Hanya admin yang dapat memutuskan permintaan.');
        }

        return $permintaan->masihMenunggu()
            ? Response::allow()
            : Response::deny('Putusan sudah final dan tidak dapat diproses ulang.');
    }
}
