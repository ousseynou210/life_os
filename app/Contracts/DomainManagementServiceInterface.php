<?php

namespace App\Contracts;

use App\Models\Domain;
use App\Models\User;

interface DomainManagementServiceInterface
{
    public function createForUser(User $user, array $data): Domain;

    public function update(Domain $domain, array $data): Domain;

    public function delete(Domain $domain): void;
}
