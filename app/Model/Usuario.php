<?php

namespace App\Model;
use Illuminate\Foundation\Auth\ User as Authenticatable;

class Usuario extends Authenticatable
{
  protected $table = "usuario";
  protected $primaryKey = 'idusuario';
  public $timestamps = false;
  public $remember_token = false;
  
  protected $fillable = [
      'user', 'email', 'password', 'idrol', 'foto'
  ];

 public function amigos()
    {
        return $this->belongsToMany(Usuario::class, 'friendship', 'idusuario', 'idamigo')
            ->wherePivot('status', 1)
            ->withTimestamps();
    }

    public function amigopeticion()
    {
        return $this->belongsToMany(Usuario::class, 'friendship', 'idamigo', 'idusuario')
            ->wherePivot('status', 0)
            ->withTimestamps();
    }

    public function enviarsolicitud (Usuario $friend)
    {
        $this->amigopeticion()->attach($amigo->id, ['status' => 0]);
        $amigo->amigopeticion()->attach($this->id, ['status' => 1]);
    }

    public function aceptarsolicitudamistad(Usuario $friend)
    {
        $this->amigopeticion()->updateExistingPivot($amigo->id, ['status' => 1]);
        $amigo->amigos()->attach($this->id, ['status' => 1]);
    }
}