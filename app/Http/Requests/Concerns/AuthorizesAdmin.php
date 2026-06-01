<?php

namespace App\Http\Requests\Concerns;

use App\Enums\UserRole;

trait AuthorizesAdmin
{
    public function authorize(): bool
    {
        return $this->user()?->role === UserRole::Admin;
    }
}
