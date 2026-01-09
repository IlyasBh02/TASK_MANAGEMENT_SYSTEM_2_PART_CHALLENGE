<?php
// declare(strict_types=1);

namespace App\Entities;

class Developer extends TeamMember
{
    public function canCreateProject(): bool
    {
        return false; // un developer ne peut pas créer de projet
    }

    public function canAssignTasks(): bool
    {
        return false; // un developer ne peut pas assigner des tâches
    }

    public function getRolePermissions(): array
    {
        return ['work_on_tasks'];
    }
}
