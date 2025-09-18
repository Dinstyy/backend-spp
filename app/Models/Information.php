<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Information extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'content',
        'picture',
        'category',
        'admin_id',
    ];

    protected $casts = [
        'category' => 'string',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class);
    }
}
