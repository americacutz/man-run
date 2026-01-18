<?php

namespace App\Model;
use Illuminate\Database\Eloquent\Model;

class Solicitudes extends Model
{
  protected $table = "solicitudes";

  protected $primaryKey = 'idsolicitud';

  public $timestamps = false;
}