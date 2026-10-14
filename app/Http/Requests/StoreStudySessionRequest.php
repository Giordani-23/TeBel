<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreStudySessionRequest extends FormRequest
{
    /**
     * Otorisasi ditangani middleware 'auth' + StudySessionPolicy::create.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'subject' => ['required', 'string', 'min:1', 'max:100'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'planned_study_minutes' => ['required', 'integer', 'min:1', 'max:120'],
            'planned_break_minutes' => ['required', 'integer', 'min:0', 'max:60'],
            'planned_repetitions' => ['required', 'integer', 'min:1', 'max:10'],
            'completed_repetitions' => ['required', 'integer', 'min:0', 'max:10', 'lte:planned_repetitions'],
            'study_seconds' => ['required', 'integer', 'min:0'], // maksimum dihitung di withValidator
            'focus_seconds' => ['required', 'integer', 'min:0', 'lte:study_seconds'],
            'drowsy_count' => ['required', 'integer', 'min:0', 'max:1000'],
            'face_covered_count' => ['required', 'integer', 'min:0', 'max:1000'],
            'face_lost_count' => ['required', 'integer', 'min:0', 'max:1000'],
            'end_reason' => ['required', 'string', 'in:completed,user_stopped,auto_no_response,auto_face_covered'],
            'started_at' => ['required', 'date'],
            'ended_at' => ['required', 'date', 'after_or_equal:started_at'],
        ];
    }

    /**
     * Batas atas study_seconds: rencana × repetisi + toleransi 10 menit.
     *
     * @param  Validator  $validator
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $planned = (int) $this->input('planned_study_minutes', 0);
            $repetitions = (int) $this->input('planned_repetitions', 0);
            $maxSeconds = $planned * $repetitions * 60 + 600;

            if ((int) $this->input('study_seconds', 0) > $maxSeconds) {
                $validator->errors()->add(
                    'study_seconds',
                    'Durasi belajar tidak masuk akal dibanding pengaturan sesi yang dikirim.',
                );
            }
        });
    }

    /**
     * Kamus atribut untuk pesan validasi Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'subject' => 'mapel',
            'notes' => 'materi',
            'planned_study_minutes' => 'durasi belajar rencana',
            'planned_break_minutes' => 'durasi istirahat rencana',
            'planned_repetitions' => 'jumlah repetisi rencana',
            'completed_repetitions' => 'jumlah repetisi selesai',
            'study_seconds' => 'durasi belajar',
            'focus_seconds' => 'durasi fokus',
            'drowsy_count' => 'jumlah kantuk',
            'face_covered_count' => 'jumlah wajah tertutup',
            'face_lost_count' => 'jumlah wajah hilang',
            'end_reason' => 'alasan berakhir',
            'started_at' => 'waktu mulai',
            'ended_at' => 'waktu selesai',
        ];
    }
}
