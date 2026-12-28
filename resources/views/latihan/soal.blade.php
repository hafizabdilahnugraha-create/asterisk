<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan {{ $category }}</title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f4f6fb;
            color: #1f2937;
            line-height: 1.6;
        }
        .container {
            max-width: 820px;
            margin: 0 auto;
            padding: 32px 20px 64px;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .page-title {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            color: #111827;
        }
        .badge-count {
            background-color: #e8eefb;
            color: #183d86;
            font-size: 13px;
            font-weight: 700;
            padding: 6px 14px;
            border-radius: 999px;
        }
        .question-card {
            background-color: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        .question-number {
            display: inline-block;
            font-size: 13px;
            font-weight: 700;
            color: #183d86;
            background-color: #eef2ff;
            padding: 4px 12px;
            border-radius: 999px;
            margin-bottom: 12px;
        }
        .question-text {
            margin: 0 0 18px;
            font-size: 15.5px;
            color: #111827;
            overflow-wrap: anywhere;
        }
        .question-image {
            margin: 14px 0 18px;
            text-align: center;
        }
        .question-image img {
            max-width: 100%;
            height: auto;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
        }
        .options-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        .option-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 12px 16px;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .option-item:hover {
            border-color: #183d86;
            background-color: #f8faff;
        }
        .option-item:has(input:checked) {
            border-color: #183d86;
            background-color: #eef2ff;
        }
        .option-item input[type="radio"] {
            margin-top: 5px;
            accent-color: #183d86;
            flex-shrink: 0;
        }
        .option-text {
            font-size: 14.5px;
            color: #1f2937;
            overflow-wrap: anywhere;
        }
        .submit-bar {
            margin-top: 28px;
            text-align: right;
        }
        .btn-submit {
            background-color: #183d86;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px 28px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: background-color 0.15s ease;
        }
        .btn-submit:hover {
            background-color: #122e66;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="page-header">
            <h1 class="page-title">Latihan {{ $category }}</h1>
            <span class="badge-count">{{ $questions->count() }} Soal</span>
        </div>

        <form action="{{ $submitRoute }}" method="POST">
            @csrf

            @foreach ($questions as $index => $q)
                <div class="question-card">
                    <span class="question-number">Soal No. {{ $index + 1 }}</span>

                    <div class="question-text">
                        {!! nl2br(e(html_entity_decode($q->question_text ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'))) !!}
                    </div>

                    @if ($q->question_image)
                        <div class="question-image">
                            <img src="{{ asset($q->question_image) }}" alt="Gambar Soal {{ $index + 1 }}">
                        </div>
                    @endif

                    <div class="options-list">
                        @foreach ($q->options as $key => $label)
                            @if (!is_null($label) && $label !== '')
                                <label class="option-item">
                                    <input type="radio" name="answers[{{ $q->id }}]" value="{{ $key }}">
                                    <span class="option-text">
                                        <strong>{{ $key }}.</strong>
                                        {{ html_entity_decode($label, ENT_QUOTES | ENT_HTML5, 'UTF-8') }}
                                    </span>
                                </label>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="submit-bar">
                <button type="submit" class="btn-submit">Selesai & Lihat Skor</button>
            </div>
        </form>
    </div>
</body>
</html>