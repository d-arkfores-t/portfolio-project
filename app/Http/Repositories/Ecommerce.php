<?php

namespace App\Http\Repositories;

use Faker\Factory;
use Illuminate\Support\Collection;

class Ecommerce
{
    public function getUserDetailsByEmail(string $email): Collection|false
    {
        return collect([
            'id' => Factory::create()->regexify('[A-Za-z0-9]{20}'),
            'email' => $email,
        ]);
    }

    public function createUser(Collection $userDetails): string|false
    {
        return Factory::create()->regexify('[A-Za-z0-9]{20}');
    }

    public function getUserDetails(string $id): Collection|false
    {
        return collect();
    }
}
