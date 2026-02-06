<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\CRM\Client;
use App\Models\CRM\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CRM\WhatsAppTemplate;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    private $route;

    public function __construct()
    {
        $this->route = 'crm.clients';
    }
    
    /**
     * Display a listing of clients.
     */
    public function index(Request $request)
    {
        $route = $this->route;
        $active = 'CRM Clients';
        
        $query = Client::withCount('projects')
            ->with(['projects' => function ($q) {
                $q->orderBy('start_date', 'desc');
            }]);

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by status (active/dormant)
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'dormant') {
                $query->dormant();
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'company', 'created_at', 'relationship_started_at', 'projects_count'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $clients = $query->paginate(10)->withQueryString();
        
        // Stats
        $totalClients = Client::count();
        $activeClients = Client::active()->count();
        $dormantClients = $totalClients - $activeClients;

        // Get active WhatsApp templates for quick action
        $whatsappTemplates = WhatsAppTemplate::active()->orderBy('name')->get();

        return view('admin.CRM.clients.index', compact(
            'active',
            'route',
            'clients',
            'totalClients',
            'activeClients',
            'dormantClients',
            'whatsappTemplates'
        ));
    }

    /**
     * Show the form for creating a new client.
     */
    public function create()
    {
        $active = 'Tambah Client';
        return view('admin.CRM.clients.create', compact('active'));
    }

    /**
     * Store a newly created client.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'pic_name' => 'nullable|string|max:255',
            'pic_whatsapp_number' => 'nullable|string|max:20',
            'pic_position' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'name.required' => 'Nama client wajib diisi',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Client::create($validator->validated());

        return redirect()->route('crm.clients.index')
            ->with('success', 'Client berhasil ditambahkan');
    }

    /**
     * Display the specified client.
     */
    public function show($id)
    {
        $client = Client::with(['projects' => function ($q) {
            $q->orderBy('start_date', 'desc');
        }, 'createdBy', 'updatedBy'])->findOrFail($id);
        
        $active = 'Detail Client: ' . $client->name;
        
        // Get WhatsApp templates for quick action
        $whatsappTemplates = WhatsAppTemplate::active()->get();

        // Project statistics for this client
        $projectStats = [
            'total' => $client->projects->count(),
            'pipeline' => $client->projects->where('status', 'pipeline')->count(),
            'running' => $client->projects->where('status', 'running')->count(),
            'done' => $client->projects->where('status', 'done')->count(),
            'cancelled' => $client->projects->where('status', 'cancelled')->count(),
        ];

        return view('admin.CRM.clients.show', compact(
            'active',
            'client',
            'whatsappTemplates',
            'projectStats'
        ));
    }

    /**
     * Show the form for editing the specified client.
     */
    public function edit($id)
    {
        $client = Client::findOrFail($id);
        $active = 'Edit Client: ' . $client->name;

        return view('admin.CRM.clients.edit', compact('active', 'client'));
    }

    /**
     * Get client data via AJAX for modal edit.
     */
    public function editAjax(Request $request)
    {
        $client = Client::findOrFail($request->id);
        return response()->json($client);
    }

    /**
     * Update the specified client.
     */
    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'pic_name' => 'nullable|string|max:255',
            'pic_whatsapp_number' => 'nullable|string|max:20',
            'pic_position' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ], [
            'name.required' => 'Nama client wajib diisi',
            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi',
            'email.email' => 'Format email tidak valid',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $client->update($validator->validated());

        return redirect()->route('crm.clients.show', $client->id)
            ->with('success', 'Client berhasil diperbarui');
    }

    /**
     * Remove the specified client.
     */
    public function destroy($id)
    {
        try {
            $client = Client::findOrFail($id);
            $clientName = $client->name;
            
            $client->delete();

            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Client '{$clientName}' berhasil dihapus"
                ]);
            }

            return redirect()->route('crm.clients.index')
                ->with('success', "Client '{$clientName}' berhasil dihapus");
                
        } catch (\Exception $e) {
            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus client: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('crm.clients.index')
                ->with('error', 'Gagal menghapus client: ' . $e->getMessage());
        }
    }

    public function getProjectsAjax(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:crm_clients,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Client tidak ditemukan',
            ], 422);
        }

        $client = Client::with(['projects' => function ($q) {
            $q->orderBy('start_date', 'desc');
        }])->findOrFail($request->client_id);

        $projects = $client->projects->map(function ($project) {
            return [
                'id' => $project->id,
                'name' => $project->name,
                'status' => $project->status,
                'category' => $project->category,
            ];
        });

        return response()->json([
            'success' => true,
            'projects' => $projects,
        ]);
    }
}