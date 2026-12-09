<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function index()
    {
        $documents = Document::with('user')->latest()->get();
        return view('documents.index', compact('documents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx,txt,png,jpg|max:10240',
        ]);

        $uploadedFile = $request->file('file');
        $path = $uploadedFile->store('documents', 'public');

        Document::create([
            'user_id' => Auth::id(),
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'file_path' => $path,
            'file_type' => strtoupper($uploadedFile->getClientOriginalExtension()),
        ]);

        return redirect()->route('documents.index')
            ->with('status', 'Document uploaded successfully!');
    }

    public function download(Document $document)
    {
        return Storage::disk('public')->download(
            $document->file_path,
            $document->title . '.' . strtolower($document->file_type)
        );
    }

    public function destroy(Document $document)
    {
        if ($document->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return redirect()->route('documents.index')
            ->with('status', 'Document removed.');
    }
}

