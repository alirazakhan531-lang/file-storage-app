<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Files;
use Illuminate\Support\Facades\Storage;

class FileController extends Controller
{
    // Upload File
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:jpg,jpeg,png,pdf,docx|max:2048',
        ]);

        $path = $request->file('file')->store('files');

        $file = Files::create([
            'user_id'   => auth()->id(),
            'file_name' => $request->file('file')->getClientOriginalName(),
            'file_path' => $path,
            'mime_type' => $request->file('file')->getClientMimeType(),
            'size'      => $request->file('file')->getSize(),
        ]);

        return response()->json(['message' => 'File uploaded successfully', 'file' => $file]);
    }

    // Fetch Files
    public function index()
    {
        return Files::where('user_id', auth()->id())->get();
    }

    // Download File
    public function download($id)
    {
        $file = Files::where('id', $id)
                    ->where('user_id', auth()->id())
                    ->first();

        if (!$file)
            return response()->json(['message' => 'File not found'], 404);

        if (!Storage::exists($file->file_path))
            return response()->json(['message' => 'File does not exist on server'], 404);

        return Storage::download($file->file_path, $file->file_name);
    }

    // Delete File
    public function destroy($id)
    {
        $file = Files::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        Storage::delete($file->file_path);
        $file->delete();
        return response()->json(['message' => 'File deleted successfully']);
    }
}

