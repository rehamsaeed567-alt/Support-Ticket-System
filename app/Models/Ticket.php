<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
      protected $fillable = [
        'name',
        'email',
        'message',
        'ai_summary',
        'ai_category',
        'status',
    ];
   
}
