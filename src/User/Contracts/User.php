<?php

namespace Hexatex\LaravelUser\User\Contracts;

use Hexatex\LaravelMisc\Contracts\Model;

/**
 * @param int $id
 * @param string $name
 * @param string $email
 * @param bool $email_verified_at
 * @param string $password
 * @param string $remember_token
 * @param Carbon|null $created_at
 * @param Carbon|null $updated_at
 */
interface User extends Model
{
    // todo
}
