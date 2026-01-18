<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Perfilusuario extends Model
{
  protected $table = "perfilusuario";
  protected $primaryKey = 'idperfil';
  public $timestamps = false;
}