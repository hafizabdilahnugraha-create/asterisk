<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Materi CPNS — Asterisk Bimbel CPNS</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #f6f8fc;
            --surface: #ffffff;
            --border: #e2e8f0;
            --text: #0f172a;
            --muted: #64748b;
            --navy: #143778;
            --navy-hover: #0e2a5c;
            --blue-soft: #eff6ff;
            --blue-border: #bfdbfe;
            --blue-text: #1d4ed8;
            --indigo-soft: #eef2ff;
            --indigo-border: #c7d2fe;
            --indigo-text: #4338ca;
            --teal-soft: #ecfeff;
            --teal-border: #a5f3fc;
            --teal-text: #0e7490;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: radial-gradient(circle at top center, #eaf0fb 0%, var(--bg) 420px);
            color: var(--text);
            line-height: 1.55;
            min-height: 100vh;
        }

        .container {
            max-width: 1180px;
            margin: 0 auto;
            padding: 36px 20px 64px;
        }

        /* Header */
        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: var(--navy);
            font-size: 14px;
            font-weight: 600;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--border);
            transition: all 0.18s ease;
            margin-bottom: 20px;
        }

        .back-link:hover {
            background: #ffffff;
            border-color: var(--blue-border);
            transform: translateX(-2px);
        }

        .page-header {
            margin-bottom: 28px;
        }

        .page-eyebrow {
            display: inline-block;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--navy);
            margin-bottom: 8px;
        }

        .page-header h1 {
            margin: 0;
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text);
        }

        .page-header p {
            margin: 8px 0 0;
            font-size: 15px;
            color: var(--muted);
            max-width: 640px;
        }

        /* Filter Tabs */
        .tabs-row {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 18px;
        }

        .tab-btn {
            text-decoration: none;
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            background: var(--surface);
            border: 1px solid var(--border);
            transition: all 0.18s ease;
        }

        .tab-btn:hover {
            border-color: #cbd5e1;
            background: #f8fafc;
        }

        .tab-btn.active {
            background: var(--navy);
            color: #ffffff;
            border-color: var(--navy);
            box-shadow: 0 6px 16px rgba(20, 55, 120, 0.2);
        }

        /* Subtopic Filter Chips */
        .subtopic-row {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 8px;
            margin-bottom: 28px;
            padding: 14px 18px;
            background: rgba(255, 255, 255, 0.85);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .subtopic-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--muted);
            margin-right: 4px;
        }

        .chip-link {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 600;
            color: #475569;
            background: #ffffff;
            border: 1px solid var(--border);
            transition: all 0.16s ease;
        }

        .chip-link:hover {
            border-color: #93c5fd;
            color: var(--blue-text);
        }

        .chip-link.active {
            background: var(--blue-soft);
            border-color: #60a5fa;
            color: var(--navy);
        }

        /* Grid Cards */
        .materi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
            align-items: stretch;
        }

        .materi-card {
            position: relative;
            display: flex;
            flex-direction: column;
            background: var(--surface);
            border: 1px solid #e6ecf5;
            border-radius: 20px;
            padding: 26px 24px 22px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .materi-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 36px rgba(15, 23, 42, 0.09);
        }

        .materi-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #103783 0%, #2563eb 100%);
        }

        .materi-card.cat-tiu::before {
            background: linear-gradient(90deg, #4338ca 0%, #7c3aed 100%);
        }

        .materi-card.cat-tkp::before {
            background: linear-gradient(90deg, #0f766e 0%, #0891b2 100%);
        }

        .card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 14px;
        }

        .badge-cat {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            background: var(--blue-soft);
            color: var(--navy);
        }

        .cat-tiu .badge-cat {
            background: var(--indigo-soft);
            color: var(--indigo-text);
        }

        .cat-tkp .badge-cat {
            background: var(--teal-soft);
            color: var(--teal-text);
        }

        .badge-pages {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            background: #f1f5f9;
            padding: 4px 10px;
            border-radius: 8px;
            white-space: nowrap;
        }

        .card-title {
            margin: 0 0 12px;
            font-size: 19px;
            font-weight: 800;
            line-height: 1.3;
            color: var(--text);
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-bottom: 14px;
        }

        .tag-pill {
            font-size: 12px;
            font-weight: 600;
            padding: 4px 11px;
            border-radius: 999px;
            background: var(--blue-soft);
            border: 1px solid var(--blue-border);
            color: var(--blue-text);
        }

        .cat-tiu .tag-pill {
            background: var(--indigo-soft);
            border-color: var(--indigo-border);
            color: var(--indigo-text);
        }

        .cat-tkp .tag-pill {
            background: var(--teal-soft);
            border-color: var(--teal-border);
            color: var(--teal-text);
        }

        .card-desc {
            margin: 0 0 20px;
            font-size: 14px;
            color: #475569;
            line-height: 1.6;
        }

        .card-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
        }

        .card-meta {
            margin: 0 0 14px;
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 500;
        }

        .card-actions {
            display: flex;
            gap: 10px;
        }

        .btn-primary {
            flex: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            background: var(--navy);
            color: #ffffff;
            font-family: inherit;
            font-size: 14px;
            font-weight: 700;
            padding: 11px 18px;
            border-radius: 999px;
            transition: background 0.18s ease, transform 0.15s ease;
        }

        .btn-primary:hover {
            background: var(--navy-hover);
        }

        .btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            background: #f1f5f9;
            color: #334155;
            border: 1px solid #e2e8f0;
            font-size: 14px;
            font-weight: 600;
            padding: 11px 18px;
            border-radius: 12px;
            white-space: nowrap;
            transition: background 0.18s ease;
        }

        .btn-secondary:hover {
            background: #e2e8f0;
        }

        .badge-soon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 16px;
            border-radius: 999px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #b45309;
            font-size: 13.5px;
            font-weight: 700;
        }

        /* Empty State */
        .empty-state {
            background: var(--surface);
            border: 1.5px dashed #cbd5e1;
            border-radius: 20px;
            padding: 48px 24px;
            text-align: center;
            color: var(--muted);
            font-size: 15px;
        }

        /* Modal Preview PDF */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
            background: rgba(15, 23, 42, 0.72);
            backdrop-filter: blur(4px);
        }

        .modal-backdrop.is-open {
            display: flex;
        }

        .modal-dialog {
            display: flex;
            flex-direction: column;
            width: 100%;
            max-width: 1040px;
            height: 90vh;
            background: #ffffff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.3);
        }

        .modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border);
            background: #f8fafc;
        }

        .modal-title {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: var(--text);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .modal-tools {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .tool-btn {
            text-decoration: none;
            border: 1px solid var(--border);
            background: #ffffff;
            color: #334155;
            font-family: inherit;
            font-size: 12.5px;
            font-weight: 600;
            padding: 7px 12px;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.15s ease;
        }

        .tool-btn:hover {
            background: #f1f5f9;
        }

        .tool-btn-primary {
            background: var(--navy);
            border-color: var(--navy);
            color: #ffffff;
        }

        .tool-btn-primary:hover {
            background: var(--navy-hover);
        }

        .tool-close {
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 18px;
            font-weight: 700;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .tool-close:hover {
            background: #e2e8f0;
            color: var(--text);
        }

        .modal-frame {
            flex: 1;
            width: 100%;
            border: none;
            background: #e2e8f0;
        }

        body.modal-open {
            overflow: hidden;
        }

        /* Responsive */
        @media (max-width: 960px) {
            .materi-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 640px) {
            .container {
                padding: 24px 16px 48px;
            }
            .materi-grid {
                grid-template-columns: 1fr;
            }
            .modal-header {
                flex-wrap: wrap;
            }
            .modal-title {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <main class="container">
        <a href="{{ url('/') }}" class="back-link">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5"></path>
                <path d="m12 19-7-7 7-7"></path>
            </svg>
            Kembali ke Beranda
        </a>

        <header class="page-header">
            <span class="page-eyebrow">Asterisk Bimbel CPNS</span>
            <h1>Menu Materi CPNS</h1>
            <p>Pilih kategori dan modul belajar untuk membaca langsung di halaman ini atau mengunduh PDF.</p>
        </header>

        {{-- Tab Kategori Utama --}}
        <nav class="tabs-row" aria-label="Kategori Materi">
            @foreach (['semua' => 'Semua Materi', 'twk' => 'TWK', 'tiu' => 'TIU', 'tkp' => 'TKP'] as $key => $label)
                <a href="{{ route('materi.index', $key === 'semua' ? [] : ['kategori' => $key]) }}"
                   class="tab-btn {{ $kategori === $key ? 'active' : '' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

       
        {{-- Filter Sub-topik Khusus TWK & TIU --}}
        @if ($kategori === 'twk')
            <div class="subtopic-row">
                <span class="subtopic-label">Cakupan TWK:</span>
                    <a href="{{ route('materi.index', ['kategori' => 'twk']) }}"
                        class="chip-link {{ $subtopik === 'semua' ? 'active' : '' }}">
                        Semua
                    </a>
            @foreach ($daftarSubtopikTwk as $chip)
                @php $chipSlug = strtolower($chip); @endphp
                <a href="{{ route('materi.index', ['kategori' => 'twk', 'subtopik' => $chipSlug]) }}"
                    class="chip-link {{ $subtopik === $chipSlug ? 'active' : '' }}">
                    {{ $chip }}
                </a>
            @endforeach
        </div>
        @elseif ($kategori === 'tiu')
            <div class="subtopic-row">
                <span class="subtopic-label">Cakupan TIU:</span>
                    <a href="{{ route('materi.index', ['kategori' => 'tiu']) }}"
                        class="chip-link {{ $subtopik === 'semua' ? 'active' : '' }}">
                        Semua
                    </a>
            @foreach ($daftarSubtopikTiu as $chip)
                @php $chipSlug = strtolower($chip); @endphp
                    <a href="{{ route('materi.index', ['kategori' => 'tiu', 'subtopik' => $chipSlug]) }}"
                        class="chip-link {{ $subtopik === $chipSlug ? 'active' : '' }}">
                        {{ $chip }}
                    </a>
                @endforeach
            </div>
        @elseif ($kategori === 'tkp')
            <div class="subtopic-row">
                <span class="subtopic-label">Cakupan TKP:</span>
                <a href="{{ route('materi.index', ['kategori' => 'tkp']) }}"
                   class="chip-link {{ $subtopik === 'semua' ? 'active' : '' }}">
                    Semua
                </a>
                @foreach ($daftarSubtopikTkp as $chip)
                    @php $chipSlug = strtolower($chip); @endphp
                    <a href="{{ route('materi.index', ['kategori' => 'tkp', 'subtopik' => $chipSlug]) }}"
                       class="chip-link {{ $subtopik === $chipSlug ? 'active' : '' }}">
                        {{ $chip }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Grid Kartu Materi --}}
        @if ($materiFiltered->isEmpty())
            <div class="empty-state">
                Materi untuk kategori ini belum tersedia. Silakan cek kembali secara berkala.
            </div>
        @else
            <section class="materi-grid">
                @foreach ($materiFiltered as $item)
                    <article class="materi-card cat-{{ $item['kategori'] }}">
                        <div class="card-top">
                            <span class="badge-cat">{{ $item['kategori'] }}</span>
                            @if ($item['halaman'])
                                <span class="badge-pages">{{ $item['halaman'] }} hal.</span>
                            @endif
                        </div>

                        <h2 class="card-title">{{ $item['judul'] }}</h2>

                        <div class="tag-list">
                            @foreach ($item['subtopik'] as $tag)
                                <span class="tag-pill">{{ $tag }}</span>
                            @endforeach
                        </div>

                        <p class="card-desc">{{ $item['ringkasan'] }}</p>

                        <div class="card-footer">
                            <p class="card-meta">
                                {{ $item['penyusun'] }}@if ($item['tanggal']) &bull; {{ $item['tanggal'] }}@endif
                            </p>

                            @if ($item['status'] === 'tersedia' && $item['file'])
                                @php $pdfUrl = asset($item['file']); @endphp
                                <div class="card-actions">
                                    <button type="button"
                                            class="btn-primary btn-open-pdf"
                                            data-pdf-url="{{ $pdfUrl }}"
                                            data-pdf-title="{{ $item['judul'] }}">
                                        Baca PDF
                                    </button>
                                    <a href="{{ $pdfUrl }}" download class="btn-secondary">
                                        Unduh
                                    </a>
                                </div>
                            @else
                                <div class="badge-soon">Segera Hadir</div>
                            @endif
                        </div>
                    </article>
                @endforeach
            </section>
        @endif
    </main>

    {{-- Modal Preview PDF --}}
    <div id="pdf-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="pdf-modal-title">
        <div class="modal-dialog">
            <div class="modal-header">
                <h3 id="pdf-modal-title" class="modal-title"></h3>
                <div class="modal-tools">
                    <a id="pdf-modal-newtab" href="#" target="_blank" rel="noopener" class="tool-btn">Tab Baru</a>
                    <a id="pdf-modal-download" href="#" download class="tool-btn tool-btn-primary">Unduh</a>
                    <button id="pdf-modal-close" type="button" class="tool-close" aria-label="Tutup">&times;</button>
                </div>
            </div>
            <iframe id="pdf-modal-frame" src="" class="modal-frame" title="Preview Materi PDF"></iframe>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('pdf-modal');
            const frame = document.getElementById('pdf-modal-frame');
            const titleEl = document.getElementById('pdf-modal-title');
            const newTabEl = document.getElementById('pdf-modal-newtab');
            const downloadEl = document.getElementById('pdf-modal-download');
            const closeBtn = document.getElementById('pdf-modal-close');

            function openPdf(url, title) {
                titleEl.textContent = title;
                frame.src = url;
                newTabEl.href = url;
                downloadEl.href = url;
                modal.classList.add('is-open');
                document.body.classList.add('modal-open');
            }

            function closePdf() {
                modal.classList.remove('is-open');
                frame.src = '';
                document.body.classList.remove('modal-open');
            }

            document.querySelectorAll('.btn-open-pdf').forEach((btn) => {
                btn.addEventListener('click', () => openPdf(btn.dataset.pdfUrl, btn.dataset.pdfTitle));
            });

            closeBtn.addEventListener('click', closePdf);
            modal.addEventListener('click', (e) => {
                if (e.target === modal) closePdf();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('is-open')) closePdf();
            });
        })();
    </script>
</body>
</html>