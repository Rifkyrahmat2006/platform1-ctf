@extends('template.admin.master')

@section('sidebar')
    @include('template.sidebar.admin.home')
@endsection

@section('title')
    Ubah {{ $active }}
@endsection

@section('headmeta')
    <!-- Bootstrap Tagsinput -->
    <link href="{{ asset('vendor/bootstrap4-tagsinput/bootstrap4-tagsinput.css') }}" rel="stylesheet">
    <!-- Bootstrap Toggle -->
    <link href="{{ asset('vendor/bootstrap4-toggle/css/bootstrap4-toggle.min.css') }}" rel="stylesheet">
    <!-- Select2 -->
    <link href="{{ asset('vendor/select2/dist/css/select2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/select2/dist/css/select2-bootstrap4.min.css') }}" rel="stylesheet">
    <meta name="csrf-token" content="{{ Session::token() }}" />
    <style>
        .select2-container .select2-results__option[aria-disabled=true] {
            background-color: #dddfeb !important;
        }

        /* SEO Stats Card - Circular Design */
        .seo-stats-card {
            background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(78, 115, 223, 0.12);
            border: 2px solid #e3e6f0;
        }

        .seo-stats-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 25px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e3e6f0;
        }

        .seo-stats-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: #2c3e50;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .seo-stats-title i {
            color: #4e73df;
            font-size: 1.3rem;
        }

        .seo-stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        @media (max-width: 1200px) {
            .seo-stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .seo-stats-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Circular Progress Container */
        .seo-stat-box {
            background: white;
            border-radius: 20px;
            padding: 20px 15px;
            border: 2px solid #e3e6f0;
            transition: all 0.3s ease;
            position: relative;
            text-align: center;
            min-height: 280px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            width: 100%;
            max-width: 100%;
        }

        .seo-stat-box:hover {
            border-color: #4e73df;
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.2);
            transform: translateY(-5px);
        }

        .seo-stat-label {
            font-size: 0.8rem;
            color: #858796;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .seo-stat-label i {
            color: #4e73df;
            font-size: 1rem;
        }

        /* Circular Progress */
        .circle-progress {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 10px auto 20px;
        }

        .circle-progress svg {
            transform: rotate(-90deg);
            width: 100%;
            height: 100%;
        }

        .circle-progress-bg {
            fill: none;
            stroke: #e3e6f0;
            stroke-width: 10;
        }

        .circle-progress-bar {
            fill: none;
            stroke: #4e73df;
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 1s ease, stroke 0.3s ease;
        }

        .circle-progress-text {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }

        .circle-progress-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: #2c3e50;
            line-height: 1;
        }

        .circle-progress-label {
            font-size: 0.7rem;
            color: #858796;
            font-weight: 600;
            margin-top: 5px;
        }

        /* Status Badge */
        .seo-stat-badge {
            font-size: 0.75rem;
            padding: 6px 16px;
            border-radius: 20px;
            font-weight: 600;
            display: inline-block;
            margin-top: 10px;
        }

        .badge-perfect {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(78, 115, 223, 0.3);
        }

        .badge-excellent {
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(28, 200, 138, 0.3);
        }

        .badge-good {
            background: linear-gradient(135deg, #1cc88a 0%, #17a673 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(28, 200, 138, 0.3);
        }

        .badge-fair {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(246, 194, 62, 0.3);
        }

        .badge-low {
            background: linear-gradient(135deg, #e74a3b 0%, #d32f2f 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(231, 74, 59, 0.3);
        }

        .badge-poor {
            background: linear-gradient(135deg, #b71c1c 0%, #8b0000 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(139, 0, 0, 0.3);
        }

        /* Overall Score - Circular Design */
        .seo-overall-stat {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
            border-radius: 20px;
            padding: 20px 15px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(78, 115, 223, 0.35);
            min-height: 280px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            max-width: 100%;
            transition: background 0.5s ease;
        }

        /* Overall Health Background Colors */
        .seo-overall-stat.overall-perfect {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .seo-overall-stat.overall-good {
            background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        }

        .seo-overall-stat.overall-fair {
            background: linear-gradient(135deg, #f6c23e 0%, #dda20a 100%);
        }

        .seo-overall-stat.overall-low {
            background: linear-gradient(135deg, #e74a3b 0%, #d32f2f 100%);
        }

        .seo-overall-stat.overall-poor {
            background: linear-gradient(135deg, #b71c1c 0%, #8b0000 100%);
        }

        .seo-overall-stat::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
            pointer-events: none;
        }

        .seo-overall-label {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
            opacity: 0.95;
            position: relative;
            z-index: 1;
            font-weight: 600;
        }

        .seo-overall-circle {
            position: relative;
            width: 150px;
            height: 150px;
            margin: 0 auto 20px;
            z-index: 1;
        }

        .seo-overall-circle svg {
            transform: rotate(-90deg);
            width: 100%;
            height: 100%;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .seo-overall-circle .circle-progress-bg {
            stroke: rgba(255, 255, 255, 0.2);
        }

        .seo-overall-circle .circle-progress-bar {
            stroke: white;
            stroke-width: 12;
        }

        .seo-overall-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: white;
        }

        .seo-overall-badge {
            font-size: 0.75rem;
            padding: 6px 18px;
            border-radius: 20px;
            display: inline-block;
            background: rgba(255, 255, 255, 0.25);
            font-weight: 600;
            margin-top: 10px;
            position: relative;
            z-index: 1;
            backdrop-filter: blur(10px);
        }

        /* Color variations for different scores */
        .circle-perfect {
            stroke: #4e73df;
        }

        .circle-good {
            stroke: #1cc88a;
        }

        .circle-fair {
            stroke: #f6c23e;
        }

        .circle-low {
            stroke: #e74a3b;
        }

        .circle-poor {
            stroke: #b71c1c;
        }

        .score-excellent {
            color: #1cc88a;
        }

        .score-good {
            color: #36b9cc;
        }

        .score-fair {
            color: #f6c23e;
        }

        .score-poor {
            color: #e74a3b;
        }

        .badge-seo {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }

        /* AI Chatbot Styles */
        .ai-chatbot-toggle {
            position: fixed;
            bottom: 25px;
            right: 85px;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            border-radius: 50%;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(28, 200, 138, 0.4);
            z-index: 9998;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .ai-chatbot-toggle:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(28, 200, 138, 0.5);
            background: linear-gradient(135deg, #17a673 0%, #0f6848 100%);
        }

        .ai-chatbot-toggle i {
            color: white;
            font-size: 24px;
        }

        .ai-chatbot-container {
            position: fixed;
            bottom: 100px;
            right: 85px;
            width: 400px;
            max-width: calc(100vw - 110px);
            height: 550px;
            max-height: calc(100vh - 150px);
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            z-index: 9999;
            display: none;
            flex-direction: column;
            overflow: hidden;
            animation: slideUp 0.3s ease;
        }

        .ai-chatbot-container.active {
            display: flex;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .ai-chat-header {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .ai-chat-header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .ai-chat-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ai-chat-avatar i {
            font-size: 20px;
        }

        .ai-chat-info h4 {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
        }

        .ai-chat-info span {
            font-size: 0.75rem;
            opacity: 0.9;
        }

        .ai-chat-close {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            color: white;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .ai-chat-close:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .ai-chat-messages {
            flex: 1;
            overflow-y: auto;
            padding: 20px;
            background: #f8f9fc;
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .ai-message {
            display: flex;
            gap: 10px;
            max-width: 85%;
        }

        .ai-message.user {
            align-self: flex-end;
            flex-direction: row-reverse;
        }

        .ai-message-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ai-message.bot .ai-message-avatar {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
        }

        .ai-message.user .ai-message-avatar {
            background: #e3e6f0;
            color: #5a5c69;
        }

        .ai-message-content {
            background: white;
            padding: 12px 16px;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .ai-message.user .ai-message-content {
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            color: white;
        }

        .ai-message-content p {
            margin: 0 0 10px 0;
        }

        .ai-message-content p:last-child {
            margin-bottom: 0;
        }

        .ai-message-content ul,
        .ai-message-content ol {
            margin: 10px 0;
            padding-left: 20px;
        }

        .ai-message-content li {
            margin-bottom: 5px;
        }

        .ai-message-actions {
            display: flex;
            gap: 8px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .ai-action-btn {
            background: #1cc88a;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .ai-action-btn:hover {
            background: #17a673;
            transform: translateY(-1px);
        }

        .ai-typing {
            display: flex;
            gap: 4px;
            padding: 8px 0;
        }

        .ai-typing span {
            width: 8px;
            height: 8px;
            background: #1cc88a;
            border-radius: 50%;
            animation: typing 1.4s infinite ease-in-out;
        }

        .ai-typing span:nth-child(1) {
            animation-delay: -0.32s;
        }

        .ai-typing span:nth-child(2) {
            animation-delay: -0.16s;
        }

        @keyframes typing {

            0%,
            80%,
            100% {
                transform: scale(0.6);
                opacity: 0.6;
            }

            40% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .ai-chat-input-area {
            padding: 15px 20px;
            background: white;
            border-top: 1px solid #e3e6f0;
        }

        .ai-input-wrapper {
            display: flex;
            gap: 10px;
            align-items: flex-end;
        }

        .ai-input-wrapper textarea {
            flex: 1;
            border: 2px solid #e3e6f0;
            border-radius: 20px;
            padding: 12px 18px;
            font-size: 0.9rem;
            resize: none;
            max-height: 100px;
            line-height: 1.4;
            transition: border-color 0.2s;
        }

        .ai-input-wrapper textarea:focus {
            outline: none;
            border-color: #1cc88a;
        }

        .ai-send-btn {
            width: 44px;
            height: 44px;
            background: linear-gradient(135deg, #1cc88a 0%, #13855c 100%);
            border: none;
            border-radius: 50%;
            color: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
            flex-shrink: 0;
        }

        .ai-send-btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(28, 200, 138, 0.4);
        }

        .ai-send-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .ai-status-indicator {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.7rem;
        }

        .ai-status-indicator .dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #1cc88a;
        }

        .ai-status-indicator.offline .dot {
            background: #e74a3b;
        }
    </style>
@endsection

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-2">
        <h1 class="h3 mb-0 text-gray-800">Ubah {{ $active }}</h1>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="/">Beranda</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.index') }}">Landing Page</a></li>
            <li class="breadcrumb-item"><a href="{{ route($route . '.index') }}">{{ $active }}</a></li>
            <li class="breadcrumb-item"><a
                    href="{{ route($route . '.show', ['id' => $data->id]) }}">{{ $data->id }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ubah</li>
        </ol>
    </div>

    <!-- Article Info Bar -->
    <div class="row mb-3">
        <div class="col-12">
            @if (Session::has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Sukses!</strong> {{ Session::get('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            @if (Session::has('danger'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Gagal!</strong> {{ Session::get('danger') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <div class="card shadow-sm border-0" style="background: linear-gradient(135deg, #f8f9fc 0%, #ffffff 100%);">
                <div class="card-body py-3 px-4">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="d-flex flex-wrap align-items-center" style="gap: 25px;">
                            <div class="d-flex align-items-center">
                                <span class="text-muted small mr-2"><i class="fas fa-hashtag"></i> ID:</span>
                                <span class="font-weight-bold text-primary">{{ $data->id }}</span>
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small mr-2"><i class="fas fa-folder"></i> Kategori:</span>
                                @if ($data->categories()->count() > 0)
                                    @foreach ($data->categories as $c)
                                        <span class="badge badge-primary mr-1"
                                            style="font-size: 0.75rem;">{{ $c->name }}</span>
                                    @endforeach
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small mr-2"><i class="fas fa-flag"></i> Status:</span>
                                @if ($data->is_draft == 0 && $data->published_at)
                                    <span class="badge badge-success" style="font-size: 0.75rem;"><i
                                            class="fas fa-check-circle mr-1"></i>Terpublikasi</span>
                                @else
                                    <span class="badge badge-warning text-dark" style="font-size: 0.75rem;"><i
                                            class="fas fa-pencil-alt mr-1"></i>Draf</span>
                                @endif
                            </div>
                            <div class="d-flex align-items-center">
                                <span class="text-muted small mr-2"><i class="fas fa-calendar-alt"></i> Dibuat:</span>
                                <span class="text-dark">{{ $data->createdAtId }}</span>
                            </div>
                            @if ($data->is_draft == 0 && $data->published_at)
                                <div class="d-flex align-items-center">
                                    <span class="text-muted small mr-2"><i class="fas fa-globe"></i> Dipublikasi:</span>
                                    <span class="text-dark">{{ $data->publishedAtId }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="d-flex align-items-center mt-2 mt-md-0" style="gap: 8px;">
                            <a href="{{ route($route . '.index') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                            @if ($data->is_draft == 1 || !$data->published_at)
                                <a href="{{ route('homes.news.preview', ['slug' => $data->id . '-' . $data->title_slug]) }}"
                                    target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye mr-1"></i> Pratinjau Draft
                                </a>
                            @else
                                <a href="{{ route('homes.news.show', ['slug' => $data->id . '-' . $data->title_slug]) }}"
                                    target="_blank" class="btn btn-sm btn-primary">
                                    <i class="fas fa-eye mr-1"></i> Pratinjau
                                </a>
                            @endif
                            @if ($data->is_draft == 1 || !$data->published_at)
                                <button type="button" class="btn btn-sm btn-success"
                                    onclick="publishModal('publish-confirm', '{!! addslashes(htmlspecialchars($data->title)) !!}', '{{ $active }}', '{{ route($route . '.publish') }}','{{ $data->id }}','edit')">
                                    <i class="fas fa-paper-plane mr-1"></i> Publikasi
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- AI Chatbot Toggle Button -->
    <button type="button" class="ai-chatbot-toggle" id="aiChatbotToggle" title="AI Writing Assistant">
        <i class="fas fa-robot"></i>
    </button>

    <!-- AI Chatbot Container -->
    <div class="ai-chatbot-container" id="aiChatbotContainer">
        <div class="ai-chat-header">
            <div class="ai-chat-header-left">
                <div class="ai-chat-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="ai-chat-info">
                    <h4>AI Writing Assistant</h4>
                    <div class="ai-status-indicator" id="aiStatusIndicator">
                        <span class="dot"></span>
                        <span>Online</span>
                    </div>
                </div>
            </div>
            <button type="button" class="ai-chat-close" id="aiChatClose">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="ai-chat-messages" id="aiChatMessages">
            <!-- Welcome Message -->
            <div class="ai-message bot">
                <div class="ai-message-avatar">
                    <i class="fas fa-robot"></i>
                </div>
                <div class="ai-message-content">
                    <p>Halo! 👋 Saya AI Writing Assistant yang siap membantu Anda mengedit artikel.</p>
                    <p>Anda bisa bertanya tentang:</p>
                    <ul>
                        <li>Ide untuk memperkaya konten</li>
                        <li>Outline/kerangka tulisan baru</li>
                        <li>Tambahan paragraf atau section</li>
                        <li>Meta description SEO</li>
                        <li>Perbaikan konten yang ada</li>
                    </ul>
                    <p>Silakan ketik pertanyaan Anda di bawah! 💬</p>
                </div>
            </div>
        </div>

        <div class="ai-chat-input-area">
            <div class="ai-input-wrapper">
                <textarea id="aiChatInput" placeholder="Ketik pesan atau pertanyaan..." rows="1"></textarea>
                <button type="button" class="ai-send-btn" id="aiSendBtn">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- SEO Performance Stats - Always show for realtime analysis -->
    <div class="row">
        <div class="col-12">
            <div class="seo-stats-card">
                <div class="seo-stats-header">
                    <div class="seo-stats-title">
                        <i class="fas fa-chart-line"></i>
                        SEO Performance Analytics
                    </div>
                </div>
                <div class="seo-stats-grid">
                    <div class="seo-overall-stat">
                        <div class="seo-overall-label">Overall Health</div>
                        <div class="seo-overall-circle">
                            <svg viewBox="0 0 160 160">
                                <circle class="circle-progress-bg" cx="80" cy="80" r="70"></circle>
                                <circle class="circle-progress-bar" cx="80" cy="80" r="70"
                                    stroke-dasharray="439.8"
                                    stroke-dashoffset="{{ 439.8 - (439.8 * ($data->overall_seo_health ?? 0)) / 100 }}">
                                </circle>
                            </svg>
                            <div class="circle-progress-text">
                                <div class="seo-overall-value">{{ $data->overall_seo_health ?? 0 }}</div>
                                <div class="circle-progress-label">SCORE</div>
                            </div>
                        </div>
                        <div class="seo-overall-badge">
                            @if (($data->overall_seo_health ?? 0) >= 80)
                                Excellent
                            @elseif(($data->overall_seo_health ?? 0) >= 60)
                                Good
                            @elseif(($data->overall_seo_health ?? 0) >= 40)
                                Fair
                            @else
                                Needs Work
                            @endif
                        </div>
                    </div>
                    <div class="seo-stat-box">
                        <div class="seo-stat-label">
                            <i class="fas fa-search"></i> SEO Score
                        </div>
                        <div class="circle-progress">
                            <svg viewBox="0 0 160 160">
                                <circle class="circle-progress-bg" cx="80" cy="80" r="70"></circle>
                                <circle
                                    class="circle-progress-bar {{ ($data->seo_score ?? 0) >= 80 ? 'circle-excellent' : (($data->seo_score ?? 0) >= 60 ? 'circle-good' : (($data->seo_score ?? 0) >= 40 ? 'circle-fair' : 'circle-poor')) }}"
                                    cx="80" cy="80" r="70" stroke-dasharray="439.8"
                                    stroke-dashoffset="{{ 439.8 - (439.8 * ($data->seo_score ?? 0)) / 100 }}"></circle>
                            </svg>
                            <div class="circle-progress-text">
                                <div class="circle-progress-value">{{ $data->seo_score ?? 0 }}</div>
                                <div class="circle-progress-label">/ 100</div>
                            </div>
                        </div>
                        <span
                            class="seo-stat-badge badge-{{ ($data->seo_score ?? 0) >= 80 ? 'excellent' : (($data->seo_score ?? 0) >= 60 ? 'good' : (($data->seo_score ?? 0) >= 40 ? 'fair' : 'poor')) }}">
                            {{ ucfirst($data->seo_score_status ?? 'Not Analyzed') }}
                        </span>
                    </div>
                    <div class="seo-stat-box">
                        <div class="seo-stat-label">
                            <i class="fas fa-shield-alt"></i> Reliability (AI)
                        </div>
                        <div class="circle-progress">
                            <svg viewBox="0 0 160 160">
                                <circle class="circle-progress-bg" cx="80" cy="80" r="70"></circle>
                                <circle
                                    class="circle-progress-bar {{ ($data->reliability_score ?? 0) >= 85 ? 'circle-excellent' : (($data->reliability_score ?? 0) >= 70 ? 'circle-good' : (($data->reliability_score ?? 0) >= 50 ? 'circle-fair' : 'circle-poor')) }}"
                                    cx="80" cy="80" r="70" stroke-dasharray="439.8"
                                    stroke-dashoffset="{{ 439.8 - (439.8 * ($data->reliability_score ?? 0)) / 100 }}">
                                </circle>
                            </svg>
                            <div class="circle-progress-text">
                                <div class="circle-progress-value">{{ $data->reliability_score ?? 0 }}</div>
                                <div class="circle-progress-label">/ 100</div>
                            </div>
                        </div>
                        <span
                            class="seo-stat-badge badge-{{ ($data->reliability_score ?? 0) >= 85 ? 'excellent' : (($data->reliability_score ?? 0) >= 70 ? 'good' : (($data->reliability_score ?? 0) >= 50 ? 'fair' : 'poor')) }}">
                            {{ ucfirst($data->reliability_score_status ?? 'Not Analyzed') }}
                        </span>
                    </div>
                    <div class="seo-stat-box">
                        <div class="seo-stat-label">
                            <i class="fas fa-heading"></i> Headline Analyzer
                        </div>
                        <div class="circle-progress">
                            <svg viewBox="0 0 160 160">
                                <circle class="circle-progress-bg" cx="80" cy="80" r="70"></circle>
                                <circle
                                    class="circle-progress-bar {{ ($data->headline_score ?? 0) >= 80 ? 'circle-excellent' : (($data->headline_score ?? 0) >= 60 ? 'circle-good' : 'circle-fair') }}"
                                    cx="80" cy="80" r="70" stroke-dasharray="439.8"
                                    stroke-dashoffset="{{ 439.8 - (439.8 * ($data->headline_score ?? 0)) / 100 }}">
                                </circle>
                            </svg>
                            <div class="circle-progress-text">
                                <div class="circle-progress-value">{{ $data->headline_score ?? 0 }}</div>
                                <div class="circle-progress-label">/ 100</div>
                            </div>
                        </div>
                        <span
                            class="seo-stat-badge badge-{{ ($data->headline_score ?? 0) >= 80 ? 'excellent' : (($data->headline_score ?? 0) >= 60 ? 'good' : 'fair') }}">
                            Grade: {{ $data->headline_score_grade ?? '-' }}
                        </span>
                    </div>
                </div>
                <div class="text-center mt-3">
                    @if ($data->last_seo_check)
                        <small class="text-muted" id="lastAnalyzedTime">
                            <i class="fas fa-clock"></i> Last analyzed {{ $data->last_seo_check->diffForHumans() }}
                        </small>
                    @else
                        <small class="text-muted" id="lastAnalyzedTime">
                            <i class="fas fa-info-circle"></i> Not yet analyzed. Click button or edit content to start
                            analysis.
                        </small>
                    @endif
                    <button type="button" class="btn btn-primary btn-sm ml-2" id="analyzeSeoBtn">
                        <i class="fas fa-sync-alt"></i> Analyze SEO
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Ubah</h6>
                </div>
                <div class="card-body px-4 py-3">
                    <form action="{{ route($route . '.update') }}" id="edit-data-form" method="post"
                        enctype="multipart/form-data" accept-charset="utf-8">
                        {{ csrf_field() }}
                        {{ method_field('PUT') }}
                        <input id="id" type="hidden" name="id" required="required"
                            value="{{ $data->id }}">
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="select2Author" class="form-control-label">Penulis</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <select
                                                class="select2 form-control form-control-sm @error('editAuthor') is-invalid @enderror"
                                                name="editAuthor" id="select2Author" required="required">
                                                @foreach ($authors as $a)
                                                    <option value="{{ $a->id }}"
                                                        {{ old('editAuthor', $data->author_id) == $a->id ? 'selected' : '' }}>
                                                        {{ $a->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('editAuthor')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="normal-input" class="form-control-label">Judul</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <input type="text" id="editTitle"
                                                class="form-control form-control-sm @error('editTitle') is-invalid @enderror"
                                                name="editTitle" value="{{ old('editTitle', $data->title) }}"
                                                placeholder="Tuliskan judul di sini" maxlength="255">
                                            @error('editTitle')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="normal-input" class="form-control-label">Deskripsi</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <textarea id="editText" name="editText" rows="15"
                                                class="form-control form-control-sm @error('editText') is-invalid @enderror" required="required">{!! old('editText', $data->text) !!}</textarea>
                                            @error('editText')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="normal-input" class="form-control-label">Gambar</label>
                                        </div>
                                        <div class="col-lg-7 col-md-8 col-12">
                                            @php
                                                $inputImageName = 'editThumbnail';
                                            @endphp
                                            <img src="{{ asset($data->showThumbnailSm) }}"
                                                id="preview{{ ucwords($inputImageName) }}"
                                                class="img-thumbnail photo-preview">
                                            <input type="file" name="{{ $inputImageName }}"
                                                class="file image-input d-none"
                                                accept="image/jpg,image/jpeg,image/png,image/webp">
                                            <div class="input-group mt-3">
                                                <input type="text"
                                                    class="form-control form-control-sm @error($inputImageName) is-invalid @enderror"
                                                    disabled placeholder="Unggah gambar..."
                                                    id="file{{ ucwords($inputImageName) }}">
                                                <div class="input-group-append">
                                                    <button type="button"
                                                        class="browse btn btn-sm btn-primary">Pilih</button>
                                                </div>
                                            </div>
                                            <small class="form-text text-muted">Rasio 3:2. Ekstensi .jpg, .jpeg, .png,
                                                .webp. Maks 256
                                                KB.</small>
                                            @error($inputImageName)
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($categories && count($categories) > 0)
                            <div class="row">
                                <div class="col-lg-10 col-md-12">
                                    <div class="form-group">
                                        <div class="row mb-3">
                                            <div class="col-lg-3 col-md-4 col-12">
                                                <label for="select2Categories" class="form-control-label">Kategori</label>
                                            </div>
                                            <div class="col-lg-9 col-md-8 col-12">
                                                <select class="select2-multiple form-control" name="editCategories[]"
                                                    multiple="multiple" id="select2Categories">
                                                    @foreach ($categories as $c)
                                                        <option value="{{ $c->id }}"
                                                            {{ old('editCategories', $data->categories()->count() > 0 ? $data->categories->pluck('id')->toArray() : []) ? (in_array($c->id, old('editCategories', $data->categories()->count() > 0 ? $data->categories->pluck('id')->toArray() : [])) ? 'selected' : '') : '' }}>
                                                            {{ $c->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('editCategories')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="normal-input" class="form-control-label">Kata Kunci</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <input type="text" id="editKeywords" name="editKeywords"
                                                value="{{ old('editKeywords', $data->keywords) }}" data-role="tagsinput">
                                            @error('editKeywords')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- SEO Fields -->
                        <div class="row">
                            <div class="col-12">
                                <h6 class="text-primary font-weight-bold mb-3 mt-2">
                                    <i class="fas fa-cog"></i> SEO Optimization Fields
                                </h6>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="editFocusKeyword" class="form-control-label">Focus Keyword</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <input type="text" id="editFocusKeyword" name="editFocusKeyword"
                                                class="form-control form-control-sm @error('editFocusKeyword') is-invalid @enderror"
                                                value="{{ old('editFocusKeyword', $data->focus_keyword) }}"
                                                placeholder="Kata kunci utama untuk SEO" maxlength="255">
                                            @error('editFocusKeyword')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">Kata kunci utama yang ingin Anda targetkan
                                                untuk artikel ini</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="editMetaDescription" class="form-control-label">Meta
                                                Description</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <textarea id="editMetaDescription" name="editMetaDescription" rows="3"
                                                class="form-control form-control-sm @error('editMetaDescription') is-invalid @enderror"
                                                placeholder="Deskripsi singkat untuk hasil pencarian (120-160 karakter)" maxlength="160">{{ old('editMetaDescription', $data->meta_description) }}</textarea>
                                            @error('editMetaDescription')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">Panjang ideal: 120-160 karakter. <span
                                                    id="editMetaDescLength">{{ strlen($data->meta_description ?? '') }}</span>/160</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-10 col-md-12">
                                <div class="form-group">
                                    <div class="row mb-3">
                                        <div class="col-lg-3 col-md-4 col-12">
                                            <label for="editCanonicalUrl" class="form-control-label">Canonical URL</label>
                                        </div>
                                        <div class="col-lg-9 col-md-8 col-12">
                                            <input type="url" id="editCanonicalUrl" name="editCanonicalUrl"
                                                class="form-control form-control-sm @error('editCanonicalUrl') is-invalid @enderror"
                                                value="{{ old('editCanonicalUrl', $data->canonical_url) }}"
                                                placeholder="https://example.com/artikel">
                                            @error('editCanonicalUrl')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                            <small class="form-text text-muted">URL canonical untuk menghindari duplikasi
                                                konten (opsional)</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if ($data->is_draft == 0 && $data->published_at)
                            <div class="row">
                                <div class="col-lg-10 col-md-12">
                                    <div class="form-group">
                                        <div class="row">
                                            <div class="col-lg-3 col-md-4 col-12">
                                                <label for="normal-input" class="form-control-label">Tampil</label>
                                            </div>
                                            <div class="col-lg-4 col-md-6 col-12">
                                                <input id="editActive" name="editActive" class="edit-active-toggle"
                                                    type="checkbox" data-toggle="toggle" data-on="Ya" data-off="Tidak"
                                                    data-onstyle="success" data-offstyle="danger" data-size="small"
                                                    {{ old('editActive', $data->is_active) ? 'checked' : null }}>
                                                @error('editActive')
                                                    <span class="text-danger">{{ $message }}</span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <div class="row mt-1">
                            <div class="col-lg-10 col-md-12">
                                <div class="row">
                                    <div class="col-lg-9 offset-lg-3 col-md-8 offset-md-4 col-12 text-left">
                                        <input type="submit" class="btn btn-sm btn-primary" value="Simpan">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--Row-->

    @include('template.modal.publish-confirm')

@endsection

@section('footjs')
    <!-- Plugins and scripts required by this view-->

    <!-- Page level plugins -->

    <!-- Bootstrap Tagsinput -->
    <script src="{{ asset('vendor/bootstrap4-tagsinput/bootstrap4-tagsinput.js') }}"></script>

    <!-- Bootstrap Toggle -->
    <script src="{{ asset('vendor/bootstrap4-toggle/js/bootstrap4-toggle.min.js') }}"></script>

    <!-- CKEditor Full Version from CDN -->
    <script src="https://cdn.ckeditor.com/4.22.1/full-all/ckeditor.js"></script>
    <script>
        // Disable version check warning
        CKEDITOR.config.versionCheck = false;

        // Wait for document to be ready
        document.addEventListener('DOMContentLoaded', function() {
            // Check if textarea exists
            var textArea = document.getElementById('editText');
            if (textArea) {
                // CKEditor Configuration for WordPress-like editing
                CKEDITOR.replace('editText', {
                    versionCheck: false,
                    height: 500,
                    // WordPress-like toolbar
                    toolbar: [{
                            name: 'document',
                            items: ['Source', '-', 'Preview', 'Print']
                        },
                        {
                            name: 'clipboard',
                            items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo',
                                'Redo'
                            ]
                        },
                        {
                            name: 'editing',
                            items: ['Find', 'Replace', '-', 'SelectAll']
                        },
                        '/',
                        {
                            name: 'basicstyles',
                            items: ['Bold', 'Italic', 'Underline', 'Strike', 'Subscript', 'Superscript',
                                '-', 'RemoveFormat'
                            ]
                        },
                        {
                            name: 'paragraph',
                            items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-',
                                'Blockquote', '-', 'JustifyLeft', 'JustifyCenter', 'JustifyRight',
                                'JustifyBlock'
                            ]
                        },
                        {
                            name: 'links',
                            items: ['Link', 'Unlink', 'Anchor']
                        },
                        {
                            name: 'insert',
                            items: ['Image', 'Table', 'HorizontalRule', 'Smiley', 'SpecialChar',
                                'Iframe'
                            ]
                        },
                        '/',
                        {
                            name: 'styles',
                            items: ['Styles', 'Format', 'Font', 'FontSize']
                        },
                        {
                            name: 'colors',
                            items: ['TextColor', 'BGColor']
                        },
                        {
                            name: 'tools',
                            items: ['Maximize', 'ShowBlocks']
                        }
                    ],
                    // Image upload configuration
                    filebrowserUploadUrl: '/api/ckeditor/upload',
                    filebrowserUploadMethod: 'form',
                    filebrowserImageUploadUrl: '/api/ckeditor/upload',
                    // Allow all content
                    allowedContent: true,
                    // Enter mode
                    enterMode: CKEDITOR.ENTER_P,
                    // Language
                    language: 'id',
                    // Remove dialog tabs
                    removeDialogTabs: 'image:advanced;link:advanced',
                    // Enable resize
                    resize_enabled: true,
                    resize_dir: 'both'
                });
            }
        });
    </script>

    <!-- Image Preview -->
    <script src="{{ asset('js/image-preview.js') }}"></script>

    <!-- Select2 -->
    <script src="{{ asset('vendor/select2/dist/js/select2.min.js') }}"></script>

    <!-- Page level custom scripts -->
    @include('template.footjs.global.select2-default')
    @include('template.footjs.global.select2-multiple')
    @include('template.footjs.modal.put_publish')

    <script>
        var analyzeTimeout;
        var isAnalyzing = false;

        // Meta Description Character Counter
        $(document).ready(function() {
            $('#editMetaDescription').on('input', function() {
                var length = $(this).val().length;
                $('#editMetaDescLength').text(length);

                // Color coding
                if (length >= 120 && length <= 160) {
                    $('#editMetaDescLength').removeClass('text-danger text-warning').addClass(
                        'text-success');
                } else if (length > 0 && length < 120) {
                    $('#editMetaDescLength').removeClass('text-danger text-success').addClass(
                        'text-warning');
                } else if (length > 160) {
                    $('#editMetaDescLength').removeClass('text-warning text-success').addClass(
                        'text-danger');
                } else {
                    $('#editMetaDescLength').removeClass('text-danger text-warning text-success');
                }

                // Trigger auto analysis
                triggerAutoAnalysis();
            });

            // Trigger on page load
            $('#editMetaDescription').trigger('input');

            // Watch for changes in title and focus keyword
            $('#editTitle, #editFocusKeyword').on('input', function() {
                triggerAutoAnalysis();
            });

            // Wait for CKEditor to be ready and watch for changes
            CKEDITOR.on('instanceReady', function(evt) {
                if (evt.editor.name === 'editText') {
                    evt.editor.on('change', function() {
                        triggerAutoAnalysis();
                    });
                    // Also trigger on key events for more responsive updates
                    evt.editor.on('key', function() {
                        triggerAutoAnalysis();
                    });
                }
            });

            // Analyze SEO button click
            $('#analyzeSeoBtn').on('click', function() {
                performRealtimeSEOAnalysis();
            });

            // Initial analysis on page load (after a short delay for CKEditor to load)
            setTimeout(function() {
                performRealtimeSEOAnalysis();
            }, 1500);
        });

        function triggerAutoAnalysis() {
            // Clear existing timeout
            clearTimeout(analyzeTimeout);

            // Set new timeout (wait 2 seconds after user stops typing)
            analyzeTimeout = setTimeout(function() {
                performRealtimeSEOAnalysis();
            }, 2000);
        }

        function performRealtimeSEOAnalysis() {
            if (isAnalyzing) {
                return;
            }

            var title = $('#editTitle').val();
            var content = CKEDITOR.instances.editText ? CKEDITOR.instances.editText.getData() : '';
            var focusKeyword = $('#editFocusKeyword').val();
            var metaDescription = $('#editMetaDescription').val();

            // Need at least title and some content
            if (!title || title.length < 5 || !content || content.length < 50) {
                return;
            }

            isAnalyzing = true;

            // Show analyzing state
            $('#analyzeSeoBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Analyzing...');

            // Get CSRF token
            var token = $('meta[name="csrf-token"]').attr('content');

            // Call individual analysis endpoints
            Promise.all([
                // SEO Score
                $.ajax({
                    url: '/api/seo/analyze',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        title: title,
                        content: content,
                        keyword: focusKeyword,
                        meta_description: metaDescription
                    })
                }),
                // Reliability
                $.ajax({
                    url: '/api/seo/reliability',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        title: title,
                        content: content,
                        keyword: focusKeyword
                    })
                }),
                // Headline
                $.ajax({
                    url: '/api/seo/headline',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': token,
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    data: JSON.stringify({
                        headline: title,
                        keyword: focusKeyword
                    })
                })
            ]).then(function(results) {
                var seoData = results[0].data;
                var reliabilityData = results[1].data;
                var headlineData = results[2].data;

                // Calculate overall score
                var overallScore = Math.round((seoData.score + reliabilityData.score + headlineData.score) / 3);

                // Update UI with circular progress
                updateSEOCircles(seoData, reliabilityData, headlineData, overallScore);

            }).catch(function(error) {
                console.error('SEO Analysis Error:', error);
            }).finally(function() {
                isAnalyzing = false;
                $('#analyzeSeoBtn').prop('disabled', false).html('<i class="fas fa-sync-alt"></i> Analyze SEO');
            });
        }

        function updateSEOCircles(seoData, reliabilityData, headlineData, overallScore) {
            // Circumference calculation for radius 70
            var circumference = 2 * Math.PI * 70; // = 439.8

            // Helper function for SEO Score status (80+ Good, 60+ Fair, 50+ Low, <50 Too Low, 100 Perfect)
            function getSeoStatus(score) {
                if (score >= 100) return {
                    class: 'perfect',
                    text: 'Perfect'
                };
                if (score >= 80) return {
                    class: 'good',
                    text: 'Good'
                };
                if (score >= 60) return {
                    class: 'fair',
                    text: 'Fair'
                };
                if (score >= 50) return {
                    class: 'low',
                    text: 'Low'
                };
                return {
                    class: 'poor',
                    text: 'Too Low'
                };
            }

            // Helper function for Overall Health (75+ Blue/Good, 60+ Yellow/Fair, 45+ Red/Low, <45 Dark Red/Too Low, 100 Perfect)
            function getOverallStatus(score) {
                if (score >= 100) return {
                    class: 'perfect',
                    text: 'Perfect',
                    bgClass: 'overall-perfect'
                };
                if (score >= 75) return {
                    class: 'good',
                    text: 'Good',
                    bgClass: 'overall-good'
                };
                if (score >= 60) return {
                    class: 'fair',
                    text: 'Fair',
                    bgClass: 'overall-fair'
                };
                if (score >= 45) return {
                    class: 'low',
                    text: 'Low',
                    bgClass: 'overall-low'
                };
                return {
                    class: 'poor',
                    text: 'Too Low',
                    bgClass: 'overall-poor'
                };
            }

            // Helper function for Headline (gradient colors based on grade)
            function getHeadlineStatus(score) {
                if (score >= 90) return {
                    class: 'perfect',
                    badgeClass: 'badge-perfect'
                };
                if (score >= 75) return {
                    class: 'good',
                    badgeClass: 'badge-good'
                };
                if (score >= 60) return {
                    class: 'fair',
                    badgeClass: 'badge-fair'
                };
                if (score >= 45) return {
                    class: 'low',
                    badgeClass: 'badge-low'
                };
                return {
                    class: 'poor',
                    badgeClass: 'badge-poor'
                };
            }

            // Update Overall Health Circle
            var overallOffset = circumference - (circumference * overallScore / 100);
            $('.seo-overall-circle circle.circle-progress-bar').css('stroke-dashoffset', overallOffset);
            $('.seo-overall-value').text(overallScore);

            var overallStatus = getOverallStatus(overallScore);
            $('.seo-overall-badge').text(overallStatus.text);

            // Update Overall background color
            $('.seo-overall-stat').removeClass('overall-perfect overall-good overall-fair overall-low overall-poor')
                .addClass(overallStatus.bgClass);

            // Update SEO Score Circle
            var seoOffset = circumference - (circumference * seoData.score / 100);
            $('.seo-stat-box').eq(0).find('circle.circle-progress-bar').css('stroke-dashoffset', seoOffset);
            $('.seo-stat-box').eq(0).find('.circle-progress-value').text(seoData.score);

            var seoStatus = getSeoStatus(seoData.score);
            $('.seo-stat-box').eq(0).find('circle.circle-progress-bar').attr('class', 'circle-progress-bar circle-' +
                seoStatus.class);
            $('.seo-stat-box').eq(0).find('.seo-stat-badge').attr('class', 'seo-stat-badge badge-' + seoStatus.class).text(
                seoStatus.text);

            // Update Reliability Circle
            var reliabilityOffset = circumference - (circumference * reliabilityData.score / 100);
            $('.seo-stat-box').eq(1).find('circle.circle-progress-bar').css('stroke-dashoffset', reliabilityOffset);
            $('.seo-stat-box').eq(1).find('.circle-progress-value').text(reliabilityData.score);

            var reliabilityStatus = getSeoStatus(reliabilityData.score);
            $('.seo-stat-box').eq(1).find('circle.circle-progress-bar').attr('class', 'circle-progress-bar circle-' +
                reliabilityStatus.class);
            $('.seo-stat-box').eq(1).find('.seo-stat-badge').attr('class', 'seo-stat-badge badge-' + reliabilityStatus
                .class).text(reliabilityStatus.text);

            // Update Headline Circle
            var headlineOffset = circumference - (circumference * headlineData.score / 100);
            $('.seo-stat-box').eq(2).find('circle.circle-progress-bar').css('stroke-dashoffset', headlineOffset);
            $('.seo-stat-box').eq(2).find('.circle-progress-value').text(headlineData.score);

            var headlineStatus = getHeadlineStatus(headlineData.score);
            $('.seo-stat-box').eq(2).find('circle.circle-progress-bar').attr('class', 'circle-progress-bar circle-' +
                headlineStatus.class);
            $('.seo-stat-box').eq(2).find('.seo-stat-badge').attr('class', 'seo-stat-badge ' + headlineStatus.badgeClass)
                .text('Grade: ' + (headlineData.grade || '-'));
        }

        function ucfirst(str) {
            if (!str) return '';
            return str.charAt(0).toUpperCase() + str.slice(1);
        }

        // ============================================
        // AI CHATBOT FUNCTIONALITY
        // ============================================
        const AIChatbot = {
            isProcessing: false,

            init() {
                this.checkStatus();
                this.bindEvents();
                this.autoResizeTextarea();
            },

            bindEvents() {
                $('#aiChatbotToggle').on('click', () => this.toggle());
                $('#aiChatClose').on('click', () => this.close());
                $('#aiSendBtn').on('click', () => this.sendMessage());
                $('#aiChatInput').on('keypress', (e) => {
                    if (e.which === 13 && !e.shiftKey) {
                        e.preventDefault();
                        this.sendMessage();
                    }
                });
            },

            autoResizeTextarea() {
                $('#aiChatInput').on('input', function() {
                    this.style.height = 'auto';
                    this.style.height = Math.min(this.scrollHeight, 100) + 'px';
                });
            },

            toggle() {
                $('#aiChatbotContainer').toggleClass('active');
                if ($('#aiChatbotContainer').hasClass('active')) {
                    $('#aiChatInput').focus();
                }
            },

            close() {
                $('#aiChatbotContainer').removeClass('active');
            },

            checkStatus() {
                $.ajax({
                    url: '/api/ai/status',
                    method: 'GET',
                    success: (response) => {
                        if (response.configured) {
                            $('#aiStatusIndicator').removeClass('offline').find('span:last').text('Online');
                        } else {
                            $('#aiStatusIndicator').addClass('offline').find('span:last').text(
                                'API Key Missing');
                        }
                    },
                    error: () => {
                        $('#aiStatusIndicator').addClass('offline').find('span:last').text('Offline');
                    }
                });
            },

            sendMessage() {
                const message = $('#aiChatInput').val().trim();
                if (!message || this.isProcessing) return;

                $('#aiChatInput').val('').css('height', 'auto');
                this.addMessage(message, 'user');
                this.showTyping();
                this.processWithAI(message);
            },

            addMessage(content, type, actions = null) {
                const messageHtml = `
                    <div class="ai-message ${type}">
                        <div class="ai-message-avatar">
                            <i class="fas fa-${type === 'bot' ? 'robot' : 'user'}"></i>
                        </div>
                        <div class="ai-message-content">
                            ${content}
                            ${actions ? `<div class="ai-message-actions">${actions}</div>` : ''}
                        </div>
                    </div>
                `;
                $('#aiChatMessages').append(messageHtml);
                this.scrollToBottom();
            },

            showTyping() {
                const typingHtml = `
                    <div class="ai-message bot" id="aiTypingIndicator">
                        <div class="ai-message-avatar"><i class="fas fa-robot"></i></div>
                        <div class="ai-message-content">
                            <div class="ai-typing"><span></span><span></span><span></span></div>
                        </div>
                    </div>
                `;
                $('#aiChatMessages').append(typingHtml);
                this.scrollToBottom();
            },

            hideTyping() {
                $('#aiTypingIndicator').remove();
            },

            scrollToBottom() {
                const container = $('#aiChatMessages');
                container.scrollTop(container[0].scrollHeight);
            },

            processWithAI(message) {
                this.isProcessing = true;
                $('#aiSendBtn').prop('disabled', true);

                const lowerMessage = message.toLowerCase();
                let endpoint = '/api/ai/chat'; // Default to general chat
                let data = {
                    message: message,
                    context: `Judul artikel: ${$('#title').val() || 'Belum diisi'}`
                };

                // Detect specific commands
                if (lowerMessage.includes('ide artikel') || lowerMessage.includes('ide judul') ||
                    lowerMessage.includes('ide topik') || lowerMessage.includes('berikan ide') ||
                    lowerMessage.includes('suggest') || lowerMessage.match(/ide.*tentang/)) {
                    endpoint = '/api/ai/generate-ideas';
                    const topicMatch = message.match(/tentang\s+[""]?([^""]+)[""]?/i) ||
                        message.match(/topik\s+[""]?([^""]+)[""]?/i);
                    data = {
                        topic: topicMatch ? topicMatch[1] : message.replace(/ide artikel|ide judul|berikan ide/gi,
                            '').trim(),
                        count: 5
                    };
                } else if (lowerMessage.includes('outline') || lowerMessage.includes('kerangka')) {
                    endpoint = '/api/ai/generate-outline';
                    const titleMatch = message.match(/judul[:\s]*[""]?([^""]+)[""]?/i);
                    data = {
                        title: titleMatch ? titleMatch[1] : message
                    };
                } else if (lowerMessage.includes('tuliskan artikel') || lowerMessage.includes('tulis artikel') ||
                    lowerMessage.includes('artikel lengkap') || lowerMessage.includes('buat artikel')) {
                    endpoint = '/api/ai/generate-content';
                    const titleMatch = message.match(/judul[:\s]*[""]?([^""]+)[""]?/i);
                    data = {
                        title: titleMatch ? titleMatch[1] : message,
                        outline: '',
                        keywords: ''
                    };
                } else if (lowerMessage.includes('meta description') || lowerMessage.includes('meta seo')) {
                    endpoint = '/api/ai/generate-meta';
                    data = {
                        title: $('#title').val() || message,
                        content: message
                    };
                } else if (lowerMessage.includes('perbaiki') || lowerMessage.includes('improve')) {
                    endpoint = '/api/ai/improve-content';
                    const contentMatch = message.match(/[""]([^""]+)[""]/);
                    data = {
                        content: contentMatch ? contentMatch[1] : message,
                        instructions: 'Perbaiki kualitas, SEO, dan keterbacaan'
                    };
                }

                $.ajax({
                    url: endpoint,
                    method: 'POST',
                    data: data,
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: (response) => {
                        this.hideTyping();
                        this.isProcessing = false;
                        $('#aiSendBtn').prop('disabled', false);
                        if (response.success) {
                            this.handleAIResponse(response.data, endpoint);
                        } else {
                            this.addMessage(
                                `<p>Maaf, terjadi kesalahan: ${response.message || 'Unknown error'}</p>`,
                                'bot');
                        }
                    },
                    error: (xhr) => {
                        this.hideTyping();
                        this.isProcessing = false;
                        $('#aiSendBtn').prop('disabled', false);
                        const errorMsg = xhr.responseJSON?.message ||
                            'Gagal menghubungi AI. Pastikan API Key sudah dikonfigurasi.';
                        this.addMessage(`<p>⚠️ ${errorMsg}</p>`, 'bot');
                    }
                });
            },

            handleAIResponse(data, endpoint) {
                let content = '';
                let actions = '';

                if (endpoint.includes('generate-ideas')) {
                    if (Array.isArray(data.ideas)) {
                        content = '<p>Berikut beberapa ide untuk Anda:</p><ol>';
                        data.ideas.forEach((idea) => {
                            content += `<li>${idea}</li>`;
                        });
                        content += '</ol>';
                        actions = data.ideas.map((idea, i) =>
                            `<button class="ai-action-btn" onclick="AIChatbot.useAsTitle('${this.escapeHtml(idea)}')">Gunakan #${i+1}</button>`
                        ).join('');
                    } else {
                        content = `<p>${data.ideas}</p>`;
                    }
                } else if (endpoint.includes('generate-outline')) {
                    content =
                        `<p><strong>Outline:</strong></p><div style="white-space: pre-line;">${data.outline}</div>`;
                    this.lastOutline = data.outline;
                    actions =
                        `<button class="ai-action-btn" onclick="AIChatbot.useOutline()">📝 Terapkan ke Editor</button>`;
                } else if (endpoint.includes('generate-content')) {
                    content =
                        `<p><strong>Artikel:</strong></p><div style="max-height: 200px; overflow-y: auto; padding: 10px; background: #f8f9fc; border-radius: 8px;">${data.content}</div>`;
                    this.lastContent = data.content;
                    actions = `<button class="ai-action-btn" onclick="AIChatbot.useContent()">📄 Gunakan</button>
                               <button class="ai-action-btn" onclick="AIChatbot.appendContent()">➕ Tambahkan</button>`;
                } else if (endpoint.includes('generate-meta')) {
                    content =
                        `<p><strong>Meta Description (${data.meta_description?.length || 0} karakter):</strong></p><p style="background: #f8f9fc; padding: 10px; border-radius: 8px;">${data.meta_description}</p>`;
                    this.lastMeta = data.meta_description;
                    actions = `<button class="ai-action-btn" onclick="AIChatbot.useMeta()">🏷️ Terapkan</button>`;
                } else if (endpoint.includes('improve-content')) {
                    content =
                        `<p><strong>Konten diperbaiki:</strong></p><div style="max-height: 200px; overflow-y: auto; padding: 10px; background: #f8f9fc; border-radius: 8px;">${data.improved_content}</div>`;
                    this.lastImproved = data.improved_content;
                    actions = `<button class="ai-action-btn" onclick="AIChatbot.useImproved()">✨ Ganti Konten</button>`;
                } else if (endpoint.includes('/chat')) {
                    // General chat response
                    content = data.response || data.raw || 'Tidak ada respons dari AI.';
                }

                this.addMessage(content, 'bot', actions);
            },

            useAsTitle(title) {
                $('#title').val(title).trigger('input');
                this.addMessage('<p>✅ Judul berhasil diterapkan!</p>', 'bot');
            },

            useOutline() {
                if (this.lastOutline && CKEDITOR.instances.deskripsi) {
                    const formatted = this.lastOutline.split('\n').map(line => `<p>${line}</p>`).join('');
                    CKEDITOR.instances.deskripsi.setData(formatted);
                    this.addMessage('<p>✅ Outline berhasil diterapkan!</p>', 'bot');
                }
            },

            useContent() {
                if (this.lastContent && CKEDITOR.instances.deskripsi) {
                    CKEDITOR.instances.deskripsi.setData(this.lastContent);
                    this.addMessage('<p>✅ Konten berhasil diterapkan!</p>', 'bot');
                }
            },

            appendContent() {
                if (this.lastContent && CKEDITOR.instances.deskripsi) {
                    const existing = CKEDITOR.instances.deskripsi.getData();
                    CKEDITOR.instances.deskripsi.setData(existing + '<hr>' + this.lastContent);
                    this.addMessage('<p>✅ Konten berhasil ditambahkan!</p>', 'bot');
                }
            },

            useMeta() {
                if (this.lastMeta) {
                    $('#metaDescription').val(this.lastMeta).trigger('input');
                    this.addMessage('<p>✅ Meta description berhasil diterapkan!</p>', 'bot');
                }
            },

            useImproved() {
                if (this.lastImproved && CKEDITOR.instances.deskripsi) {
                    CKEDITOR.instances.deskripsi.setData(this.lastImproved);
                    this.addMessage('<p>✅ Konten berhasil diganti!</p>', 'bot');
                }
            },

            escapeHtml(text) {
                if (!text) return '';
                return text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');
            }
        };

        // Initialize AI Chatbot
        $(document).ready(function() {
            AIChatbot.init();
        });
    </script>
@endsection
