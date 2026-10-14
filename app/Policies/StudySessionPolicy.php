<?php

namespace App\Policies;

use App\Models\StudySession;
use App\Models\User;

class StudySessionPolicy
{
    /** Semua user login boleh melihat daftar riwayatnya sendiri. */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /** Hanya pemilik sesi yang boleh melihat rinciannya. */
    public function view(User $user, StudySession $studySession): bool
    {
        return $user->id === $studySession->user_id;
    }

    /** Menyimpan sesi baru (hasil akhir sesi belajar) selalu boleh. */
    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, StudySession $studySession): bool
    {
        return false;
    }

    public function delete(User $user, StudySession $studySession): bool
    {
        return false;
    }

    public function restore(User $user, StudySession $studySession): bool
    {
        return false;
    }

    public function forceDelete(User $user, StudySession $studySession): bool
    {
        return false;
    }
}
