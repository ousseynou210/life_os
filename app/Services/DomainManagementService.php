<?php

namespace App\Services;

use App\Contracts\DomainManagementServiceInterface;
use App\Models\Domain;
use App\Models\Task;
use App\Models\User;

class DomainManagementService implements DomainManagementServiceInterface
{
    public function createForUser(User $user, array $data): Domain
    {
        $data['user_id'] = $user->id;
        $data['order_index'] = Domain::where('user_id', $user->id)->max('order_index') + 1;

        return Domain::create($data);
    }

    public function update(Domain $domain, array $data): Domain
    {
        $domain->update($data);

        return $domain->refresh();
    }

    public function delete(Domain $domain): void
    {
        Task::whereHas('goal', fn ($query) => $query->where('domain_id', $domain->id))->delete();
        $domain->goals()->delete();
        $domain->scheduleSlots()->delete();
        $domain->note()->delete();
        $domain->delete();
    }
}
