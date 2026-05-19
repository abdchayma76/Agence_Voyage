<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    public function destination() {
    return $this->belongsTo(Destination::class);
  }
     protected $fillable = ['destination_id', 'name', 'description', 'stars', 'price', 'image'];
}
