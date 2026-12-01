<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $user_id
 */
class SupportTicket extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'hardware' => 'Hardware',
        'software' => 'Software',
        'red' => 'Red',
        'otros' => 'Otros',
    ];

    public const PRIORITIES = [
        'baja' => 'Baja',
        'media' => 'Media',
        'alta' => 'Alta',
    ];

    public const STATUSES = [
        'pendiente' => 'Pendiente',
        'en_proceso' => 'En proceso',
        'resuelto' => 'Resuelto',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'priority',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
