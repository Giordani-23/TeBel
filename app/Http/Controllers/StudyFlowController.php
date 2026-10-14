<?php

namespace App\Http\Controllers;

use App\Http\Requests\TimerSettingsRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

/**
 * Alur sesi belajar: aturan → gesture → timer → sesi → review (Fase 4: UI + perpindahan halaman).
 */
class StudyFlowController extends Controller
{
    /** Halaman Setting Timer — tampilkan nilai default dari config. */
    public function timer(): View
    {
        $defaults = [
            'study_minutes' => (int) config('tebel.timer.study.default'),
            'break_minutes' => (int) config('tebel.timer.break.default'),
            'repetitions' => (int) config('tebel.timer.repetitions.default'),
        ];

        return view('study.timer-setup', [
            'defaults' => $defaults,
            'bounds' => config('tebel.timer'),
            'estimate' => $this->formatTotal(
                $defaults['study_minutes'] * $defaults['repetitions']
                + $defaults['break_minutes'] * $defaults['repetitions'],
            ),
        ]);
    }

    /** Ringkas menit jadi teks: "45 menit", "1 jam", atau "2 jam 5 menit". */
    private function formatTotal(int $minutes): string
    {
        $hours = intdiv($minutes, 60);
        $rest = $minutes % 60;

        if ($hours > 0 && $rest > 0) {
            return "{$hours} jam {$rest} menit";
        }

        if ($hours > 0) {
            return "{$hours} jam";
        }

        return "{$rest} menit";
    }

    /** Simpan pengaturan timer ke session lalu lanjut ke halaman sesi. */
    public function storeTimer(TimerSettingsRequest $request): RedirectResponse
    {
        session([
            'study.settings' => [
                'study_minutes' => $request->integer('study_minutes'),
                'break_minutes' => $request->integer('break_minutes'),
                'repetitions' => $request->integer('repetitions'),
            ],
        ]);

        return redirect()->route('sesi.mulai');
    }

    /** Halaman sesi aktif — wajib sudah ada pengaturan timer. */
    public function session(): View|RedirectResponse
    {
        $settings = session('study.settings');

        if (! $settings) {
            return redirect()->route('sesi.timer');
        }

        return view('study.session', ['settings' => $settings]);
    }

    /** Halaman review — hanya bisa dibuka setelah pengaturan timer ada. */
    public function review(): View|RedirectResponse
    {
        $settings = session('study.settings');

        if (! $settings) {
            return redirect()
                ->route('home')
                ->with('status', 'Sesi belum dimulai. Mulai dulu dari halaman aturan sesi, ya.');
        }

        return view('study.review', ['settings' => $settings]);
    }
}
