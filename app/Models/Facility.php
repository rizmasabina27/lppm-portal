<?php

namespace App\Models;

use App\Support\MediaStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
    ];

    public function imageUrl(): ?string
    {
        return MediaStorage::url($this->image);
    }

    public function deleteStoredImage(): void
    {
        MediaStorage::delete($this->image);
    }
}
