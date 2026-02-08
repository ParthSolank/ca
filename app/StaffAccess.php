<?php

namespace App;

use Jenssegers\Mongodb\Eloquent\Model;

class StaffAccess extends Model
{
    protected $fillable = [
        'user_id', 'client_id', 'document_type'
    ];
}
