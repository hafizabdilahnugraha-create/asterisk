<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Latihan {{ $category }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f4f6fb;
            color: #1f2937;
            line-height: 1.6;
        }
        .container { max-width: 820px; margin: 0 auto; padding: 32px 20px 64px; }
        .summary-card, .result-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .summary-card { text-align: center; }
        .score-value { font-size: 36px; font-weight: 800; color: #183d86; margin: 8px 0; }
        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
            background-color: {{ $passed ? '#16a34a' : '#dc2626' }};
        }
        .meta { font-size: 14px; color: #4b5563; margin: 8px 0 0; }
        .explanation {
            margin-top: 10px;
            padding: 12px 14px;
            border-radius: 10px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            color: #334155;
        }
        .btn-back {
            display: inline-block;
            margin-top: 12px;
            background-color: #183d86;
            color: #ffffff;
            text-decoration: none;
            font-weight: 700;
            padding: 12px 24px;
            border-radius: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="summary-card">
            <h1 style="margin:0; font-size:22px;">Hasil Latihan {{ $category }}</h1>
            <div class="score-value">{{ $totalScore }} / {{ $maxScore }}</div>
            <span class="status-badge">{{ $passed ? 'LULUS PASSING GRADE' : 'BELUM LULUS' }}</span>
            <p class="meta">Ambang batas {{ $category }}: {{ $passingGrade }}</p>
            <a href="{{ $indexRoute }}" class="btn-back">Ulangi Latihan</a>
        </div>

        @foreach ($questions as $index => $q)
            @php
                $chosen = $answers[$q->id] ?? null;
                $earned = ($chosen && isset($q->scores[$chosen])) ? (int) $q->scores[$chosen] : 0;
            @endphp

            <div class="result-card">
                <strong style="color:#183d86;">Soal No. {{ $index + 1 }} — Poin: {{ $earned }}</strong>
                <p style="overflow-wrap:anywhere;">
                    {!! nl2br(e(html_entity_decode($q->question_text ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))) !!}
                </p>

                @if ($q->question_image)
                    <div style="margin:12px 0;">
                        <img src="{{ asset($q->question_image) }}" alt="Gambar Soal" style="max-width:100%; border-radius:10px; border:1px solid #e5e7eb;">
                    </div>
                @endif

                <p class="meta">Jawaban Anda: <strong>{{ $chosen ?? 'Tidak dijawab' }}</strong></p>
                <p class="meta">Kunci / Poin Tertinggi: <strong>{{ $q->correct_answer ?? '-' }}</strong></p>

                @if ($q->explanation)
                    <div class="explanation">
                        <strong>Pembahasan:</strong>
                        {!! nl2br(e(html_entity_decode($q->explanation, ENT_QUOTES | ENT_HTML5, 'UTF-8'))) !!}
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>