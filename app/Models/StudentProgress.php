<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudentProgress extends Model
{
    use HasFactory;

    protected $table = 'student_progress';

    protected $fillable = [
        'user_id',
        'subbab_1_completed',
        'subbab_1_score',
        'subbab_2_completed',
        'subbab_2_score',
        'subbab_3_completed',
        'subbab_3_score',
        'subbab_4_completed',
        'subbab_4_score',
        'evaluasi_completed',
        'evaluasi_score',
        'evaluasi_benar',
        'total_progress',
        'status',
        'last_activity_at',
    ];

    protected $casts = [
        'subbab_1_completed' => 'boolean',
        'subbab_2_completed' => 'boolean',
        'subbab_3_completed' => 'boolean',
        'subbab_4_completed' => 'boolean',
        'evaluasi_completed' => 'boolean',
        'last_activity_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper to recalculate total progress percentage and status
     */
    public function recalculateProgress(): void
    {
        $completedSubbabs = 0;
        if ($this->subbab_1_completed) $completedSubbabs++;
        if ($this->subbab_2_completed) $completedSubbabs++;
        if ($this->subbab_3_completed) $completedSubbabs++;
        if ($this->subbab_4_completed) $completedSubbabs++;

        // 20% per subbab (80% total), evaluasi akhir 20%
        $pct = $completedSubbabs * 20;
        if ($this->evaluasi_completed) {
            $pct += 20;
            $this->status = 'Tuntas Evaluasi';
        } elseif ($pct > 0) {
            $this->status = 'Sedang Belajar';
        } else {
            $this->status = 'Baru Mendaftar';
        }

        $this->total_progress = min(100, $pct);
        $this->last_activity_at = now();
        $this->save();
    }
}
