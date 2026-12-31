<?php

namespace App\Policies;

use App\Models\Borrowing;
use App\Models\User;

class BorrowingPolicy
{
    private function has(User $user, string $ability): bool
    {
        return in_array($user->level, config("permissions.abilities.borrowings.{$ability}", []), true);
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function view(User $user, Borrowing $borrowing): bool
    {
        if ($this->has($user, 'manageAll') || $this->has($user, 'approve') || $this->has($user, 'review')) {
            return true;
        }
        if ($this->has($user, 'viewUnit')) {
            $unitIds = \App\Models\Unit::relatedUnitIds($user->unit_id);
            return ! empty($unitIds) && (in_array($borrowing->owner_unit_id, $unitIds, true) || $borrowing->items()->whereIn('owner_unit_id', $unitIds)->exists());
        }
        if ($this->has($user, 'academicSanction')) {
            return $user->unit_id && $borrowing->requester_unit_id === $user->unit_id;
        }

        return $borrowing->borrower_user_id === $user->id;
    }

    public function update(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'manageAll');
    }

    public function delete(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'manageAll');
    }

    public function review(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'review') && in_array($borrowing->status, ['Menunggu Pemeriksaan Sarpras', 'Diajukan Kembali'], true);
    }

    public function approve(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'approve') && in_array($borrowing->status, ['Menunggu Persetujuan Rektor', 'Menunggu Pemeriksaan Sarpras'], true);
    }

    public function approveCrossUnit(User $user, Borrowing $borrowing): bool
    {
        if (! in_array($borrowing->status, ['Menunggu Persetujuan Kalab/Aslab', 'Diverifikasi Aslab (Menunggu Kalab)', 'Disetujui Kalab (Menunggu Aslab)'], true)) return false;
        if ($borrowing->status === 'Diverifikasi Aslab (Menunggu Kalab)' && $user->level === 'Aslab') return false;
        if ($borrowing->status === 'Disetujui Kalab (Menunggu Aslab)' && $user->level === 'Kalab') return false;
        if (! $this->has($user, 'approveCrossUnit')) return false;
        if ($user->level === 'Admin') return true;
        $unitIds = \App\Models\Unit::relatedUnitIds($user->unit_id);
        return ! empty($unitIds) && (
            in_array($borrowing->owner_unit_id, $unitIds, true)
            || $borrowing->items()->whereIn('owner_unit_id', $unitIds)->exists()
        );
    }

    public function rejectCrossUnit(User $user, Borrowing $borrowing): bool
    {
        return $this->approveCrossUnit($user, $borrowing);
    }

    public function handover(User $user, Borrowing $borrowing): bool
    {
        if (! in_array($borrowing->status, ['Disetujui', 'Menunggu Serah Terima'], true)) return false;
        if ($this->has($user, 'review')) return true;
        $unitIds = \App\Models\Unit::relatedUnitIds($user->unit_id);
        return $this->has($user, 'operateUnit') && ! empty($unitIds) && (in_array($borrowing->owner_unit_id, $unitIds, true) || $borrowing->items()->whereIn('owner_unit_id', $unitIds)->exists());
    }

    public function receiveReturn(User $user, Borrowing $borrowing): bool
    {
        if (! in_array($borrowing->status, ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian'], true)) return false;
        if ($this->has($user, 'review')) return true;
        $unitIds = \App\Models\Unit::relatedUnitIds($user->unit_id);
        return $this->has($user, 'operateUnit') && ! empty($unitIds) && (in_array($borrowing->owner_unit_id, $unitIds, true) || $borrowing->items()->whereIn('owner_unit_id', $unitIds)->exists());
    }

    public function compensation(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'approve') && $borrowing->status === 'Perlu Tindak Lanjut';
    }

    public function academicSanction(User $user, Borrowing $borrowing): bool
    {
        return $this->has($user, 'academicSanction') && ($user->level === 'Admin' || ($user->unit_id && $borrowing->requester_unit_id === $user->unit_id)) && $borrowing->borrower_role === 'Mahasiswa' && $borrowing->status === 'Perlu Tindak Lanjut';
    }

    public function cancel(User $user, Borrowing $borrowing): bool
    {
        return $borrowing->borrower_user_id === $user->id
            && in_array($borrowing->status, ['Menunggu Pemeriksaan Sarpras', 'Perlu Perbaikan', 'Diajukan Kembali', 'Menunggu Persetujuan Kalab/Aslab', 'Menunggu Persetujuan Rektor'], true);
    }

    public function revise(User $user, Borrowing $borrowing): bool
    {
        return $borrowing->borrower_user_id === $user->id && $borrowing->status === 'Perlu Perbaikan';
    }
}
