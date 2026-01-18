<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Friendship extends Model
{
    protected $table = 'friendship';
    protected $fillable = ['idusuario', 'idamigo'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function friend()
    {
        return $this->belongsTo(User::class, 'idamigo');
    }
}