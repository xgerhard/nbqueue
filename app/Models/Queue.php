<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Queue extends Model 
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'is_open',
        'channel_id',
        'user_level',
        'max_users'
    ];

    public function channel()
    {
        return $this->hasOne('App\Models\Channel', 'id', 'channel_id');
    }

    public function queueUsers()
    {
        return $this->hasMany('App\Models\QueueUser', 'queue_id', 'id');
    }

    public function nextUsers($iLimit, $iUserLevel = 1, $bRandom = false)
    {
        return $this->queueUsers()
            ->where('user_level', '>=', $iUserLevel)
            ->when($bRandom, fn ($q) => $q->inRandomOrder(), fn ($q) => $q->orderBy('created_at'))
            ->limit($iLimit)
            ->get();
    }

    public function getUser($iUserId)
    {
        return $this->queueUsers()
            ->where('user_id', '=', $iUserId)
            ->first();
    }
}
