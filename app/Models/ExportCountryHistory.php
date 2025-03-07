<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExportCountryHistory extends Model
{
    protected $fillable = ['url_file', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
