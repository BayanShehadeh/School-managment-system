<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesSectionsToUser;
use App\Models\LibraryFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LibraryController extends Controller
{
    use ScopesSectionsToUser;

    /**
     * Admins and teachers: upload form + files of the sections they can manage.
     * Students and parents: files of their (children's) sections.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $canUpload = $user->hasRole('admin', 'teacher');

        if ($canUpload) {
            $sections = $this->allowedSections($request);
            $sectionIds = $sections->pluck('id');
        } else {
            $sections = collect();
            $sectionIds = $user->student
                ? collect([$user->student->section_id])
                : optional($user->guardian)->students()->pluck('section_id') ?? collect();
        }

        $files = LibraryFile::with('section.grade', 'section.classroom', 'uploader')
            ->whereIn('section_id', $sectionIds)
            ->when($request->filled('section_id'), function ($q) use ($request) {
                $q->where('section_id', $request->query('section_id'));
            })
            ->latest()
            ->get();

        return view('library.index', compact('files', 'sections', 'canUpload'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'section_id' => ['required', 'integer'],
            'title' => ['required', 'string', 'max:191'],
            'description' => ['nullable', 'string', 'max:191'],
            'file' => [
                'required', 'file', 'mimes:' . LibraryFile::MIMES, 'max:' . LibraryFile::MAX_KB,
                // also check the extension itself: mimes alone trusts the declared content type
                function ($attribute, $value, $fail) {
                    if (!in_array(strtolower($value->getClientOriginalExtension()), explode(',', LibraryFile::MIMES), true)) {
                        $fail('نوع الملف غير مسموح. الأنواع المسموحة: ' . LibraryFile::MIMES);
                    }
                },
            ],
        ]);

        abort_unless($this->allowedSections($request)->contains('id', $data['section_id']), 403);

        $upload = $request->file('file');
        LibraryFile::create([
            'section_id' => $data['section_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'path' => $upload->store('library', LibraryFile::DISK),
            'original_name' => $upload->getClientOriginalName(),
            'size' => $upload->getSize(),
            'uploaded_by' => $request->user()->id,
        ]);

        return back()->with('success', 'تم رفع الملف بنجاح');
    }

    public function download(Request $request, LibraryFile $file)
    {
        abort_unless($file->canBeAccessedBy($request->user()), 403);

        return Storage::disk(LibraryFile::DISK)->download($file->path, $file->original_name);
    }

    public function destroy(Request $request, LibraryFile $file)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || $file->uploaded_by === $user->id, 403);

        $file->delete();

        return back()->with('success', 'تم حذف الملف');
    }
}
