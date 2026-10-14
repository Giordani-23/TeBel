<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TimerSettingsRequest extends FormRequest
{
    /**
     * Otorisasi ditangani middleware 'auth'.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Batas stepper Setting Timer (Bagian 6.7 brief) — default & batas di config/tebel.php.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $timer = config('tebel.timer');

        return [
            'study_minutes' => [
                'required',
                'integer',
                "min:{$timer['study']['min']}",
                "max:{$timer['study']['max']}",
            ],
            'break_minutes' => [
                'required',
                'integer',
                "min:{$timer['break']['min']}",
                "max:{$timer['break']['max']}",
            ],
            'repetitions' => [
                'required',
                'integer',
                "min:{$timer['repetitions']['min']}",
                "max:{$timer['repetitions']['max']}",
            ],
        ];
    }

    /**
     * Kamus atribut untuk pesan validasi Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'study_minutes' => 'durasi belajar',
            'break_minutes' => 'durasi istirahat',
            'repetitions' => 'jumlah repetisi',
        ];
    }
}
