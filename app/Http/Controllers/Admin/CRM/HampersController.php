<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\CRM\Client;
use App\Models\CRM\Hampers;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class HampersController extends Controller
{
    /**
     * Display hampers tracking dashboard
     */
    public function index(Request $request)
    {
        $active = 'Hampers Tracking';
        
        // Default to current year or next year if after Lebaran
        $currentYear = now()->year;
        $selectedYear = $request->get('year', $currentYear);
        
        // Get available years
        $availableYears = Hampers::selectRaw('DISTINCT year')
            ->orderBy('year', 'desc')
            ->pluck('year')
            ->toArray();
        
        // Add current and next year if not exists
        if (!in_array($currentYear, $availableYears)) {
            $availableYears[] = $currentYear;
        }
        if (!in_array($currentYear + 1, $availableYears)) {
            $availableYears[] = $currentYear + 1;
        }
        rsort($availableYears);

        // Get stats for selected year
        $stats = Hampers::getYearStats($selectedYear);
        
        // Get hampers list with filters
        $query = Hampers::with(['client', 'sentByUser'])
            ->year($selectedYear);

        // Filter by status
        if ($request->filled('status')) {
            $query->status($request->status);
        }

        // Search by client name/company
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('client', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'client_name');
        if ($sortBy === 'client_name') {
            $query->join('crm_clients', 'crm_hampers.client_id', '=', 'crm_clients.id')
                  ->orderBy('crm_clients.name')
                  ->select('crm_hampers.*');
        } else {
            $query->orderBy($sortBy, $request->get('sort_order', 'asc'));
        }

        $hampersList = $query->paginate(20)->withQueryString();

        // Get clients without hampers record for this year (untuk tombol initialize)
        $clientsWithoutHampers = Client::whereDoesntHave('hampers', function ($q) use ($selectedYear) {
            $q->where('year', $selectedYear);
        })->count();

        return view('admin.CRM.hampers.index', compact(
            'active',
            'selectedYear',
            'availableYears',
            'stats',
            'hampersList',
            'clientsWithoutHampers'
        ));
    }

    /**
     * Initialize hampers for all clients for a specific year
     */
    public function initialize(Request $request)
    {
        $year = $request->input('year', now()->year);
        
        $count = Hampers::initializeForYear($year);

        return redirect()->route('crm.hampers.index', ['year' => $year])
            ->with('success', "Berhasil menambahkan {$count} client ke daftar hampers tahun {$year}");
    }

    /**
     * Show edit form for a hampers record
     */
    public function edit($id)
    {
        $hampers = Hampers::with('client')->findOrFail($id);
        $active = 'Edit Hampers: ' . $hampers->client->name;

        return view('admin.CRM.hampers.edit', compact('active', 'hampers'));
    }

    /**
     * Update hampers record
     */
    public function update(Request $request, $id)
    {
        $hampers = Hampers::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,preparing,sent,received,returned',
            'hampers_type' => 'nullable|string|max:255',
            'tracking_number' => 'nullable|string|max:255',
            'courier' => 'nullable|string|max:100',
            'sent_at' => 'nullable|date',
            'received_at' => 'nullable|date',
            'delivery_address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $data = $validator->validated();
        
        // Auto-set sent_by and sent_at when status changes to sent
        if ($data['status'] === 'sent' && $hampers->status !== 'sent') {
            $data['sent_by'] = auth()->id();
            if (empty($data['sent_at'])) {
                $data['sent_at'] = now();
            }
        }

        // Auto-set received_at when status changes to received
        if ($data['status'] === 'received' && $hampers->status !== 'received') {
            if (empty($data['received_at'])) {
                $data['received_at'] = now();
            }
        }

        $hampers->update($data);

        return redirect()->route('crm.hampers.index', ['year' => $hampers->year])
            ->with('success', 'Data hampers berhasil diperbarui');
    }

    /**
     * Bulk update status
     */
    public function bulkUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids' => 'required|array',
            'ids.*' => 'exists:crm_hampers,id',
            'status' => 'required|in:pending,preparing,sent,received,returned',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = ['status' => $request->status];
        
        // Auto-set sent_by and sent_at when status is sent
        if ($request->status === 'sent') {
            $data['sent_by'] = auth()->id();
            $data['sent_at'] = now();
        }

        // Auto-set received_at when status is received
        if ($request->status === 'received') {
            $data['received_at'] = now();
        }

        Hampers::whereIn('id', $request->ids)->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui untuk ' . count($request->ids) . ' hampers'
        ]);
    }

    /**
     * Quick update status via AJAX
     */
    public function quickUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|exists:crm_hampers,id',
            'status' => 'required|in:pending,preparing,sent,received,returned',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal'
            ], 422);
        }

        $hampers = Hampers::findOrFail($request->id);
        
        $data = ['status' => $request->status];
        
        // Auto-set sent_by and sent_at when status changes to sent
        if ($request->status === 'sent' && $hampers->status !== 'sent') {
            $data['sent_by'] = auth()->id();
            $data['sent_at'] = now();
        }

        // Auto-set received_at when status changes to received
        if ($request->status === 'received' && $hampers->status !== 'received') {
            $data['received_at'] = now();
        }

        $hampers->update($data);

        // Get updated stats
        $stats = Hampers::getYearStats($hampers->year);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui',
            'hampers' => [
                'id' => $hampers->id,
                'status' => $hampers->status,
                'status_label' => $hampers->status_label,
                'status_color' => $hampers->status_color,
                'sent_at' => $hampers->sent_at ? $hampers->sent_at->format('d M Y') : null,
                'received_at' => $hampers->received_at ? $hampers->received_at->format('d M Y') : null,
            ],
            'stats' => $stats
        ]);
    }

    /**
     * Export hampers list for delivery
     */
    public function export(Request $request)
    {
        $year = $request->get('year', now()->year);
        $status = $request->get('status');

        $query = Hampers::with('client')->year($year);
        
        if ($status) {
            $query->status($status);
        }

        $hampersList = $query->get();

        // Generate CSV
        $filename = "hampers-{$year}" . ($status ? "-{$status}" : "") . ".csv";
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function() use ($hampersList) {
            $file = fopen('php://output', 'w');
            
            // Header
            fputcsv($file, [
                'No',
                'Nama Client',
                'Perusahaan',
                'WhatsApp',
                'Alamat Pengiriman',
                'Status',
                'Jenis Hampers',
                'Nomor Resi',
                'Kurir',
                'Tanggal Kirim',
                'Tanggal Diterima',
                'Catatan'
            ]);

            $no = 1;
            foreach ($hampersList as $h) {
                fputcsv($file, [
                    $no++,
                    $h->client->name,
                    $h->client->company ?? '-',
                    $h->client->whatsapp_number,
                    $h->delivery_address ?? $h->client->address ?? '-',
                    $h->status_label,
                    $h->hampers_type ?? '-',
                    $h->tracking_number ?? '-',
                    $h->courier ?? '-',
                    $h->sent_at ? $h->sent_at->format('d/m/Y') : '-',
                    $h->received_at ? $h->received_at->format('d/m/Y') : '-',
                    $h->notes ?? '-'
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete hampers record
     */
    public function destroy($id)
    {
        $hampers = Hampers::findOrFail($id);
        $year = $hampers->year;
        $clientName = $hampers->client->name;
        
        $hampers->delete();

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Hampers untuk '{$clientName}' berhasil dihapus"
            ]);
        }

        return redirect()->route('crm.hampers.index', ['year' => $year])
            ->with('success', "Hampers untuk '{$clientName}' berhasil dihapus");
    }
}