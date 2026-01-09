<?php


namespace TASK_MANAGEMENT_SYSTEM\App\Entities;

abstract class TeamMember
{
    protected ?int $id = null;
    protected string $username;
    protected string $email;
    protected int $teamId;
    protected string $passwordHash;
    protected string $createdAt;

    public function __construct(string $username, string $email, string $password, int $teamId)
    {
        $this->username = $username;
        $this->email = $email;
        $this->teamId = $teamId;
        $this->setPassword($password);
        $this->createdAt = date('Y-m-d H:i:s');
    }

    // Méthodes abstraites (permissions selon rôle)
    abstract public function canCreateProject(): bool;
    abstract public function canAssignTasks(): bool;
    abstract public function getRolePermissions(): array;

    // Méthodes concrètes pour le mot de passe
    public function setPassword(string $password): void
    {
        $this->passwordHash = password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->passwordHash);
    }

    // Getters de base
    public function getUsername(): string
    {
        return $this->username;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getTeamId(): int
    {
        return $this->teamId;
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}