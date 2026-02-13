<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Table extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_number',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function isAvailable()
    {
        return $this->status === 'available';
    }

    public function isOccupied()
    {
        return $this->status === 'occupied';
    }

    public function isReserved()
    {
        return $this->status === 'reserved';
    }

    public function isInactive()
    {
        return $this->status === 'inactive';
    }
}
