<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Borrowing extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'borrowing_id',
        'asset_id',
        'borrower_name',
        'borrower_role',
        'borrower_user_id',
        'borrow_date',
        'return_date',
        'actual_return_date',
        'purpose',
        'status',
        'approved_by',
        'kalab_approved_by',
        'kalab_approved_at',
        'kalab_rejection_notes', 'aslab_approved_by', 'aslab_approved_at',
        'organization_name', 'requester_unit_id', 'requester_unit_snapshot', 'owner_unit_id', 'owner_unit_snapshot', 'borrowing_category', 'service_request_id', 'borrower_identifier', 'borrower_status_label', 'borrower_email', 'activity_type', 'start_time', 'end_time', 'participant_count', 'required_devices', 'selected_pcs', 'rombel_code', 'session_gender', 'supervisor_lecturer',
        'borrower_phone', 'usage_location', 'sarpras_reviewed_by', 'sarpras_reviewed_at',
        'sarpras_notes', 'rektor_approved_by', 'rektor_approved_at', 'rektor_rejection_notes',
        'handed_over_by', 'handed_over_at', 'guarantee_description', 'guarantee_returned',
        'compensation_required', 'compensation_amount', 'compensation_set_by', 'compensation_set_at', 'compensation_status',
        'academic_sanction_required', 'academic_sanction_notes', 'academic_sanction_status',
        'academic_sanction_recorded_by', 'academic_sanction_recorded_at',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'selected_pcs' => 'array',
        'actual_return_date' => 'date',
        'kalab_approved_at' => 'datetime',
        'aslab_approved_at' => 'datetime',
        'sarpras_reviewed_at' => 'datetime', 'rektor_approved_at' => 'datetime', 'handed_over_at' => 'datetime',
        'compensation_set_at' => 'datetime', 'academic_sanction_recorded_at' => 'datetime',
        'guarantee_returned' => 'boolean', 'compensation_required' => 'boolean', 'academic_sanction_required' => 'boolean',
        'compensation_amount' => 'decimal:2',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($borrowing) {
            if (empty($borrowing->borrowing_id)) {
                $borrowing->borrowing_id = self::generateBorrowingId();
            }
        });
    }

    public static function generateBorrowingId()
    {
        return DB::transaction(function () {
            $lastBorrowing = self::where('borrowing_id', 'LIKE', 'BRW-%')
                ->lockForUpdate()
                ->orderByRaw("CAST(SUBSTRING(borrowing_id FROM '[0-9]+$') AS INTEGER) DESC")
                ->first();

            $lastNumber = 0;
            if ($lastBorrowing) {
                preg_match('/(\d+)$/', $lastBorrowing->borrowing_id, $matches);
                $lastNumber = isset($matches[1]) ? (int) $matches[1] : 0;
            }

            return sprintf('BRW-%03d', $lastNumber + 1);
        });
    }

    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    public function items()
    {
        return $this->hasMany(BorrowingItem::class);
    }

    public function events()
    {
        return $this->hasMany(BorrowingEvent::class)->orderBy('created_at');
    }

    public function returns()
    {
        return $this->hasMany(BorrowingReturn::class)->orderBy('returned_at');
    }

    public function documents()
    {
        return $this->hasMany(BorrowingDocument::class)->orderByDesc('generated_at');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'borrower_user_id');
    }

    public function requesterUnit()
    {
        return $this->belongsTo(Unit::class, 'requester_unit_id');
    }

    public function ownerUnit()
    {
        return $this->belongsTo(Unit::class, 'owner_unit_id');
    }

    public function serviceRequest()
    {
        return $this->belongsTo(AssetRequest::class, 'service_request_id');
    }

    public function rektorApprover()
    {
        return $this->belongsTo(User::class, 'rektor_approved_by');
    }

    public function isOverdue(): bool
    {
        return in_array($this->status, ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian', 'Perlu Tindak Lanjut'], true)
            && ! $this->actual_return_date
            && $this->return_date->lt(now('Asia/Jakarta')->startOfDay());
    }

    /**
     * Report indicator includes both currently overdue and actually late returns.
     * It is computed at read time and never changes the stored transaction status.
     */
    public function isLateForReport(): bool
    {
        if ($this->actual_return_date) {
            return $this->return_date !== null && $this->actual_return_date->gt($this->return_date);
        }

        return $this->isOverdue();
    }

    public function isDueSoon(): bool
    {
        return in_array($this->status, ['Dipinjam', 'Aktif', 'Terlambat', 'Proses Pengembalian'], true)
            && ! $this->actual_return_date
            && $this->return_date->betweenIncluded(now('Asia/Jakarta')->startOfDay(), now('Asia/Jakarta')->addDays(3)->endOfDay());
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function aslabApprover()
    {
        return $this->belongsTo(User::class, 'aslab_approved_by');
    }

    public function kalabApprover()
    {
        return $this->belongsTo(User::class, 'kalab_approved_by');
    }
}
