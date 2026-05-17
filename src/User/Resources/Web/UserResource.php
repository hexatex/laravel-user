<?php

namespace Hexatex\LaravelUser\User\Resources\Web;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'morph_class' => $this->getMorphClass(),
            'name' => $this->name,
            'created_at' => $this->created_at,
        ];
    }
}
