<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model 
{
    public $userLevel;

    protected $fillable = [
        'provider',
        'provider_id',
        'name',
        'displayName'
    ];

    /**
     * YouTube display names are handles that already start with @, replies add their own
     *
     * @return string
    */
    public function getDisplayNameAttribute($strDisplayName)
    {
        return ltrim((string) $strDisplayName, '@');
    }

    public function channel()
    {
        return $this->hasOne('App\Models\Channel', 'user_id', 'id');
    }
}
