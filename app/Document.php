<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
	protected $fillable = [
        'user_id', 'name', 'document_type'
    ];

    protected $hidden = [
        'user_id', 'updated_at'
    ];
	
	public function getCreatedAtAttribute($date)
	{
		return \Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $date)->format('d-m-Y');
	}
	
	public function files() {
        return $this->hasMany('App\DocumentFiles');
    }
}
