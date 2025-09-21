<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status'
    ];

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'pendiente' => 'badge-warning',
            'progreso' => 'badge-info',
            'completada' => 'badge-success'
        ];

        return $badges[$this->status] ?? 'badge-secondary';
    }
}
