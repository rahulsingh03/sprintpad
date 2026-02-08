<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Board extends Model
{
    use HasFactory;
    use SoftDeletes, HasFactory;

    protected $table = 'boards';

    public function lists(){
        return $this->hasMany(BoardList::class, 'board_id', 'id');
    }

    public function owner(){
        return $this->belongsTo(User::class, 'owner_id', 'id');
    }
}
