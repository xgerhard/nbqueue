<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OAuthProvider extends Model
{
    protected $fillable = ['name'];

    public function sessions()
    {
        return $this->hasMany('App\Models\OAuthSession', 'provider_id', 'id');
    }

    public function lastSession()
    {
        return $this->sessions()
            ->orderBy('created_at', 'desc')
            ->first();
    }
}
