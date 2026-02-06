<?php

namespace App\Http\Controllers\Upload;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CKEditorController extends Controller
{
    /**
     * Upload image for CKEditor
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadImage(Request $request)
    {
        // CKEditor sends file as 'upload'
        if ($request->hasFile('upload')) {
            $file = $request->file('upload');

            // Validate file
            $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($file->getMimeType(), $allowedMimes)) {
                return response()->json([
                    'uploaded' => 0,
                    'error' => [
                        'message' => 'File type not allowed. Only JPG, PNG, GIF, and WebP are allowed.'
                    ]
                ]);
            }

            // Max 5MB
            if ($file->getSize() > 5 * 1024 * 1024) {
                return response()->json([
                    'uploaded' => 0,
                    'error' => [
                        'message' => 'File too large. Maximum size is 5MB.'
                    ]
                ]);
            }

            // Generate unique filename
            $extension = $file->getClientOriginalExtension();
            $filename = 'article_' . date('Ymd_His') . '_' . Str::random(8) . '.' . $extension;

            // Create directory if not exists
            $uploadPath = 'uploads/articles/' . date('Y/m');
            $fullPath = public_path($uploadPath);

            if (!file_exists($fullPath)) {
                mkdir($fullPath, 0755, true);
            }

            // Move file
            $file->move($fullPath, $filename);

            // Generate URL
            $url = url($uploadPath . '/' . $filename);

            // Return CKEditor compatible response
            // For CKEditor 4
            if ($request->has('CKEditorFuncNum')) {
                $funcNum = $request->input('CKEditorFuncNum');
                $message = 'Image uploaded successfully';

                return response("<script>window.parent.CKEDITOR.tools.callFunction({$funcNum}, '{$url}', '{$message}');</script>")
                    ->header('Content-Type', 'text/html');
            }

            // For CKEditor 4 JSON response
            return response()->json([
                'uploaded' => 1,
                'fileName' => $filename,
                'url' => $url
            ]);
        }

        return response()->json([
            'uploaded' => 0,
            'error' => [
                'message' => 'No file was uploaded.'
            ]
        ]);
    }
}
