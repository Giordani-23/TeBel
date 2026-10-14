{{-- Grafik tren fokus (sparkline SVG) — digambar server-side tanpa library chart --}}
@php($hasPoints = count($points) > 0)

@if ($hasPoints)
    <svg class="trend-svg" viewBox="0 0 1000 170" role="img"
         aria-label="Grafik tren skor fokus pada {{ count($points) }} sesi terakhir">
        <defs>
            <linearGradient id="trendFill" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="#0F766E" stop-opacity="0.18"/>
                <stop offset="100%" stop-color="#0F766E" stop-opacity="0"/>
            </linearGradient>
        </defs>

        {{-- Garis bantu mendatar: 100%, 80%, 60% --}}
        @foreach ([['100%', 30], ['80%', 82.5], ['60%', 135]] as [$label, $y])
            <text x="40" y="{{ $y + 4 }}" class="trend-axis" text-anchor="end">{{ $label }}</text>
            <line x1="50" y1="{{ $y }}" x2="970" y2="{{ $y }}" class="trend-grid"/>
        @endforeach

        {{-- Area di bawah garis --}}
        <polygon
            points="{{ collect($points)->map(fn ($p) => $p['x'].','.$p['y'])->join(' ') }} {{ $points[array_key_last($points)]['x'] }},135 {{ $points[0]['x'] }},135"
            fill="url(#trendFill)"/>

        {{-- Garis tren --}}
        <polyline
            points="{{ collect($points)->map(fn ($p) => $p['x'].','.$p['y'])->join(' ') }}"
            fill="none" stroke="#005C55" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>

        {{-- Titik + label nilai + label tanggal --}}
        @foreach ($points as $point)
            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="5"
                    fill="#fff" stroke="#005C55" stroke-width="2.5"/>
            <text x="{{ $point['x'] }}" y="{{ $point['y'] - 14 }}" class="trend-value"
                  text-anchor="middle">{{ $point['label'] }}</text>
            <text x="{{ $point['x'] }}" y="160" class="trend-date" text-anchor="middle">{{ $point['date'] }}</text>
        @endforeach
    </svg>
@else
    <p class="trend-empty">Belum cukup sesi untuk menampilkan grafik tren.</p>
@endif
