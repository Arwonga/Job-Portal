<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $table = 'job_listings';

    protected $fillable = [
        'user_id', 
        'title', 
        'company_name', 
        'location', 
        'salary', 
        'type', 
        'description'
    ];

   public function applications()
    {
        return $this->hasMany(Application::class, 'job_listing_id');
    }
}