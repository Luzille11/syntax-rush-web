<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningModule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LearningCmsController extends Controller
{
    public function index()
    {
        $modules = LearningModule::latest()->get();
        return view('admin.learning_cms', compact('modules'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip|max:10240',
        ]);

        $imagePath = null;
        if ($request->hasFile('cover_image')) {
            $imagePath = $request->file('cover_image')->store('learning_modules/covers', 'public');
        }

        $docPath = null;
        if ($request->hasFile('file_path')) {
            $docPath = $request->file('file_path')->store('learning_modules/files', 'public');
        }

        LearningModule::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'cover_image' => $imagePath,
            'file_path' => $docPath,
            'is_published' => $request->has('is_published'),
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('admin.cms')->with('success', 'Materi LKPD dan file asli berhasil ditambahkan.');
    }

    public function update(Request $request, LearningModule $learningModule)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'difficulty' => 'required|in:Mudah,Sedang,Sulit',
            'cover_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_path' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,zip|max:10240',
        ]);

        $imagePath = $learningModule->cover_image;
        if ($request->hasFile('cover_image')) {
            if ($imagePath && Storage::disk('public')->exists($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('cover_image')->store('learning_modules/covers', 'public');
        }

        $docPath = $learningModule->file_path;
        if ($request->hasFile('file_path')) {
            if ($docPath && Storage::disk('public')->exists($docPath)) {
                Storage::disk('public')->delete($docPath);
            }
            $docPath = $request->file('file_path')->store('learning_modules/files', 'public');
        }

        $learningModule->update([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'difficulty' => $validated['difficulty'],
            'cover_image' => $imagePath,
            'file_path' => $docPath,
            'is_published' => $request->has('is_published'),
        ]);

        return redirect()->route('admin.cms')->with('success', 'Materi LKPD berhasil diperbarui.');
    }

    public function togglePublish(LearningModule $learningModule)
    {
        $learningModule->update([
            'is_published' => !$learningModule->is_published,
        ]);

        $msg = $learningModule->is_published
            ? 'Materi berhasil di-share dan tampil di aplikasi.'
            : 'Materi ditarik dari tampilan aplikasi.';

        return redirect()->route('admin.cms')->with('success', $msg);
    }

    public function destroy(LearningModule $learningModule)
    {
        if ($learningModule->cover_image && Storage::disk('public')->exists($learningModule->cover_image)) {
            Storage::disk('public')->delete($learningModule->cover_image);
        }

        if ($learningModule->file_path && Storage::disk('public')->exists($learningModule->file_path)) {
            Storage::disk('public')->delete($learningModule->file_path);
        }

        $learningModule->delete();

        return redirect()->route('admin.cms')->with('success', 'Materi LKPD beserta file aslinya berhasil dihapus.');
    }
}