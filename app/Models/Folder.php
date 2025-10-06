<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Folder extends Model
{
    protected $fillable = [
        'model_type',
        'model_id',
        'name',
        'collection',
        'description',
        'icon',
        'color',
        'is_protected',
        'password',
        'is_hidden',
        'is_favorite',
        'is_public',
        'has_user_access',
        'user_id',
        'user_type',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(FileUpload::class, 'folder_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Folder::class, 'model_id')->where('model_type', self::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'model_id')->where('model_type', self::class);
    }
}