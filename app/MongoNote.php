<?php

namespace App;

use Jenssegers\Mongodb\Eloquent\Model;

class MongoNote extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'mongo_notes';

    protected $fillable = [
        'title',
        'body',
    ];
}
