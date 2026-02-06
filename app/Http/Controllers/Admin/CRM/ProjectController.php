<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\CRM\Client;
use App\Models\CRM\Project;
use App\Models\CRM\Service;
use App\Models\CRM\ProjectDocument;
use App\Models\CRM\ProjectPosition;
use App\Models\CRM\ProjectPic;
use App\Services\SpkGeneratorService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of projects.
     */
    public function index(Request $request)
    {
        $active = 'CRM Projects';
        
        $query = Project::with('client');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by client
        if ($request->filled('client_id')) {
            $query->where('client_id', $request->client_id);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('start_date', [$request->start_date, $request->end_date]);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSorts = ['name', 'start_date', 'end_date', 'status', 'budget', 'created_at'];
        
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $projects = $query->paginate(10)->withQueryString();
        
        // Get clients for filter dropdown
        $clients = Client::orderBy('name')->get();
        
        // Get unique categories
        $categories = Project::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        // Stats
        $projectStats = [
            'total' => Project::count(),
            'pipeline' => Project::where('status', 'pipeline')->count(),
            'running' => Project::where('status', 'running')->count(),
            'done' => Project::where('status', 'done')->count(),
            'cancelled' => Project::where('status', 'cancelled')->count(),
        ];

        return view('admin.CRM.projects.index', compact(
            'active',
            'projects',
            'clients',
            'categories',
            'projectStats'
        ));
    }

    /**
     * Show the form for creating a new project.
     */
    public function create(Request $request)
    {
        $active = 'Tambah Project';
        $clients = Client::orderBy('name')->get();
        $services = Service::active()->orderBy('service_number')->get();
        $selectedClientId = $request->get('client_id');
        $positions = ProjectPosition::active()->orderBy('name')->get();

        return view('admin.CRM.projects.create', compact(
            'active',
            'clients',
            'services',
            'selectedClientId',
            'positions'
        ));
    }

    /**
     * Store a newly created project.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:crm_clients,id',
            'service_id' => 'required|exists:crm_services,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:pipeline,running,done,cancelled',
            'notes' => 'nullable|string',
            'project_output' => 'nullable|string',
            'output_url' => 'nullable|url|max:500',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            // PIC validation
            'pics' => 'nullable|array',
            'pics.*.name' => 'required_with:pics|string|max:255',
            'pics.*.position_id' => 'required_with:pics|exists:crm_project_positions,id',
        ], [
            'output_url.url' => 'Format URL tidak valid',
            'documents.*.mimes' => 'File harus berformat: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG',
            'documents.*.max' => 'Ukuran file maksimal 10MB',
            'pics.*.name.required_with' => 'Nama PIC wajib diisi',
            'pics.*.position_id.required_with' => 'Posisi PIC wajib dipilih',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Get service name for category field (backward compatibility)
            $service = Service::find($request->service_id);

            $project = Project::create([
                'client_id' => $request->client_id,
                'service_id' => $request->service_id,
                'name' => $request->name,
                'category' => $service ? $service->service_name : null,
                'description' => $request->description,
                'budget' => $request->budget,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
                'notes' => $request->notes,
                'project_output' => $request->project_output,
                'output_url' => $request->output_url,
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            // Handle file uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('projects/documents/' . $project->id, 'public');
                    
                    ProjectDocument::create([
                        'project_id' => $project->id,
                        'name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'file_size' => $file->getSize(),
                        'document_type' => 'contract',
                        'uploaded_by' => auth()->id(),
                    ]);
                }
            }

            // Handle PICs
            if ($request->filled('pics') && is_array($request->pics)) {
                foreach ($request->pics as $index => $picData) {
                    if (!empty($picData['name']) && !empty($picData['position_id'])) {
                        ProjectPic::create([
                            'project_id' => $project->id,
                            'position_id' => $picData['position_id'],
                            'name' => $picData['name'],
                            'order' => $index + 1,
                        ]);
                    }
                }
            }

            // Auto-generate SPK if status is running and has PICs
            if ($project->status === 'running' && $project->pics()->count() > 0) {
                $spkService = app(SpkGeneratorService::class);
                $spkService->generateSpkForProject($project);
            }

            DB::commit();

            // Redirect based on where user came from
            if ($request->redirect_to_client) {
                return redirect()->route('crm.clients.show', $request->client_id)
                    ->with('success', 'Project berhasil ditambahkan');
            }

            return redirect()->route('crm.projects.show', $project->id)
                ->with('success', 'Project berhasil ditambahkan');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal menambahkan project: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified project.
     */
    public function show($id)
    {
        $project = Project::with(['client', 'service', 'documents', 'picsWithPosition', 'createdBy', 'updatedBy'])->findOrFail($id);
        $active = 'Detail Project: ' . $project->name;

        return view('admin.CRM.projects.show', compact('active', 'project'));
    }

    /**
     * Show the form for editing the specified project.
     */
    public function edit($id)
    {
        $project = Project::with('documents')->findOrFail($id);
        $active = 'Edit Project: ' . $project->name;
        $clients = Client::orderBy('name')->get();
        $services = Service::active()->orderBy('service_number')->get();
        $positions = ProjectPosition::active()->orderBy('name')->get();

        return view('admin.CRM.projects.edit', compact(
            'active',
            'project',
            'clients',
            'services',
            'positions'
        ));
    }

    /**
     * Get project data via AJAX for modal edit.
     */
    public function editAjax(Request $request)
    {
        $project = Project::with('client')->findOrFail($request->id);
        return response()->json($project);
    }

    /**
     * Update the specified project.
     */
    public function update(Request $request, $id)
    {
        $project = Project::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'client_id' => 'required|exists:crm_clients,id',
            'service_id' => 'required|exists:crm_services,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'budget' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'status' => 'required|in:pipeline,running,done,cancelled',
            'notes' => 'nullable|string',
            'project_output' => 'nullable|string',
            'output_url' => 'nullable|url|max:500',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,doc,docx,xls,xlsx,jpg,jpeg,png|max:10240',
            'delete_documents' => 'nullable|array',
            'delete_documents.*' => 'exists:crm_project_documents,id',
            // PIC validation
            'pics' => 'nullable|array',
            'pics.*.id' => 'nullable|exists:crm_project_pics,id',
            'pics.*.name' => 'required_with:pics|string|max:255',
            'pics.*.position_id' => 'required_with:pics|exists:crm_project_positions,id',
            'delete_pics' => 'nullable|array',
            'delete_pics.*' => 'exists:crm_project_pics,id',
        ], [
            'output_url.url' => 'Format URL tidak valid',
            'documents.*.mimes' => 'File harus berformat: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, atau PNG',
            'documents.*.max' => 'Ukuran file maksimal 10MB',
            'pics.*.name.required_with' => 'Nama PIC wajib diisi',
            'pics.*.position_id.required_with' => 'Posisi PIC wajib dipilih',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Get service name for category
            $service = Service::find($request->service_id);
            
            $oldStatus = $project->status;

            // Update project
            $project->update([
                'client_id' => $request->client_id,
                'service_id' => $request->service_id,
                'name' => $request->name,
                'category' => $service ? $service->service_name : null,
                'description' => $request->description,
                'budget' => $request->budget,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'status' => $request->status,
                'notes' => $request->notes,
                'project_output' => $request->project_output,
                'output_url' => $request->output_url,
            ]);

            // Handle document deletion
            if ($request->filled('delete_documents')) {
                foreach ($request->delete_documents as $docId) {
                    $document = ProjectDocument::find($docId);
                    if ($document && $document->project_id == $project->id) {
                        if (Storage::exists($document->file_path)) {
                            Storage::delete($document->file_path);
                        }
                        $document->delete();
                    }
                }
            }

            // Handle new document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $file) {
                    $path = $file->store('projects/documents/' . $project->id, 'public');
                    
                    ProjectDocument::create([
                        'project_id' => $project->id,
                        'name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $file->getClientOriginalExtension(),
                        'file_size' => $file->getSize(),
                        'document_type' => 'contract',
                        'uploaded_by' => auth()->id(),
                    ]);
                }
            }

            // Handle PIC deletion
            if ($request->filled('delete_pics')) {
                foreach ($request->delete_pics as $picId) {
                    $pic = ProjectPic::find($picId);
                    if ($pic && $pic->project_id == $project->id) {
                        $pic->delete(); // Will auto-delete SPK file via model boot
                    }
                }
            }

            // Handle PICs update/create
            if ($request->filled('pics') && is_array($request->pics)) {
                foreach ($request->pics as $index => $picData) {
                    if (!empty($picData['name']) && !empty($picData['position_id'])) {
                        if (!empty($picData['id'])) {
                            // Update existing PIC
                            $pic = ProjectPic::find($picData['id']);
                            if ($pic && $pic->project_id == $project->id) {
                                $pic->update([
                                    'position_id' => $picData['position_id'],
                                    'name' => $picData['name'],
                                    'order' => $index + 1,
                                ]);
                            }
                        } else {
                            // Create new PIC
                            ProjectPic::create([
                                'project_id' => $project->id,
                                'position_id' => $picData['position_id'],
                                'name' => $picData['name'],
                                'order' => $index + 1,
                            ]);
                        }
                    }
                }
            }

            // Auto-generate SPK if status changed from pipeline to running
            if ($oldStatus === 'pipeline' && $request->status === 'running') {
                if ($project->pics()->count() > 0) {
                    $spkService = app(SpkGeneratorService::class);
                    $results = $spkService->generateSpkForProject($project);
                    
                    $successCount = collect($results)->where('success', true)->count();
                    $failCount = collect($results)->where('success', false)->count();
                    
                    if ($successCount > 0) {
                        session()->flash('spk_generated', "SPK berhasil di-generate untuk {$successCount} PIC");
                    }
                    if ($failCount > 0) {
                        session()->flash('spk_failed', "Gagal generate SPK untuk {$failCount} PIC");
                    }
                } else {
                    session()->flash('warning', 'Status diubah ke Running tapi belum ada PIC. Tambahkan PIC untuk generate SPK.');
                }
            }

            DB::commit();

            return redirect()->route('crm.projects.show', $project->id)
                ->with('success', 'Project berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()
                ->with('error', 'Gagal memperbarui project: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Update project status via AJAX.
     */
    public function updateStatus(Request $request)
    {
        // Check permission
        if (!auth()->user()->can('crm.projects.edit')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki izin untuk mengubah status project'
            ], 403);
        }

        $validator = Validator::make($request->all(), [
            'project_id' => 'required|exists:crm_projects,id',
            'status' => 'required|in:pipeline,running,done,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Data tidak valid',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $project = Project::findOrFail($request->project_id);
            $oldStatus = $project->status;
            
            $project->update([
                'status' => $request->status,
                'updated_by' => auth()->id(),
            ]);

            // Get updated stats
            $stats = [
                'total' => Project::count(),
                'pipeline' => Project::where('status', 'pipeline')->count(),
                'running' => Project::where('status', 'running')->count(),
                'done' => Project::where('status', 'done')->count(),
                'cancelled' => Project::where('status', 'cancelled')->count(),
            ];

            return response()->json([
                'success' => true,
                'message' => 'Status project berhasil diperbarui',
                'old_status' => $oldStatus,
                'new_status' => $request->status,
                'stats' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengubah status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified project.
     */
    public function destroy($id)
    {
        try {
            $project = Project::findOrFail($id);
            $projectName = $project->name;
            $clientId = $project->client_id;
            
            $project->delete();

            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Project '{$projectName}' berhasil dihapus"
                ]);
            }

            // Check if request wants to redirect back to client detail
            if (request()->has('redirect_to_client')) {
                return redirect()->route('crm.clients.show', $clientId)
                    ->with('success', "Project '{$projectName}' berhasil dihapus");
            }

            return redirect()->route('crm.projects.index')
                ->with('success', "Project '{$projectName}' berhasil dihapus");
                
        } catch (\Exception $e) {
            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus project: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()
                ->with('error', 'Gagal menghapus project: ' . $e->getMessage());
        }
    }

    /**
     * Generate SPK for specific PIC
     */
    public function generateSpkForPic(Request $request, $projectId, $picId)
    {
        try {
            $project = Project::findOrFail($projectId);
            $pic = ProjectPic::where('project_id', $projectId)->findOrFail($picId);
            
            $spkService = app(SpkGeneratorService::class);
            $path = $spkService->generateSpk($pic);
            
            return response()->json([
                'success' => true,
                'message' => 'SPK berhasil di-generate',
                'spk_url' => Storage::url($path),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate SPK: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Regenerate SPK for specific PIC
     */
    public function regenerateSpkForPic(Request $request, $projectId, $picId)
    {
        try {
            $project = Project::findOrFail($projectId);
            $pic = ProjectPic::where('project_id', $projectId)->findOrFail($picId);
            
            $spkService = app(SpkGeneratorService::class);
            $path = $spkService->regenerateSpk($pic);
            
            return response()->json([
                'success' => true,
                'message' => 'SPK berhasil di-regenerate',
                'spk_url' => Storage::url($path),
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal regenerate SPK: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Generate all SPKs for project
     */
    public function generateAllSpk(Request $request, $projectId)
    {
        try {
            $project = Project::with('pics')->findOrFail($projectId);
            
            if ($project->pics()->count() === 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'Project ini belum memiliki PIC',
                ], 400);
            }
            
            $spkService = app(SpkGeneratorService::class);
            $results = $spkService->generateSpkForProject($project);
            
            $successCount = collect($results)->where('success', true)->count();
            $failCount = collect($results)->where('success', false)->count();
            
            return response()->json([
                'success' => true,
                'message' => "Berhasil generate {$successCount} SPK" . ($failCount > 0 ? ", gagal {$failCount} SPK" : ""),
                'results' => $results,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate SPK: ' . $e->getMessage(),
            ], 500);
        }
    }
}