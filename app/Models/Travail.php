<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Travail extends Model
{
    protected $table = 'travaux';
    protected $fillable = [
        'devis_id',
        'client_id',
        'title',
        'description',
        'price', // ✅ زيدها
        'status',
        'ouvrier_id',
    ];
    public function client()
{
        return $this->belongsTo(User::class, 'client_id');
}

    public function ouvrier()
    {
        return $this->belongsTo(User::class, 'ouvrier_id');
    }

    public function devis()
{
        return $this->belongsTo(Devis::class);
}

    //
}
