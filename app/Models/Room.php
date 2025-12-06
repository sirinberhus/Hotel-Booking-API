<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'hotel_id',
        'room_number',
        'type',
        'price',
        'status' 
    ];

    // Relationship: A Room belongs to a Hotel
    public function hotel() 
    {
        return $this->belongsTo(Hotel::class);
    }

    // Relationship: A Room has many Reservations
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    } 
}
