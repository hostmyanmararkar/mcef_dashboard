<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;

class TemporaryUploadController extends Controller
{
    public function uploadTemporary(Request $request)
    {
        $path = storage_path('tmp/uploads');
        try {
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        } catch (\Exception $e) {
        }
        $file = $request->file('file');
        $name = uniqid() . '_' . trim($file->getClientOriginalName());
        $file->move($path, $name);
        return response()->json(data: [
            'name'          => $name,
            'original_name' => $file->getClientOriginalName(),
        ]);
    }

    public function revertTemporaryUpload(Request $request)
    {
        $filename = $request->filename;
        $path = storage_path('tmp/uploads/' . $filename);

        if (File::exists($path)) {
            File::delete($path);
            return response()->json(['status' => 'File deleted successfully']);
        }
        // If the file doesn't exist, return an error response
        return response()->json(['error' => 'File not found'], 404);
    }
}
