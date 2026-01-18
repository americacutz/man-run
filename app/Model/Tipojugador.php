<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Tipojugador extends Model
{
  protected $table = "tipojugador";
  protected $primaryKey = 'idtipojugador';
  public $timestamps = false;
}