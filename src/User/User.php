<?php

namespace Hexatex\LaravelUser\User;

use Hexatex\LaravelMisc\Model;
use Hexatex\LaravelUser\User\Contracts\User as UserContract;
use Hexatex\LaravelMisc\User as BaseUser;

class User extends BaseUser implements UserContract
{
    protected $fillable = [
        'name',
        'email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
