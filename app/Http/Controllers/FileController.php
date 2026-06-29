<?php

namespace App\Http\Controllers;

use App\Models\Attachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class FileController extends Controller
{
    /**
     * Upload a file and link it to an attachable model.
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240|mimes:jpeg,png,jpg,pdf,zip,txt,doc,docx',
            'attachable_id' => 'required|integer',
            'attachable_type' => 'required|string',
        ]);

        $file = $request->file('file');
        $originalName = $file->getClientOriginalName();
        $extension = $file->getClientOriginalExtension();
        $slugName = Str::slug(pathinfo($originalName, PATHINFO_FILENAME));
        $finalName = $slugName . '_' . time() . '.' . $extension;

        // Store file in public disk
        $path = $file->storeAs('attachments', $finalName, 'public');

        $attachment = Attachment::create([
            'attachable_id' => $request->attachable_id,
            'attachable_type' => $request->attachable_type,
            'file_path' => $path,
            'name' => $originalName,
            'file_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Asset successfully synchronized with the digital vault.');
    }

    /**
     * Download a specific attachment.
     */
    public function download(Attachment $attachment)
    {
        // Simple security: Check if file exists
        if (!Storage::disk('public')->exists($attachment->file_path)) {
            abort(404, 'Asset node not found in repository.');
        }

        return Storage::disk('public')->download($attachment->file_path, $attachment->file_name);
    }

    /**
     * Purge an attachment from the vault.
     */
    public function destroy(Attachment $attachment)
    {
        // Only uploader or admin can delete
        if ($attachment->uploaded_by !== Auth::id() && Auth::user()->role->slug !== 'admin') {
            abort(403, 'Authority denied for asset purging.');
        }

        if (Storage::disk('public')->exists($attachment->file_path)) {
            Storage::disk('public')->delete($attachment->file_path);
        }

        $attachment->delete();

        return redirect()->back()->with('success', 'Asset node purged successfully.');
    }
}
