<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
	protected $fillable = [
        'user_id', 'name', 'document_type'
    ];

    protected $hidden = [
        'user_id', 'created_at', 'updated_at'
    ];
}
