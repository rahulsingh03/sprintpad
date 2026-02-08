<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BoardCard extends Model
{
    use SoftDeletes, HasFactory;

    protected $table = 'boards_cards';

    public function list(){
        return $this->belongsTo(BoardList::class, 'list_id', 'id');
    }

    public function owner(){
        return $this->belongsTo(User::class, 'creator_id', 'id');
    }

    public function board(){
        return $this->belongsTo(Board::class);
    }
}
