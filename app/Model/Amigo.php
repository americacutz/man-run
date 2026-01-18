<?php
namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Amigo extends Model{
    protected $table = "amigo";
    protected $primaryKey = 'idamigo';
    public $timestamps = false;
}