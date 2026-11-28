<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ComplaintCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'description', 'requires_payment', 'is_active'];

    protected function casts(): array
    {
        return [
            'requires_payment' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function complaintTypes(): HasMany { return $this->hasMany(ComplaintType::class, 'category_id'); }
    public function complaints(): HasMany { return $this->hasMany(Complaint::class, 'category_id'); }
}
