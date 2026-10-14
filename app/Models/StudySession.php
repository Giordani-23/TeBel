<?php

namespace App\Models;

use Database\Factories\StudySessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'user_id',
    'subject',
    'notes',
    'planned_study_minutes',
    'planned_break_minutes',
    'planned_repetitions',
    'completed_repetitions',
    'study_seconds',
    'focus_seconds',
    'drowsy_count',
    'face_covered_count',
    'face_lost_count',
    'end_reason',
    'started_at',
    'ended_at',
])]
class StudySession extends Model
{
    /** @use HasFactory<StudySessionFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'planned_study_minutes' => 'integer',
            'planned_break_minutes' => 'integer',
            'planned_repetitions' => 'integer',
            'completed_repetitions' => 'integer',
            'study_seconds' => 'integer',
            'focus_seconds' => 'integer',
            'focus_percent' => 'integer',
            'drowsy_count' => 'integer',
            'face_covered_count' => 'integer',
            'face_lost_count' => 'integer',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Batasi query ke sesi milik user tertentu. */
    public function scopeForUser(Builder $query, int $userId): Builder
    {
        return $query->where('user_id', $userId);
    }

    /** Cari di subjek atau catatan materi (dipakai toolbar pencarian). */
    public function scopeSearch(Builder $query, ?string $q): Builder
    {
        if ($q === null || trim($q) === '') {
            return $query;
        }

        $term = '%'.trim($q).'%';

        return $query->where(function (Builder $inner) use ($term) {
            $inner->where('subject', 'like', $term)
                ->orWhere('notes', 'like', $term);
        });
    }

    /** Saring berdasarkan rentang waktu: '7', '30', atau lainnya = semua. */
    public function scopeInRange(Builder $query, ?string $range): Builder
    {
        return match ($range) {
            '7' => $query->where('started_at', '>=', now()->subDays(7)),
            '30' => $query->where('started_at', '>=', now()->subDays(30)),
            default => $query,
        };
    }

    /** Kategori focus badge (Bagian 6.4): >=85 Tinggi, 70-84 Baik, <70 Seimbang. */
    public function getFocusCategoryAttribute(): string
    {
        $high = (int) config('tebel.focus.high_threshold', 85);
        $good = (int) config('tebel.focus.good_threshold', 70);

        return match (true) {
            $this->focus_percent >= $high => 'Fokus Tinggi',
            $this->focus_percent >= $good => 'Fokus Baik',
            default => 'Fokus Seimbang',
        };
    }

    /** Warna badge kategori: sukses (hijau), brand (teal), info (biru). */
    public function getFocusCategoryToneAttribute(): string
    {
        return match ($this->focus_category) {
            'Fokus Tinggi' => 'high',
            'Fokus Baik' => 'good',
            default => 'balanced',
        };
    }

    /** Durasi belajar aktual dalam menit, dibulatkan. */
    public function getStudyMinutesAttribute(): int
    {
        return (int) round($this->study_seconds / 60);
    }

    /** Contoh: "25 menit" atau "1 jam 5 menit". */
    public function getDurationFormattedAttribute(): string
    {
        $minutes = $this->study_minutes;

        if ($minutes < 60) {
            return $minutes.' menit';
        }

        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        return $rest > 0 ? "{$hours} jam {$rest} menit" : "{$hours} jam";
    }

    /** Label alasan sesi berakhir (Bahasa Indonesia). */
    public function getEndReasonLabelAttribute(): string
    {
        return match ($this->end_reason) {
            'completed' => 'Selesai sempurna',
            'user_stopped' => 'Dihentikan pengguna',
            'auto_no_response' => 'Berhenti otomatis (tanpa respons 5 menit)',
            'auto_face_covered' => 'Berhenti otomatis (wajah tertutup terus-menerus)',
            default => $this->end_reason,
        };
    }

    /** Waktu mulai dalam gaya Indonesia, contoh: "01 Okt 2026, 18.15 WIB". */
    public function getStartedAtLabelAttribute(): string
    {
        return sprintf(
            '%s %s WIB',
            $this->calendar_day.' '.$this->calendar_month.' '.$this->started_at->year,
            $this->started_at->format('H.i'),
        );
    }

    /** Tanggal kalender untuk badge, contoh: "01". */
    public function getCalendarDayAttribute(): string
    {
        return sprintf('%02d', $this->started_at->day);
    }

    /** Bulan pendek Bahasa Indonesia untuk badge, contoh: "OKT". */
    public function getCalendarMonthAttribute(): string
    {
        $months = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

        return strtoupper($months[$this->started_at->month]);
    }

    /** Kapsul waktu hari, contoh: "Malam (21.00 WIB)". */
    public function getTimeOfDayAttribute(): string
    {
        $hour = (int) $this->started_at->format('G');

        $label = match (true) {
            $hour >= 19 => 'Malam',
            $hour >= 16 => 'Sore',
            $hour >= 11 => 'Siang',
            default => 'Pagi',
        };

        return "{$label} ({$this->started_at->format('H.i')} WIB)";
    }

    /** Total peringatan (kantuk + wajah tertutup + wajah hilang). */
    public function getTotalWarningsAttribute(): int
    {
        return $this->drowsy_count + $this->face_covered_count + $this->face_lost_count;
    }

    /** Indikator ringkas baris meta di kartu riwayat. */
    public function getMetaIndicatorAttribute(): string
    {
        if ($this->total_warnings === 0) {
            return 'Nol distraksi terdeteksi';
        }

        if ($this->focus_percent >= (int) config('tebel.focus.high_threshold', 85)) {
            return "Gaze locked: {$this->focus_percent}%";
        }

        return "{$this->total_warnings} Peringatan Postur";
    }

    /** Penyebab dominan sesi — dipilih dari hitungan peringatan terbesar. */
    public function getDominantCauseAttribute(): string
    {
        $causes = [
            'face_lost' => $this->face_lost_count,
            'face_covered' => $this->face_covered_count,
            'drowsy' => $this->drowsy_count,
        ];

        arsort($causes);
        $top = array_key_first($causes);

        if ($causes[$top] === 0) {
            return 'Pandangan optimal';
        }

        return match ($top) {
            'face_lost' => 'Wajah hilang dari kamera',
            'face_covered' => 'Wajah tertutup tangan',
            default => 'Mengantuk',
        };
    }

    /** Ikon Material Symbols untuk penyebab dominan. */
    public function getDominantCauseIconAttribute(): string
    {
        return match ($this->dominant_cause) {
            'Wajah hilang dari kamera' => 'person_off',
            'Wajah tertutup tangan' => 'front_hand',
            'Mengantuk' => 'bedtime',
            default => 'verified',
        };
    }
}
