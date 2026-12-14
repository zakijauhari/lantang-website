<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    use SoftDeletes;

    protected $table = 'media';

    protected $fillable = [
        'uuid', 'disk', 'directory', 'filename', 'original_name', 'mime_type', 'extension',
        'size_bytes', 'width', 'height', 'alt_text', 'caption', 'credit',
        'focal_point', 'conversions', 'checksum', 'uploaded_by', 'folder_id',
    ];

    protected function casts(): array
    {
        return [
            'size_bytes' => 'integer',
            'width' => 'integer',
            'height' => 'integer',
            'focal_point' => 'array',
            'conversions' => 'array',
        ];
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(MediaFolder::class, 'folder_id');
    }

    public function url(): string
    {
        $path = trim((string) $this->directory, '/').'/'.$this->filename;
        $disk = $this->disk ?: 'public';

        try {
            if (config("filesystems.disks.$disk")) {
                return Storage::disk($disk)->url($path);
            }
        } catch (\Throwable $e) {
            // Fallback to a local/public path assumption.
        }

        return asset('storage/'.ltrim($path, '/'));
    }
}
