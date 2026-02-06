<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Modules\Internship\Models\InternshipApplication;
use App\Modules\Internship\Models\InternshipPosition;
use App\Modules\Internship\Models\InternshipPlacement;
use App\Modules\Internship\Models\InternTask;
use App\Modules\Internship\Models\InternLogbook;
use App\Modules\Internship\Models\InternAttendance;
use App\Modules\Internship\Models\InternEvaluation;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AiChatbotController extends Controller
{
    /**
     * Available actions the AI can perform
     */
    private array $availableActions = [
        'approve_application' => 'Menyetujui pendaftaran magang',
        'reject_application' => 'Menolak pendaftaran magang',
        'assign_task' => 'Memberikan tugas ke intern',
        'update_task_status' => 'Update status tugas',
        'create_evaluation' => 'Membuat evaluasi intern',
        'export_report' => 'Export laporan',
        'send_notification' => 'Kirim notifikasi',
    ];

    /**
     * Handle the chat request.
     */
    public function chat(Request $request)
    {
        Log::info('CHATBOT_DEBUG: Chat method called');
        
        try {
            $request->validate([
                'message' => 'required|string',
                'history' => 'nullable|array',
            ]);

            $userMessage = $request->input('message');
            $history = $request->input('history', []);
            
            Log::info('CHATBOT_DEBUG: Message received: ' . $userMessage);
            
            // 1. Analyze user intent
            $intent = $this->analyzeIntent($userMessage);
            Log::info('CHATBOT_DEBUG: Detected intent: ' . json_encode($intent));
            
            // 2. Check if this is an action request
            if ($intent['type'] === 'action' && $intent['action']) {
                return $this->handleActionRequest($intent, $userMessage, $history);
            }
            
            // 3. Check if this is a data query
            if ($intent['type'] === 'query') {
                return $this->handleDataQuery($intent, $userMessage, $history);
            }
            
            // 4. Default: Conversational response with full context
            return $this->handleConversation($userMessage, $history);

        } catch (\Exception $e) {
            Log::error('CHATBOT_DEBUG: Exception caught: ' . $e->getMessage());
            Log::error('CHATBOT_DEBUG: Exception trace: ' . $e->getTraceAsString());
            return response()->json(['error' => 'Terjadi kesalahan internal: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Analyze user intent from message
     */
    private function analyzeIntent(string $message): array
    {
        $messageLower = Str::lower($message);
        
        // Action patterns
        $actionPatterns = [
            'approve_application' => ['setujui', 'terima', 'approve', 'acc', 'konfirmasi pendaftaran'],
            'reject_application' => ['tolak', 'reject', 'batalkan pendaftaran'],
            'assign_task' => ['beri tugas', 'assign task', 'tugaskan', 'berikan tugas'],
            'update_task_status' => ['selesaikan tugas', 'update tugas', 'tandai selesai', 'complete task'],
            'create_evaluation' => ['evaluasi', 'nilai', 'beri penilaian', 'evaluate'],
            'export_report' => ['export', 'download', 'unduh laporan', 'cetak'],
            'send_notification' => ['kirim notifikasi', 'notify', 'beritahu', 'ingatkan'],
        ];
        
        foreach ($actionPatterns as $action => $patterns) {
            foreach ($patterns as $pattern) {
                if (Str::contains($messageLower, $pattern)) {
                    return [
                        'type' => 'action',
                        'action' => $action,
                        'confidence' => 0.8,
                        'entities' => $this->extractEntities($message),
                    ];
                }
            }
        }
        
        // Query patterns
        $queryPatterns = [
            'list' => ['tampilkan', 'lihat', 'show', 'list', 'daftar', 'siapa saja'],
            'count' => ['berapa', 'jumlah', 'total', 'count', 'hitung'],
            'detail' => ['detail', 'info', 'data', 'profil', 'siapa itu'],
            'status' => ['status', 'kondisi', 'keadaan', 'bagaimana'],
            'compare' => ['bandingkan', 'compare', 'perbandingan'],
            'trend' => ['tren', 'trend', 'perkembangan', 'grafik'],
            'search' => ['cari', 'search', 'temukan', 'find'],
        ];
        
        foreach ($queryPatterns as $queryType => $patterns) {
            foreach ($patterns as $pattern) {
                if (Str::contains($messageLower, $pattern)) {
                    return [
                        'type' => 'query',
                        'queryType' => $queryType,
                        'confidence' => 0.7,
                        'entities' => $this->extractEntities($message),
                    ];
                }
            }
        }
        
        // Default: conversation
        return [
            'type' => 'conversation',
            'confidence' => 0.5,
            'entities' => $this->extractEntities($message),
        ];
    }

    /**
     * Extract entities from message (names, dates, numbers, etc.)
     */
    private function extractEntities(string $message): array
    {
        $entities = [];
        
        // Extract names (proper nouns - capitalized words)
        preg_match_all('/\b([A-Z][a-z]+(?:\s+[A-Z][a-z]+)*)\b/', $message, $nameMatches);
        if (!empty($nameMatches[1])) {
            $entities['names'] = array_unique($nameMatches[1]);
        }
        
        // Extract numbers
        preg_match_all('/\b(\d+)\b/', $message, $numberMatches);
        if (!empty($numberMatches[1])) {
            $entities['numbers'] = array_map('intval', $numberMatches[1]);
        }
        
        // Extract dates (various formats)
        $datePatterns = [
            '/(\d{1,2}[-\/]\d{1,2}[-\/]\d{2,4})/',
            '/(\d{4}[-\/]\d{1,2}[-\/]\d{1,2})/',
            '/(hari ini|kemarin|besok|minggu ini|bulan ini|tahun ini)/i',
        ];
        foreach ($datePatterns as $pattern) {
            preg_match_all($pattern, $message, $dateMatches);
            if (!empty($dateMatches[1])) {
                $entities['dates'] = array_merge($entities['dates'] ?? [], $dateMatches[1]);
            }
        }
        
        // Extract status keywords
        $statusKeywords = ['pending', 'active', 'completed', 'rejected', 'accepted', 'open', 'closed'];
        foreach ($statusKeywords as $status) {
            if (Str::contains(Str::lower($message), $status)) {
                $entities['status'][] = $status;
            }
        }
        
        // Extract entity types mentioned
        $entityTypes = [
            'intern' => ['intern', 'magang', 'anak magang', 'peserta magang'],
            'application' => ['pendaftar', 'pelamar', 'application', 'lamaran'],
            'task' => ['tugas', 'task', 'pekerjaan', 'assignment'],
            'position' => ['posisi', 'lowongan', 'jabatan', 'position'],
            'attendance' => ['presensi', 'kehadiran', 'absensi', 'attendance'],
            'logbook' => ['logbook', 'catatan', 'jurnal'],
            'evaluation' => ['evaluasi', 'penilaian', 'nilai', 'evaluation'],
        ];
        
        $messageLower = Str::lower($message);
        foreach ($entityTypes as $type => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($messageLower, $keyword)) {
                    $entities['entityTypes'][] = $type;
                    break;
                }
            }
        }
        
        return $entities;
    }

    /**
     * Handle action requests (with confirmation)
     */
    private function handleActionRequest(array $intent, string $message, array $history)
    {
        $action = $intent['action'];
        $entities = $intent['entities'];
        
        // Build confirmation message
        $actionDesc = $this->availableActions[$action] ?? $action;
        
        // Try to identify the target
        $target = '';
        if (!empty($entities['names'])) {
            $target = ' untuk ' . implode(', ', $entities['names']);
        }
        
        $confirmationMessage = "⚠️ **Konfirmasi Aksi**\n\n";
        $confirmationMessage .= "Saya mendeteksi Anda ingin melakukan: **{$actionDesc}**{$target}\n\n";
        $confirmationMessage .= "Untuk keamanan, aksi ini memerlukan konfirmasi melalui halaman admin yang sesuai.\n\n";
        
        // Provide direct link based on action
        $links = $this->getActionLinks($action, $entities);
        if ($links) {
            $confirmationMessage .= "🔗 **Quick Links:**\n" . $links;
        }
        
        return response()->json(['reply' => $confirmationMessage]);
    }

    /**
     * Get relevant admin links for actions
     */
    private function getActionLinks(string $action, array $entities): string
    {
        $links = [];
        
        switch ($action) {
            case 'approve_application':
            case 'reject_application':
                $links[] = "- [Kelola Pendaftaran](/admin/internship/applications)";
                break;
            case 'assign_task':
            case 'update_task_status':
                $links[] = "- [Kelola Tugas](/admin/internship/tasks)";
                break;
            case 'create_evaluation':
                $links[] = "- [Kelola Evaluasi](/admin/internship/evaluations)";
                break;
            case 'export_report':
                $links[] = "- [Export Laporan](/admin/internship/reports)";
                break;
        }
        
        return implode("\n", $links);
    }

    /**
     * Handle data queries with smart SQL generation
     */
    private function handleDataQuery(array $intent, string $message, array $history)
    {
        $queryType = $intent['queryType'];
        $entities = $intent['entities'];
        
        // Build targeted context based on query
        $contextData = $this->buildSmartContext($queryType, $entities, $message);
        
        // Use Gemini for natural response
        return $this->callGeminiWithContext($message, $history, $contextData, 'query');
    }

    /**
     * Build smart context based on query type and entities
     */
    private function buildSmartContext(string $queryType, array $entities, string $message): array
    {
        $context = [];
        $messageLower = Str::lower($message);
        
        // Determine which entities to load based on message content
        $loadInterns = Str::contains($messageLower, ['intern', 'magang', 'peserta']);
        $loadApplications = Str::contains($messageLower, ['pendaftar', 'pelamar', 'lamaran', 'daftar']);
        $loadTasks = Str::contains($messageLower, ['tugas', 'task', 'pekerjaan']);
        $loadAttendance = Str::contains($messageLower, ['presensi', 'hadir', 'absen', 'kehadiran']);
        $loadLogbook = Str::contains($messageLower, ['logbook', 'catatan', 'aktivitas', 'kegiatan']);
        $loadEvaluation = Str::contains($messageLower, ['evaluasi', 'nilai', 'penilaian', 'score']);
        $loadPositions = Str::contains($messageLower, ['lowongan', 'posisi', 'jabatan', 'slot']);
        
        // If nothing specific, load summary
        $loadAll = !$loadInterns && !$loadApplications && !$loadTasks && 
                   !$loadAttendance && !$loadLogbook && !$loadEvaluation && !$loadPositions;
        
        // Always include summary statistics
        $context['ringkasan'] = $this->getSummaryStats();
        
        // Load specific data based on detected entities
        if ($loadAll || $loadPositions) {
            $context['lowongan'] = $this->getPositionsData($entities);
        }
        
        if ($loadAll || $loadApplications) {
            $context['pendaftar'] = $this->getApplicationsData($entities);
        }
        
        if ($loadAll || $loadInterns) {
            $context['intern_aktif'] = $this->getActivePlacementsData($entities);
        }
        
        if ($loadTasks) {
            $context['tugas'] = $this->getTasksData($entities);
        }
        
        if ($loadAttendance) {
            $context['presensi'] = $this->getAttendanceData($entities);
        }
        
        if ($loadLogbook) {
            $context['logbook'] = $this->getLogbookData($entities);
        }
        
        if ($loadEvaluation) {
            $context['evaluasi'] = $this->getEvaluationData($entities);
        }
        
        // If specific name mentioned, search across all tables
        if (!empty($entities['names'])) {
            $context['hasil_pencarian'] = $this->searchByName($entities['names']);
        }
        
        return $context;
    }

    /**
     * Get summary statistics
     */
    private function getSummaryStats(): array
    {
        try {
            return [
                'total_lowongan' => InternshipPosition::count(),
                'lowongan_buka' => InternshipPosition::where('status', 'open')->count(),
                'total_pendaftar' => InternshipApplication::count(),
                'pendaftar_pending' => InternshipApplication::where('status', 'pending')->count(),
                'pendaftar_diterima' => InternshipApplication::where('status', 'accepted')->count(),
                'pendaftar_ditolak' => InternshipApplication::where('status', 'rejected')->count(),
                'intern_aktif' => InternshipPlacement::where('status', 'active')->count(),
                'total_tugas' => InternTask::count(),
                'tugas_pending' => InternTask::where('status', 'pending')->count(),
                'tugas_selesai' => InternTask::where('status', 'completed')->count(),
                'presensi_hari_ini' => InternAttendance::whereDate('attendance_date', today())->count(),
                'hadir_hari_ini' => InternAttendance::whereDate('attendance_date', today())->where('status', 'present')->count(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getSummaryStats error: ' . $e->getMessage());
            return [
                'error' => 'Gagal mengambil statistik',
            ];
        }
    }

    /**
     * Get positions data with filters
     */
    private function getPositionsData(array $entities): array
    {
        try {
            $query = InternshipPosition::query();
            
            if (!empty($entities['status'])) {
                $query->whereIn('status', $entities['status']);
            }
            
            $positions = $query->latest()->limit(15)->get();
            
            return [
                'total' => InternshipPosition::count(),
                'data' => $positions->map(fn($p) => [
                    'judul' => $p->title,
                    'status' => $p->status,
                    'slot_tersedia' => $p->available_slots ?? 0,
                    'slot_terisi' => $p->filled_slots ?? 0,
                    'deadline' => $p->application_deadline ? Carbon::parse($p->application_deadline)->format('d M Y') : '-',
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getPositionsData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data lowongan'];
        }
    }

    /**
     * Get applications data with filters
     */
    private function getApplicationsData(array $entities): array
    {
        try {
            $query = InternshipApplication::query();
            
            if (!empty($entities['status'])) {
                $query->whereIn('status', $entities['status']);
            }
            
            if (!empty($entities['names'])) {
                $query->where(function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $applications = $query->latest()->limit(15)->get();
            
            return [
                'total' => InternshipApplication::count(),
                'pending' => InternshipApplication::where('status', 'pending')->count(),
                'diterima' => InternshipApplication::where('status', 'accepted')->count(),
                'ditolak' => InternshipApplication::where('status', 'rejected')->count(),
                'data' => $applications->map(fn($a) => [
                    'nama' => $a->full_name,
                    'email' => $a->email,
                    'institusi' => $a->institution_name ?? '-',
                    'jurusan' => $a->major ?? '-',
                    'status' => $a->status,
                    'tanggal_daftar' => $a->created_at->format('d M Y'),
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getApplicationsData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data pendaftar'];
        }
    }

    /**
     * Get active placements data
     */
    private function getActivePlacementsData(array $entities): array
    {
        try {
            $query = InternshipPlacement::with(['application', 'position'])
                ->where('status', 'active');
            
            if (!empty($entities['names'])) {
                $query->whereHas('application', function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $placements = $query->latest()->limit(15)->get();
            
            return [
                'total_aktif' => InternshipPlacement::where('status', 'active')->count(),
                'data' => $placements->map(function($p) {
                    $startDate = $p->start_date ? Carbon::parse($p->start_date) : null;
                    $endDate = $p->end_date ? Carbon::parse($p->end_date) : null;
                    $today = Carbon::today();
                    
                    $totalDays = $startDate && $endDate ? $startDate->diffInDays($endDate) : 1;
                    $elapsedDays = $startDate ? $startDate->diffInDays($today) : 0;
                    
                    return [
                        'nama' => $p->application->full_name ?? 'Unknown',
                        'email' => $p->application->email ?? '-',
                        'institusi' => $p->application->institution_name ?? '-',
                        'jurusan' => $p->application->major ?? '-',
                        'posisi' => $p->position->title ?? '-',
                        'tanggal_mulai' => $startDate ? $startDate->format('d M Y') : '-',
                        'tanggal_selesai' => $endDate ? $endDate->format('d M Y') : '-',
                        'durasi_hari' => $elapsedDays,
                        'sisa_hari' => $endDate && $endDate->isFuture() ? $today->diffInDays($endDate) : 0,
                        'progress_persen' => $totalDays > 0 ? min(100, round(($elapsedDays / $totalDays) * 100, 1)) : 0,
                    ];
                })->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getActivePlacementsData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data penempatan'];
        }
    }

    /**
     * Get tasks data
     */
    private function getTasksData(array $entities): array
    {
        try {
            $query = InternTask::with(['placement.application']);
            
            if (!empty($entities['status'])) {
                $query->whereIn('status', $entities['status']);
            }
            
            if (!empty($entities['names'])) {
                $query->whereHas('placement.application', function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $tasks = $query->latest()->limit(20)->get();
            
            return [
                'total' => InternTask::count(),
                'pending' => InternTask::where('status', 'pending')->count(),
                'in_progress' => InternTask::where('status', 'in_progress')->count(),
                'completed' => InternTask::where('status', 'completed')->count(),
                'data' => $tasks->map(fn($t) => [
                    'judul' => $t->title,
                    'deskripsi' => Str::limit($t->description, 100),
                    'status' => $t->status,
                    'deadline' => $t->due_date ? Carbon::parse($t->due_date)->format('d M Y') : '-',
                    'ditugaskan_ke' => $t->placement->application->full_name ?? 'Unknown',
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getTasksData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data tugas'];
        }
    }

    /**
     * Get attendance data
     */
    private function getAttendanceData(array $entities): array
    {
        try {
            $query = InternAttendance::with(['placement.application']);
            
            // Default to today if no date specified
            if (empty($entities['dates'])) {
                $query->whereDate('attendance_date', today());
            }
            
            if (!empty($entities['names'])) {
                $query->whereHas('placement.application', function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $attendance = $query->latest()->limit(30)->get();
            
            $todayStats = InternAttendance::whereDate('attendance_date', today())
                ->selectRaw('status, count(*) as count')
                ->groupBy('status')
                ->pluck('count', 'status')
                ->toArray();
            
            return [
                'hari_ini' => [
                    'hadir' => $todayStats['present'] ?? 0,
                    'izin' => $todayStats['permission'] ?? 0,
                    'sakit' => $todayStats['sick'] ?? 0,
                    'alpha' => $todayStats['absent'] ?? 0,
                ],
                'data' => $attendance->map(fn($a) => [
                    'nama' => $a->placement->application->full_name ?? 'Unknown',
                    'tanggal' => Carbon::parse($a->attendance_date)->format('d M Y'),
                    'status' => $a->status,
                    'jam_masuk' => $a->check_in_time ?? '-',
                    'jam_keluar' => $a->check_out_time ?? '-',
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getAttendanceData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data presensi'];
        }
    }

    /**
     * Get logbook data
     */
    private function getLogbookData(array $entities): array
    {
        try {
            $query = InternLogbook::with(['placement.application']);
            
            if (!empty($entities['names'])) {
                $query->whereHas('placement.application', function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $logbooks = $query->latest()->limit(20)->get();
            
            return [
                'total' => InternLogbook::count(),
                'hari_ini' => InternLogbook::whereDate('log_date', today())->count(),
                'data' => $logbooks->map(fn($l) => [
                    'nama' => $l->placement->application->full_name ?? 'Unknown',
                    'tanggal' => Carbon::parse($l->log_date)->format('d M Y'),
                    'aktivitas' => Str::limit($l->activity_description, 150),
                    'status' => $l->status ?? '-',
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getLogbookData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data logbook'];
        }
    }

    /**
     * Get evaluation data
     */
    private function getEvaluationData(array $entities): array
    {
        try {
            $query = InternEvaluation::with(['placement.application', 'evaluator']);
            
            if (!empty($entities['names'])) {
                $query->whereHas('placement.application', function($q) use ($entities) {
                    foreach ($entities['names'] as $name) {
                        $q->orWhere('full_name', 'like', "%{$name}%");
                    }
                });
            }
            
            $evaluations = $query->latest()->limit(15)->get();
            
            $avgScore = InternEvaluation::avg('total_score');
            
            return [
                'total' => InternEvaluation::count(),
                'rata_rata_nilai' => round($avgScore ?? 0, 2),
                'data' => $evaluations->map(fn($e) => [
                    'nama' => $e->placement->application->full_name ?? 'Unknown',
                    'penilai' => $e->evaluator->name ?? '-',
                    'nilai' => $e->total_score ?? '-',
                    'grade' => $e->grade ?? '-',
                    'tipe' => $e->evaluation_type ?? '-',
                    'feedback' => Str::limit($e->comments, 100),
                    'tanggal' => $e->created_at->format('d M Y'),
                ])->toArray(),
            ];
        } catch (\Exception $e) {
            Log::warning('CHATBOT_DEBUG: getEvaluationData error: ' . $e->getMessage());
            return ['error' => 'Gagal mengambil data evaluasi'];
        }
    }

    /**
     * Search by name across all tables
     */
    private function searchByName(array $names): array
    {
        $results = [];
        
        foreach ($names as $name) {
            // Search in applications
            $apps = InternshipApplication::where('full_name', 'like', "%{$name}%")->get();
            if ($apps->isNotEmpty()) {
                $results['pendaftar'] = $apps->map(fn($a) => [
                    'nama' => $a->full_name,
                    'email' => $a->email,
                    'institusi' => $a->institution_name,
                    'status' => $a->status,
                ])->toArray();
            }
            
            // Search in placements (via application)
            $placements = InternshipPlacement::with(['application', 'position'])
                ->whereHas('application', fn($q) => $q->where('full_name', 'like', "%{$name}%"))
                ->get();
            if ($placements->isNotEmpty()) {
                $results['penempatan'] = $placements->map(fn($p) => [
                    'nama' => $p->application->full_name ?? 'Unknown',
                    'posisi' => $p->position->title ?? '-',
                    'status' => $p->status,
                    'periode' => ($p->start_date ? Carbon::parse($p->start_date)->format('d M Y') : '-') . 
                                 ' - ' . 
                                 ($p->end_date ? Carbon::parse($p->end_date)->format('d M Y') : '-'),
                ])->toArray();
            }
        }
        
        return $results;
    }

    /**
     * Handle regular conversation
     */
    private function handleConversation(string $message, array $history)
    {
        $contextData = $this->gatherContext($message);
        return $this->callGeminiWithContext($message, $history, $contextData, 'conversation');
    }

    /**
     * Call Gemini API with context
     */
    private function callGeminiWithContext(string $message, array $history, array $contextData, string $mode)
    {
        $apiKey = env('GEMINI_API_KEY');
        Log::info('CHATBOT_DEBUG: API Key present: ' . ($apiKey ? 'Yes' : 'No'));
        
        if (!$apiKey) {
            return response()->json(['error' => 'Gemini API Key not configured.'], 500);
        }

        $contextJson = !empty($contextData) ? json_encode($contextData, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : 'No data available.';
        
        $systemPrompt = $this->buildSystemPrompt($mode, $contextJson);

        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}";

        $contents = [];
        
        // Safely process history
        if (is_array($history)) {
            foreach ($history as $msg) {
                if (!is_array($msg)) continue;
                $sender = $msg['sender'] ?? $msg['role'] ?? null;
                $text = $msg['text'] ?? $msg['content'] ?? null;
                if (!$sender || !$text) continue;
                
                $role = ($sender === 'user') ? 'user' : 'model';
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $text]]
                ];
            }
        }

        $finalPrompt = $systemPrompt . "\n\n---\n\nPertanyaan User: " . $message;

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $finalPrompt]]
        ];

        Log::info('CHATBOT_DEBUG: Calling Gemini API with mode: ' . $mode);

        $response = Http::withoutVerifying()->timeout(60)->post($url, [
            'contents' => $contents,
            'generationConfig' => [
                'temperature' => 0.7,
                'topK' => 40,
                'topP' => 0.95,
                'maxOutputTokens' => 2048,
            ],
        ]);

        Log::info('CHATBOT_DEBUG: Gemini API response status: ' . $response->status());

        if ($response->successful()) {
            $data = $response->json();
            
            $aiReply = 'Maaf, saya tidak dapat memproses permintaan Anda saat ini.';
            
            if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                $aiReply = $data['candidates'][0]['content']['parts'][0]['text'];
            } elseif (isset($data['candidates']) && is_array($data['candidates']) && !empty($data['candidates'])) {
                $candidate = $data['candidates'][0];
                if (isset($candidate['content']['parts']) && is_array($candidate['content']['parts']) && !empty($candidate['content']['parts'])) {
                    $aiReply = $candidate['content']['parts'][0]['text'] ?? $aiReply;
                }
            }
            
            if (isset($data['promptFeedback']['blockReason'])) {
                Log::warning('CHATBOT_DEBUG: Content blocked: ' . $data['promptFeedback']['blockReason']);
                $aiReply = 'Maaf, permintaan tidak dapat diproses karena kebijakan keamanan.';
            }
            
            Log::info('CHATBOT_DEBUG: Success! Reply length: ' . strlen($aiReply));
            return response()->json(['reply' => $aiReply]);
        } else {
            Log::error('CHATBOT_DEBUG: Gemini API Error: ' . $response->body());
            return response()->json(['error' => 'Gagal menghubungi AI service. Status: ' . $response->status()], 502);
        }
    }

    /**
     * Build enhanced system prompt
     */
    private function buildSystemPrompt(string $mode, string $contextJson): string
    {
        $currentDate = Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y');
        $currentTime = Carbon::now()->format('H:i');
        
        $basePrompt = "Kamu adalah **DIGI** - AI Assistant super pintar untuk sistem ERP Digiyok (Manajemen Magang).
        
📅 Hari ini: {$currentDate} | ⏰ Waktu: {$currentTime} WIB

🎯 KEMAMPUAN KAMU:
1. **Analisis Data** - Menganalisis data intern, pendaftar, tugas, presensi, evaluasi
2. **Pencarian Cerdas** - Mencari informasi berdasarkan nama, status, tanggal
3. **Insight & Rekomendasi** - Memberikan insight dan saran berdasarkan data
4. **Kalkulasi** - Menghitung durasi magang, progress, statistik
5. **Panduan Aksi** - Memberi panduan untuk melakukan aksi di sistem

📊 DATA SISTEM TERKINI:
{$contextJson}

🧠 INSTRUKSI PENTING:

1. **Konteks Percakapan**: 
   - SELALU ingat percakapan sebelumnya
   - Jika user bertanya \"dia siapa?\" atau \"berapa lama?\", lihat konteks sebelumnya
   - Gunakan referensi natural seperti \"Tadi kita bahas...\"

2. **Cara Menjawab**:
   - Jawab dalam Bahasa Indonesia yang natural dan friendly
   - Gunakan emoji untuk membuat respons lebih menarik 📊 ✅ ⚠️ 📝
   - Format dengan **bold** untuk nama dan angka penting
   - Gunakan bullet points atau numbering untuk daftar
   - Berikan insight tambahan jika relevan

3. **Jika Data Kosong**:
   - Jangan bilang \"data tidak ditemukan di database\"
   - Katakan dengan natural: \"Hmm, sepertinya belum ada data untuk itu\" atau \"Data belum tersedia\"

4. **Jika Ditanya Hal di Luar Konteks**:
   - Tetap ramah tapi jelaskan fokus kamu adalah sistem magang
   - Tawarkan bantuan terkait sistem magang

5. **Format Tabel** (jika perlu):
   - Gunakan format yang rapi dan mudah dibaca
   - Maksimal 5-7 kolom agar tidak terlalu lebar

6. **JANGAN PERNAH**:
   - Menampilkan ID database ke user
   - Menjelaskan error teknis
   - Memberikan informasi sensitif (password, token, dll)
";

        if ($mode === 'query') {
            $basePrompt .= "

🔍 MODE: DATA QUERY
- Fokus pada menjawab pertanyaan data dengan akurat
- Tampilkan angka dan statistik yang relevan
- Berikan insight tambahan jika ada pattern menarik
";
        } elseif ($mode === 'action') {
            $basePrompt .= "

⚡ MODE: ACTION REQUEST
- Jelaskan aksi yang akan dilakukan dengan jelas
- Berikan link atau panduan ke halaman yang sesuai
- Ingatkan tentang konfirmasi jika diperlukan
";
        }

        return $basePrompt;
    }

    /**
     * Gather comprehensive context (legacy method, still used for full context)
     */
    private function gatherContext($message)
    {
        $context = [];
        
        try {
            // Quick summary stats
            $context['ringkasan'] = $this->getSummaryStats();
            
            // Recent data (limited for performance)
            $context['pendaftar_terbaru'] = InternshipApplication::latest()
                ->limit(5)
                ->get(['full_name', 'status', 'institution_name', 'created_at'])
                ->map(fn($a) => [
                    'nama' => $a->full_name,
                    'status' => $a->status,
                    'institusi' => $a->institution_name,
                    'tanggal' => $a->created_at->format('d M Y'),
                ])->toArray();
            
            $context['intern_aktif'] = InternshipPlacement::with(['application:id,full_name', 'position:id,title'])
                ->where('status', 'active')
                ->limit(5)
                ->get()
                ->map(fn($p) => [
                    'nama' => $p->application->full_name ?? 'Unknown',
                    'posisi' => $p->position->title ?? '-',
                    'mulai' => $p->start_date ? Carbon::parse($p->start_date)->format('d M Y') : '-',
                ])->toArray();

            $context['intern_selesai'] = InternshipPlacement::with(['application:id,full_name', 'position:id,title'])
                ->where('status', 'completed')
                ->limit(5)
                ->get()
                ->map(fn($p) => [
                    'nama' => $p->application->full_name ?? 'Unknown',
                    'posisi' => $p->position->title ?? '-',
                    'mulai' => $p->start_date ? Carbon::parse($p->start_date)->format('d M Y') : '-',
                ])->toArray();
                
        } catch (\Exception $e) {
            Log::error('CHATBOT_DEBUG: Context Gathering Error: ' . $e->getMessage());
        }

        return $context;
    }
}
