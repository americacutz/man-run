<?php

class SolicitudAmistad extends Model
{
    protected $table = 'solicitudamistad';

    protected $fillable = [
        'usuario_emisor_id',
        'usuario_receptor_id',
        'estado',
    ];

    public function emisor()
    {
        return $this->belongsTo(User::class, 'usuario_emisor_id');
    }

    public function receptor()
    {
        return $this->belongsTo(User::class, 'usuario_receptor_id');
    }
}