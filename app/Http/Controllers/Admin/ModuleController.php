<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ModuleController extends Controller
{
    public function index()
    {
        $modules = StudyModule::latest()->get();

        return view('admin.modules.index', compact('modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:SKD,TWK,TIU,TKP',
            'description' => 'nullable|string',
            'pdf_file' => 'nullable|file|mimes:pdf|max:15360',
            'external_url' => 'nullable|url|max:500',
            'is_free' => 'nullable|boolean',
        ]);

        if (! $request->hasFile('pdf_file') && empty($validated['external_url'])) {
            return back()
                ->withInput()
                ->withErrors(['pdf_file' => 'Unggah minimal satu file PDF atau isi tautan materi (Google Drive/YouTube).']);
        }

        $filePath = null;
        $originalName = null;

        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $originalName = $file->getClientOriginalName();
            $filePath = $file->store('modules', 'public');
        }

        StudyModule::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'description' => $validated['description'] ?? null,
            'file_path' => $filePath,
            'original_filename' => $originalName,
            'external_url' => $validated['external_url'] ?? null,
            'is_free' => $request->boolean('is_free'),
        ]);

        return redirect()
            ->route('admin.modules.index')
            ->with('success', 'Modul belajar berhasil ditambahkan.');
    }

    public function destroy(StudyModule $module)
    {
        if ($module->file_path && Storage::disk('public')->exists($module->file_path)) {
            Storage::disk('public')->delete($module->file_path);
        }

        $module->delete();

        return back()->with('success', 'Modul berhasil dihapus.');
    }
}