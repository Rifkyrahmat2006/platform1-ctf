<?php

namespace App\Http\Controllers\DigitalMarketing;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Session;
use App\Models\DigitalMarketing\Channel;
use App\Models\DigitalMarketing\Brand;
use App\Models\DigitalMarketing\ContentPlan;
use App\Models\DigitalMarketing\ContentType;
use App\Models\DigitalMarketing\ContentPillar;
use App\Models\DigitalMarketing\ContentStatus;
use App\Models\DigitalMarketing\ContentPlanFile;

class ContentPlanController extends Controller
{
    private $route;
    private $active;
    private $module;

    public function __construct()
    {
        $this->active = 'Content Plan';
        $this->module = 'Digital Marketing';
        $this->route = 'digital-marketing.content-plan';
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ContentPlan::with(['channel', 'type', 'pillar', 'status', 'pic', 'brand', 'files']);

        // Filter by PIC
        if ($request->has('pic_id') && $request->pic_id != '') {
            $query->byPic($request->pic_id);
        }

        // Filter by Channel
        if ($request->has('channel_id') && $request->channel_id != '') {
            $query->byChannel($request->channel_id);
        }

        // Filter by Status
        if ($request->has('status_id') && $request->status_id != '') {
            $query->byStatus($request->status_id);
        }

        // Filter by Pillar
        if ($request->has('pillar_id') && $request->pillar_id != '') {
            $query->byPillar($request->pillar_id);
        }

        // Filter by Brand
        if ($request->has('brand_id') && $request->brand_id != '') {
            $query->where('brand_id', $request->brand_id);
        }

        // Filter by Has File/Link
        if ($request->has('has_file') && $request->has_file != '') {
            if ($request->has_file == '1') {
                $query->whereHas('files');
            } else {
                $query->whereDoesntHave('files');
            }
        }

        // Filter by Date Range
        if ($request->has('date_filter') && $request->date_filter != '') {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('planned_post_date', Carbon::today());
                    break;
                case 'tomorrow':
                    $query->whereDate('planned_post_date', Carbon::tomorrow());
                    break;
                case 'this_week':
                    $query->thisWeek();
                    break;
                case 'this_month':
                    $query->thisMonth();
                    break;
                case 'upcoming':
                    $query->upcoming();
                    break;
                case 'custom':
                    if ($request->has('start_date') && $request->has('end_date')) {
                        $query->byDateRange($request->start_date, $request->end_date);
                    }
                    break;
            }
        }

        // Search
        if ($request->has('search') && $request->search != '') {
            $query->search($request->search);
        }

        $data = $query->orderBy('planned_post_date', 'desc')->orderBy('planned_post_time', 'desc')->paginate(10)->withQueryString();

        // Get upcoming posts (nearest post dates, excluding Published and Overdue)
        $upcomingPosts = ContentPlan::with(['channel', 'type', 'pillar', 'status', 'pic'])
            ->upcoming()
            ->limit(4)
            ->get();

        // Get overdue posts
        $overduePosts = ContentPlan::with(['channel', 'type', 'pillar', 'status', 'pic'])
            ->overdue()
            ->limit(4)
            ->get();

        // Get reference data for filters
        $channels = Channel::orderBy('name')->get();
        $types = ContentType::orderBy('name')->get();
        $statuses = ContentStatus::ordered()->get();
        $pillars = ContentPillar::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $pics = User::aktif()->orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-plan-index', compact(
            'data',
            'upcomingPosts',
            'overduePosts',
            'channels',
            'types',
            'statuses',
            'pillars',
            'brands',
            'pics',
            'active',
            'module',
            'route'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $channels = Channel::orderBy('name')->get();
        $types = ContentType::orderBy('name')->get();
        $statuses = ContentStatus::ordered()->get();
        $pillars = ContentPillar::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $pics = User::aktif()->orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-plan-create', compact(
            'channels',
            'types',
            'statuses',
            'pillars',
            'brands',
            'pics',
            'active',
            'module',
            'route'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $messages = [
            'title.required' => 'Mohon tuliskan judul content',
            'channel_id.required' => 'Mohon pilih channel/platform',
            'type_id.required' => 'Mohon pilih tipe content',
            'status_id.required' => 'Mohon pilih status content',
            'planned_post_date.required' => 'Mohon tentukan tanggal posting',
            'planned_post_date.date' => 'Format tanggal tidak valid',
        ];

        $this->validate($request, [
            'title' => 'required|max:255',
            'channel_id' => 'required|exists:tref_channels,id',
            'type_id' => 'required|exists:tref_content_types,id',
            'status_id' => 'required|exists:tref_content_statuses,id',
            'planned_post_date' => 'required|date',
        ], $messages);

        $item = new ContentPlan();
        $item->title = $request->title;
        $item->channel_id = $request->channel_id;
        $item->type_id = $request->type_id;
        $item->caption = $request->caption;
        $item->pillar_id = $request->pillar_id;
        $item->brand_id = $request->brand_id;
        $item->status_id = $request->status_id;
        $item->planned_post_date = $request->planned_post_date;
        $item->planned_post_time = $request->planned_post_time;
        $item->publish_date = $request->publish_date;
        $item->publish_time = $request->publish_time;
        $item->pic_id = $request->pic_id;
        $item->notes = $request->notes;
        $item->publish_proof_link = $request->publish_proof_link;
        $item->created_by = Auth::id();

        // Handle publish proof file upload
        if ($request->hasFile('publish_proof_file')) {
            $file = $request->file('publish_proof_file');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('content-plans/publish-proofs', $filename, 'public');
            $item->publish_proof_file = $filename;
        }

        $item->save();

        // Handle file uploads
        if ($request->hasFile('files')) {
            $this->handleFileUploads($item, $request->file('files'));
        }

        // Handle links
        if ($request->has('links') && is_array($request->links)) {
            $this->handleLinks($item, $request->links, $request->link_labels ?? []);
        }

        Session::flash('success', 'Content plan "' . $item->title . '" berhasil ditambahkan');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $data = ContentPlan::with(['channel', 'type', 'pillar', 'status', 'pic', 'files', 'creator', 'updater'])->find($id);
        
        if (!$data) {
            Session::flash('danger', 'Data content plan tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-plan-show', compact('data', 'active', 'module', 'route'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $data = ContentPlan::with('files')->find($id);
        
        if (!$data) {
            Session::flash('danger', 'Data content plan tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        $channels = Channel::orderBy('name')->get();
        $types = ContentType::orderBy('name')->get();
        $statuses = ContentStatus::ordered()->get();
        $pillars = ContentPillar::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $pics = User::aktif()->orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-plan-edit', compact(
            'data',
            'channels',
            'types',
            'statuses',
            'pillars',
            'brands',
            'pics',
            'active',
            'module',
            'route'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $messages = [
            'editTitle.required' => 'Mohon tuliskan judul content',
            'editChannelId.required' => 'Mohon pilih channel/platform',
            'editTypeId.required' => 'Mohon pilih tipe content',
            'editStatusId.required' => 'Mohon pilih status content',
            'editPlannedPostDate.required' => 'Mohon tentukan tanggal posting',
            'editPlannedPostDate.date' => 'Format tanggal tidak valid',
        ];

        $this->validate($request, [
            'editTitle' => 'required|max:255',
            'editChannelId' => 'required|exists:tref_channels,id',
            'editTypeId' => 'required|exists:tref_content_types,id',
            'editStatusId' => 'required|exists:tref_content_statuses,id',
            'editPlannedPostDate' => 'required|date',
        ], $messages);

        $item = ContentPlan::find($request->id);
        
        if (!$item) {
            Session::flash('danger', 'Data content plan tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        $old = $item->title;

        $item->title = $request->editTitle;
        $item->channel_id = $request->editChannelId;
        $item->type_id = $request->editTypeId;
        $item->caption = $request->editCaption;
        $item->pillar_id = $request->editPillarId;
        $item->brand_id = $request->editBrandId;
        $item->status_id = $request->editStatusId;
        $item->planned_post_date = $request->editPlannedPostDate;
        $item->planned_post_time = $request->editPlannedPostTime;
        $item->publish_date = $request->editPublishDate;
        $item->publish_time = $request->editPublishTime;
        $item->pic_id = $request->editPicId;
        $item->notes = $request->editNotes;
        $item->publish_proof_link = $request->editPublishProofLink;
        $item->updated_by = Auth::id();

        // Handle publish proof file upload
        if ($request->hasFile('editPublishProofFile')) {
            // Delete old file if exists
            if ($item->publish_proof_file) {
                Storage::disk('public')->delete('content-plans/publish-proofs/' . $item->publish_proof_file);
            }
            
            $file = $request->file('editPublishProofFile');
            $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('content-plans/publish-proofs', $filename, 'public');
            $item->publish_proof_file = $filename;
        }

        $item->save();

        // Handle new file uploads
        if ($request->hasFile('files')) {
            $this->handleFileUploads($item, $request->file('files'));
        }

        // Handle new links
        if ($request->has('links') && is_array($request->links)) {
            $this->handleLinks($item, $request->links, $request->link_labels ?? []);
        }

        // Handle deleted files
        if ($request->has('deleted_files') && is_array($request->deleted_files)) {
            $this->deleteFiles($request->deleted_files);
        }

        Session::flash('success', 'Data "' . $old . '" berhasil diubah' . ($old != $item->title ? ' menjadi "' . $item->title . '"' : ''));

        return redirect()->route($this->route . '.edit', ['id' => $item->id]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $item = ContentPlan::find($id);
        
        if (!$item) {
            Session::flash('danger', 'Data content plan tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        // Delete associated files
        foreach ($item->files as $file) {
            if ($file->is_file && $file->file_path) {
                $fullPath = storage_path('app/public/' . $file->file_path);
                if (File::exists($fullPath)) {
                    File::delete($fullPath);
                }
            }
        }

        // Delete publish proof file if exists
        if ($item->publish_proof_file) {
            Storage::disk('public')->delete('content-plans/publish-proofs/' . $item->publish_proof_file);
        }

        $name = $item->title;
        $item->delete();

        Session::flash('success', 'Data "' . $name . '" berhasil dihapus');

        return redirect()->route($this->route . '.index');
    }

    /**
     * Update status via form submission
     */
    public function updateStatus(Request $request)
    {
        $item = ContentPlan::find($request->content_plan_id);
        
        if (!$item) {
            Session::flash('danger', 'Data tidak ditemukan');
            return redirect()->route($this->route . '.index');
        }

        $item->status_id = $request->status_id;
        $item->updated_by = Auth::id();

        // Check if status is Published (by name)
        $status = ContentStatus::find($request->status_id);
        if ($status && $status->name === 'Published') {
            $item->publish_date = $request->publish_date;
            $item->publish_time = $request->publish_time;
            $item->publish_proof_link = $request->publish_proof_link;

            // Handle publish proof file upload
            if ($request->hasFile('publish_proof_file')) {
                // Delete old file if exists
                if ($item->publish_proof_file) {
                    Storage::disk('public')->delete('content-plans/publish-proofs/' . $item->publish_proof_file);
                }

                $file = $request->file('publish_proof_file');
                $extension = $file->getClientOriginalExtension();
                $filename = time() . '_' . uniqid() . '.' . $extension;
                $file->storeAs('content-plans/publish-proofs', $filename, 'public');
                $item->publish_proof_file = $filename;
            }
        }

        $item->save();

        Session::flash('success', 'Status berhasil diperbarui menjadi ' . ($status->name ?? '-'));
        return redirect()->route($this->route . '.index');
    }

    /**
     * Calendar view
     */
    public function calendar(Request $request)
    {
        $query = ContentPlan::with(['channel', 'type', 'pillar', 'status', 'pic']);

        // Filter by PIC
        if ($request->has('pic_id') && $request->pic_id != '') {
            $query->byPic($request->pic_id);
        }

        // Filter by Channel
        if ($request->has('channel_id') && $request->channel_id != '') {
            $query->byChannel($request->channel_id);
        }

        // Filter by Status
        if ($request->has('status_id') && $request->status_id != '') {
            $query->byStatus($request->status_id);
        }

        // Filter by Pillar
        if ($request->has('pillar_id') && $request->pillar_id != '') {
            $query->byPillar($request->pillar_id);
        }

        // Filter by Brand
        if ($request->has('brand_id') && $request->brand_id != '') {
            $query->where('brand_id', $request->brand_id);
        }

        // Filter by Type
        if ($request->has('type_id') && $request->type_id != '') {
            $query->where('type_id', $request->type_id);
        }

        // Filter by Has File/Link
        if ($request->has('has_file') && $request->has_file != '') {
            if ($request->has_file == '1') {
                $query->whereHas('files');
            } else {
                $query->whereDoesntHave('files');
            }
        }

        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $startDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $endDate = Carbon::createFromDate($year, $month, 1)->endOfMonth();

        $data = $query->whereBetween('planned_post_date', [$startDate, $endDate])
            ->orderBy('planned_post_date')
            ->orderBy('planned_post_time')
            ->get()
            ->groupBy(function($item) {
                return $item->planned_post_date->format('Y-m-d');
            });

        $channels = Channel::orderBy('name')->get();
        $types = ContentType::orderBy('name')->get();
        $statuses = ContentStatus::ordered()->get();
        $pillars = ContentPillar::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $pics = User::aktif()->orderBy('name')->get();

        $active = $this->active;
        $module = $this->module;
        $route = $this->route;

        return view('admin.digital-marketing.content-plan-calendar', compact(
            'data',
            'month',
            'year',
            'startDate',
            'endDate',
            'channels',
            'types',
            'statuses',
            'pillars',
            'brands',
            'pics',
            'active',
            'module',
            'route'
        ));
    }

    /**
     * Get edit form via AJAX
     */
    public function ajaxEdit(Request $request)
    {
        $data = ContentPlan::with('files')->find($request->id);
        
        if (!$data) {
            return response()->json(['success' => false, 'message' => 'Data tidak ditemukan']);
        }

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * Handle file uploads
     */
    private function handleFileUploads(ContentPlan $contentPlan, array $files)
    {
        $order = $contentPlan->files()->max('order') ?? 0;

        foreach ($files as $file) {
            if ($file && $file->isValid()) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('content-plans/' . $contentPlan->id, $fileName, 'public');

                ContentPlanFile::create([
                    'content_plan_id' => $contentPlan->id,
                    'type' => 'file',
                    'file_name' => $file->getClientOriginalName(),
                    'file_path' => $path,
                    'file_type' => $file->getMimeType(),
                    'order' => ++$order,
                ]);
            }
        }
    }

    /**
     * Handle links
     */
    private function handleLinks(ContentPlan $contentPlan, array $links, array $labels = [])
    {
        $order = $contentPlan->files()->max('order') ?? 0;

        foreach ($links as $index => $link) {
            if (!empty($link)) {
                ContentPlanFile::create([
                    'content_plan_id' => $contentPlan->id,
                    'type' => 'link',
                    'link' => $link,
                    'link_label' => $labels[$index] ?? null,
                    'order' => ++$order,
                ]);
            }
        }
    }

    /**
     * Delete files
     */
    private function deleteFiles(array $fileIds)
    {
        foreach ($fileIds as $fileId) {
            $file = ContentPlanFile::find($fileId);
            if ($file) {
                if ($file->is_file && $file->file_path) {
                    $fullPath = storage_path('app/public/' . $file->file_path);
                    if (File::exists($fullPath)) {
                        File::delete($fullPath);
                    }
                }
                $file->delete();
            }
        }
    }
}
