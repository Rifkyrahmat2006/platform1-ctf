<?php

namespace App\Http\Controllers\Admin\Sales;

use App\Http\Controllers\Controller;
use App\Models\Sales\Product;
use App\Models\Sales\ProductDocumentation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class DocumentationController extends Controller
{
    private $active;
    private $route;

    public function __construct()
    {
        $this->active = 'Dokumentasi Produk';
        $this->route = 'sales.documentation';
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = ProductDocumentation::with('product')->orderBy('created_at', 'desc')->get();
        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.documentation-index', compact('data', 'active', 'route'));
    }

    /**
     * Display the create form.
     */
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $active = $this->active;
        $route = $this->route;

        return view('admin.sales.documentation-form', compact('products', 'active', 'route'));
    }

    /**
     * Store a newly created documentation in storage.
     */
    public function store(Request $request)
    {
        $route = $this->route;

        $validated = $request->validate([
            'product_id' => 'required|exists:tm_products,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document_type' => 'required|in:pdf,word,video,image,other',
            'file' => 'required|file|max:102400', // 100MB
            'is_published' => 'nullable|boolean',
        ], [
            'product_id.required' => 'Produk harus dipilih',
            'product_id.exists' => 'Produk tidak ditemukan',
            'title.required' => 'Judul dokumen harus diisi',
            'title.max' => 'Judul dokumen maksimal 255 karakter',
            'document_type.required' => 'Tipe dokumen harus dipilih',
            'document_type.in' => 'Tipe dokumen tidak valid',
            'file.required' => 'File harus diunggah',
            'file.file' => 'File tidak valid',
            'file.max' => 'Ukuran file maksimal 100MB',
        ]);

        try {
            $file = $request->file('file');

            $slug = $this->generateUniqueSlug($validated['title']);
            $titleSlug = Str::slug($validated['title']) ?: 'document';
            $storedFileName = time() . '_' . $titleSlug . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('documentation', $storedFileName, 'public');

            ProductDocumentation::create([
                'product_id' => $validated['product_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'description' => $validated['description'] ?? null,
                'document_type' => $validated['document_type'],
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'is_published' => $request->boolean('is_published'),
            ]);

            return redirect()->route($route . '.index')
                ->with('success', 'Dokumentasi berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menambahkan dokumentasi: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing documentation.
     */
    public function edit($id)
    {
        $documentation = ProductDocumentation::findOrFail($id);
        $products = Product::where('is_active', true)->orderBy('name')->get();
        $active = $this->active;
        $route = $this->route;

        // Check if request expects JSON (for AJAX/modal)
        if (request()->wantsJson() || request()->header('Accept') === 'application/json') {
            return response()->json($documentation->load('product'));
        }

        return view('admin.sales.documentation-form', compact('documentation', 'products', 'active', 'route'));
    }

    /**
     * Update documentation in storage.
     */
    public function update(Request $request, $id)
    {
        $route = $this->route;

        $documentation = ProductDocumentation::findOrFail($id);

        $validated = $request->validate([
            'product_id' => 'required|exists:tm_products,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'document_type' => 'required|in:pdf,word,video,image,other',
            'file' => 'nullable|file|max:102400', // 100MB
            'is_published' => 'nullable|boolean',
        ], [
            'product_id.required' => 'Produk harus dipilih',
            'product_id.exists' => 'Produk tidak ditemukan',
            'title.required' => 'Judul dokumen harus diisi',
            'title.max' => 'Judul dokumen maksimal 255 karakter',
            'document_type.required' => 'Tipe dokumen harus dipilih',
            'document_type.in' => 'Tipe dokumen tidak valid',
            'file.file' => 'File tidak valid',
            'file.max' => 'Ukuran file maksimal 100MB',
        ]);

        try {
            $data = [
                'product_id' => $validated['product_id'],
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title'], $documentation->id),
                'description' => $validated['description'] ?? null,
                'document_type' => $validated['document_type'],
                'is_published' => $request->boolean('is_published'),
            ];

            // Handle new file upload
            if ($request->hasFile('file')) {
                if ($documentation->file_path && Storage::disk('public')->exists($documentation->file_path)) {
                    Storage::disk('public')->delete($documentation->file_path);
                }

                $file = $request->file('file');
                $titleSlug = Str::slug($validated['title']) ?: 'document';
                $storedFileName = time() . '_' . $titleSlug . '.' . $file->getClientOriginalExtension();
                $filePath = $file->storeAs('documentation', $storedFileName, 'public');

                $data = array_merge($data, [
                    'file_path' => $filePath,
                    'file_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                ]);
            }

            $documentation->update($data);

            return redirect()->route($route . '.index')
                ->with('success', 'Dokumentasi berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal memperbarui dokumentasi: ' . $e->getMessage());
        }
    }

    /**
     * Delete documentation from storage.
     */
    public function destroy($id)
    {
        $route = $this->route;
        try {
            $documentation = ProductDocumentation::findOrFail($id);
            $title = $documentation->title;

            // Delete file
            if (Storage::disk('public')->exists($documentation->file_path)) {
                Storage::disk('public')->delete($documentation->file_path);
            }

            $documentation->delete();

            return redirect()->route($route . '.index')
                ->with('success', 'Dokumentasi "' . $title . '" berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus dokumentasi: ' . $e->getMessage());
        }
    }

    /**
     * View documentation file in browser (inline).
     */
    public function view($id)
    {
        try {
            $documentation = ProductDocumentation::findOrFail($id);

            if (!Storage::disk('public')->exists($documentation->file_path)) {
                abort(404, 'File tidak ditemukan');
            }

            $fullPath = Storage::disk('public')->path($documentation->file_path);
            $mimeType = $documentation->mime_type ?: 'application/octet-stream';

            return response()->file($fullPath, [
                'Content-Type' => $mimeType,
                'Content-Disposition' => 'inline; filename="' . $documentation->file_name . '"'
            ]);
        } catch (\Exception $e) {
            abort(404, 'File tidak ditemukan: ' . $e->getMessage());
        }
    }

    /**
     * Download documentation file.
     */
    public function download($id)
    {
        try {
            $documentation = ProductDocumentation::findOrFail($id);

            if (!Storage::disk('public')->exists($documentation->file_path)) {
                return back()->with('error', 'File tidak ditemukan');
            }

            $fullPath = Storage::disk('public')->path($documentation->file_path);

            return response()->download(
                $fullPath,
                $documentation->file_name,
                $documentation->mime_type ? ['Content-Type' => $documentation->mime_type] : []
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengunduh file: ' . $e->getMessage());
        }
    }

    /**
     * Generate unique slug for documentation title.
     */
    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: Str::random(8);
        $slug = $baseSlug;
        $counter = 1;

        while (
            ProductDocumentation::where('slug', $slug)
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return Str::limit($slug, 255, '');
    }
}
