<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FileUpload extends Model
{
    protected $fillable = [
        'folder_id',
        'name',
        'path',
        'mime_type',
        'size',
    ];

    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }
}