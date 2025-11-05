<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class produto extends Model
{
    use HasFactory;
    public $timestamps = false; 
    protected $table = 'produto';
    protected $fillable = [
        'nome',
        'fornecedor',
        'preco',

    ];
}
