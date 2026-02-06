<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\User;
use App\Models\CRM\Lead;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['assignedTo', 'createdBy'])
                    ->notConverted();

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by assigned_to
        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->assigned_to);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $leads = $query->paginate(15)->withQueryString();

        // Stats
        $stats = Lead::getStatsByCategory();
        $statusStats = Lead::getStatsByStatus();

        // Users for assignment filter
        $users = User::orderBy('name')->get();
        
        // WhatsApp Templates
        $templates = \App\Models\CRM\WhatsAppTemplate::active()->orderBy('name')->get();

        $active = 'Leads';

        return view('admin.CRM.leads.index', compact(
            'leads',
            'stats',
            'statusStats',
            'users',
            'templates',
            'active'
        ));
    }

    public function create()
    {
        $users = User::orderBy('name')->get();
        $active = 'Tambah Lead';
        
        return view('admin.CRM.leads.create', compact('users', 'active'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'category' => 'required|in:hot,cold',
            'status' => 'nullable|in:new,contacted,qualified,proposal,negotiation,lost',
            'source' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $validated['status'] = $validated['status'] ?? 'new';
        $validated['created_by'] = auth()->id();

        $lead = Lead::create($validated);

        return redirect()
            ->route('crm.leads.show', $lead->id)
            ->with('success', 'Lead berhasil ditambahkan');
    }

    public function show($id)
    {
        $lead = Lead::with(['assignedTo', 'createdBy', 'updatedBy', 'convertedToClient'])
                   ->findOrFail($id);

        $active = 'Detail Lead';
        
        $whatsappTemplates = \App\Models\CRM\WhatsAppTemplate::active()->orderBy('name')->get();

        return view('admin.CRM.leads.show', compact('lead', 'active', 'whatsappTemplates'));
    }

    public function edit($id)
    {
        $lead = Lead::findOrFail($id);
        $users = User::orderBy('name')->get();
        $active = 'Edit Lead';

        return view('admin.CRM.leads.edit', compact('lead', 'users', 'active'));
    }

    public function update(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'whatsapp_number' => 'required|string|max:20',
            'category' => 'required|in:hot,cold',
            'status' => 'required|in:new,contacted,qualified,proposal,negotiation,converted,lost',
            'source' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
        ]);

        $validated['updated_by'] = auth()->id();

        $lead->update($validated);

        return redirect()
            ->route('crm.leads.show', $lead->id)
            ->with('success', 'Lead berhasil diupdate');
    }

    public function destroy($id)
    {
        $lead = Lead::findOrFail($id);

        if ($lead->is_converted) {
            return response()->json([
                'success' => false,
                'message' => 'Lead yang sudah dikonversi tidak bisa dihapus'
            ], 422);
        }

        $lead->delete();

        return response()->json([
            'success' => true,
            'message' => 'Lead berhasil dihapus'
        ]);
    }

    public function convert($id)
    {
        $lead = Lead::findOrFail($id);

        if ($lead->is_converted) {
            return redirect()
                ->back()
                ->with('error', 'Lead sudah dikonversi menjadi client');
        }

        $active = 'Convert Lead';

        return view('admin.CRM.leads.convert', compact('lead', 'active'));
    }

    public function storeConversion(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        if ($lead->is_converted) {
            return redirect()
                ->back()
                ->with('error', 'Lead sudah dikonversi menjadi client');
        }

        DB::beginTransaction();
        try {
            $client = $lead->convertToClient($request->only([
                'relationship_started_at',
                'notes'
            ]));

            DB::commit();

            return redirect()
                ->route('crm.clients.show', $client->id)
                ->with('success', 'Lead berhasil dikonversi menjadi client!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()
                ->back()
                ->with('error', 'Gagal mengkonversi lead: ' . $e->getMessage());
        }
    }

    public function quickUpdate(Request $request, $id)
    {
        $lead = Lead::findOrFail($id);

        $validated = $request->validate([
            'field' => 'required|in:status,category,assigned_to',
            'value' => 'required',
        ]);

        $lead->update([
            $validated['field'] => $validated['value'],
            'updated_by' => auth()->id(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Lead berhasil diupdate',
            'lead' => $lead->fresh(['assignedTo']),
        ]);
    }
}