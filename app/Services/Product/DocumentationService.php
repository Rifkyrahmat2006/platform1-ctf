<?php

namespace App\Services\Product;

use App\Models\Sales\ProductDocumentation;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DocumentationService
{
    /**
     * Upload product documentation
     */
    public function uploadDocumentation(
        int $productId,
        array $fileData,
        array $documentationData
    ): ProductDocumentation {
        // Store file
        $file = $fileData['file'];
        $path = Storage::disk('local')->putFile(
            'product-documentation/' . $productId,
            $file
        );

        // Generate slug if not provided
        $slug = $documentationData['slug'] ?? $this->generateSlug($documentationData['title']);

        $documentation = ProductDocumentation::create([
            'product_id' => $productId,
            'title' => $documentationData['title'],
            'slug' => $slug,
            'description' => $documentationData['description'] ?? null,
            'document_type' => $documentationData['document_type'] ?? 'other',
            'file_path' => $path,
            'file_name' => $file->getClientOriginalName(),
            'mime_type' => $file->getMimeType(),
            'file_size' => $file->getSize(),
            'version_label' => $documentationData['version_label'] ?? '1.0',
            'is_published' => $documentationData['is_published'] ?? true,
        ]);

        return $documentation;
    }

    /**
     * Get all documentation for a product
     */
    public function getProductDocumentation(int $productId, bool $onlyPublished = true): Collection
    {
        $query = ProductDocumentation::where('product_id', $productId);

        if ($onlyPublished) {
            $query->published();
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    /**
     * Get documentation by type
     */
    public function getDocumentationByType(int $productId, string $type): Collection
    {
        return ProductDocumentation::where('product_id', $productId)
            ->ofType($type)
            ->published()
            ->get();
    }

    /**
     * Get documentation details
     */
    public function getDocumentationDetails(int $documentationId): ?ProductDocumentation
    {
        return ProductDocumentation::find($documentationId);
    }

    /**
     * Update documentation metadata
     */
    public function updateDocumentation(ProductDocumentation $doc, array $data): ProductDocumentation
    {
        if (isset($data['is_published'])) {
            $doc->is_published = $data['is_published'];
        }

        if (isset($data['version_label'])) {
            $doc->version_label = $data['version_label'];
            $doc->version_number = (int)explode('.', $data['version_label'])[0];
        }

        if (isset($data['description'])) {
            $doc->description = $data['description'];
        }

        $doc->save();

        return $doc;
    }

    /**
     * Delete documentation and its file
     */
    public function deleteDocumentation(ProductDocumentation $doc): bool
    {
        // Delete file from storage
        if ($doc->file_path && Storage::disk('local')->exists($doc->file_path)) {
            Storage::disk('local')->delete($doc->file_path);
        }

        return $doc->delete();
    }

    /**
     * Get documentation file path
     */
    public function getFilePath(ProductDocumentation $doc): string
    {
        return Storage::disk('local')->path($doc->file_path);
    }

    /**
     * Generate documentation slug
     */
    private function generateSlug(string $title): string
    {
        $slug = str_replace(' ', '-', strtolower($title));
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug);

        $originalSlug = $slug;
        $count = 1;

        while (ProductDocumentation::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }

    /**
     * Search documentation
     */
    public function searchDocumentation(string $query): Collection
    {
        return ProductDocumentation::where('published', true)
            ->where(function ($q) use ($query) {
                $q->where('title', 'like', "%$query%")
                    ->orWhere('description', 'like', "%$query%");
            })
            ->with('product')
            ->get();
    }
}
