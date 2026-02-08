<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoardList extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'boards_lists';

    public function board(){
        return $this->belongsTo(Board::class);
    }

    public function cards(){
        return $this->hasMany(BoardCard::class, 'list_id', 'id');
    }

    public function owner(){
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

}
