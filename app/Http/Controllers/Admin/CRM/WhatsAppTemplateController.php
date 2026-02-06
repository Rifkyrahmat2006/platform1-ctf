<?php

namespace App\Http\Controllers\Admin\CRM;

use App\Models\CRM\Client;
use App\Models\CRM\Project;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\CRM\WhatsAppTemplate;
use Illuminate\Support\Facades\Validator;

class WhatsAppTemplateController extends Controller
{
    /**
     * Display a listing of WhatsApp templates.
     */
    public function index(Request $request)
    {
        $active = 'WhatsApp Templates';
        
        $query = WhatsAppTemplate::query();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->is_active);
        }

        $templates = $query->orderBy('name')->paginate(10)->withQueryString();
        
        $categories = WhatsAppTemplate::getCategoryOptions();

        return view('admin.CRM.whatsapp-templates.index', compact(
            'active',
            'templates',
            'categories'
        ));
    }

    /**
     * Show the form for creating a new template.
     */
    public function create()
    {
        $active = 'Tambah WhatsApp Template';
        $categories = WhatsAppTemplate::getCategoryOptions();

        return view('admin.CRM.whatsapp-templates.create', compact('active', 'categories'));
    }

    /**
     * Store a newly created template.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:50',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama template wajib diisi',
            'message.required' => 'Pesan template wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['is_active'] = $request->has('is_active');

        WhatsAppTemplate::create($data);

        return redirect()->route('crm.whatsapp-templates.index')
            ->with('success', 'Template berhasil ditambahkan');
    }

    /**
     * Show the form for editing the specified template.
     */
    public function edit($id)
    {
        $template = WhatsAppTemplate::findOrFail($id);
        $active = 'Edit Template: ' . $template->name;
        $categories = WhatsAppTemplate::getCategoryOptions();

        return view('admin.CRM.whatsapp-templates.edit', compact('active', 'template', 'categories'));
    }

    /**
     * Get template data via AJAX for modal edit.
     */
    public function editAjax(Request $request)
    {
        $template = WhatsAppTemplate::findOrFail($request->id);
        return response()->json($template);
    }

    /**
     * Update the specified template.
     */
    public function update(Request $request, $id)
    {
        $template = WhatsAppTemplate::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:50',
            'message' => 'required|string',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Nama template wajib diisi',
            'message.required' => 'Pesan template wajib diisi',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        $data['is_active'] = $request->has('is_active');

        $template->update($data);

        return redirect()->route('crm.whatsapp-templates.index')
            ->with('success', 'Template berhasil diperbarui');
    }

    /**
     * Remove the specified template.
     */
    public function destroy($id)
    {
        try {
            $template = WhatsAppTemplate::findOrFail($id);
            $templateName = $template->name;
            
            $template->delete();

            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => "Template '{$templateName}' berhasil dihapus"
                ]);
            }

            return redirect()->route('crm.whatsapp-templates.index')
                ->with('success', "Template '{$templateName}' berhasil dihapus");
                
        } catch (\Exception $e) {
            // Check if request is AJAX
            if (request()->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghapus template: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->route('crm.whatsapp-templates.index')
                ->with('error', 'Gagal menghapus template: ' . $e->getMessage());
        }
    }

    /**
     * Preview template with client or lead data.
     */
    public function preview(Request $request)
    {
        $template = WhatsAppTemplate::findOrFail($request->template_id);
        
        // Check if this is for lead or client
        if ($request->filled('lead_id')) {
            // Preview for Lead
            $lead = \App\Models\CRM\Lead::findOrFail($request->lead_id);
            $parsedMessage = $template->fillTemplateForLead($lead);
            $whatsappUrl = $template->generateWhatsappUrlForLead($lead);

            return response()->json([
                'message' => $parsedMessage,
                'whatsapp_url' => $whatsappUrl,
            ]);
        } else {
            // Preview for Client (existing code)
            $client = Client::findOrFail($request->client_id);
            
            $project = null;
            if ($request->filled('project_id')) {
                $project = Project::find($request->project_id);
            }

            // Get send_to parameter (client or pic)
            $sendTo = $request->input('send_to', 'client');

            $parsedMessage = $template->parseMessage($client, $project, $sendTo);

            // Generate WhatsApp URL based on recipient
            if ($sendTo === 'pic' && $client->has_pic) {
                $whatsappUrl = $client->generatePicWhatsappUrl($parsedMessage);
            } else {
                $whatsappUrl = $client->generateWhatsappUrl($parsedMessage);
            }

            return response()->json([
                'message' => $parsedMessage,
                'whatsapp_url' => $whatsappUrl,
                'send_to' => $sendTo,
            ]);
        }
    }

    /**
     * Generate WhatsApp URL for client or lead with template.
     */
    public function generateUrl($templateId, $clientOrLeadId, Request $request)
    {
        $template = WhatsAppTemplate::findOrFail($templateId);
        
        // Check if this is for lead
        if ($request->input('is_lead', false)) {
            $lead = \App\Models\CRM\Lead::findOrFail($clientOrLeadId);
            $url = $template->generateWhatsappUrlForLead($lead);
        } else {
            // For client (existing code)
            $client = Client::findOrFail($clientOrLeadId);
            
            $project = null;
            if ($request->filled('project_id')) {
                $project = Project::find($request->project_id);
            }

            $url = $template->generateWhatsappUrl($client, $project);
        }

        return response()->json(['url' => $url]);
    }
}