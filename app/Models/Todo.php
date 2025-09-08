<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model; // new namespace

class Todo extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'todos';

    protected $fillable = [
        'title',
        'description',
    ];
}



