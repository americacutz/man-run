<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Amigos extends Model
{
  protected $table = "amigos";

  protected $primaryKey = 'idamigo';

  public $timestamps = false;
}