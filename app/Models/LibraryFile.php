<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class LibraryFile extends Model
{
    const DISK = 'local';
    const MIMES = 'pdf,doc,docx,ppt,pptx,xls,xlsx,txt,jpg,jpeg,png,zip';
    const MAX_KB = 20480;

    protected $fillable = ['section_id', 'title', 'description', 'path', 'original_name', 'size', 'uploaded_by'];

    protected static function booted()
    {
        // remove the stored file with the record
        static::deleted(function (LibraryFile $file) {
            Storage::disk(self::DISK)->delete($file->path);
        });
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getExtensionAttribute()
    {
        return strtolower(pathinfo($this->original_name, PATHINFO_EXTENSION));
    }

    public function getSizeLabelAttribute()
    {
        return $this->size >= 1048576 ? round($this->size / 1048576, 1) . ' MB' : max(1, round($this->size / 1024)) . ' KB';
    }

    /**
     * Who may download: admins, teachers of the section, its students and their parents.
     */
    public function canBeAccessedBy(User $user)
    {
        if ($user->isAdmin()) {
            return true;
        }
        if ($user->teacher) {
            return $user->teacher->sections()->where('sections.id', $this->section_id)->exists();
        }
        if ($user->student) {
            return $user->student->section_id === $this->section_id;
        }
        if ($user->guardian) {
            return $user->guardian->students()->where('section_id', $this->section_id)->exists();
        }

        return false;
    }
}
