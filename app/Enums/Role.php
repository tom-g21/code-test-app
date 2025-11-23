<?php

namespace App\Enums;

enum Role: string
{
    case SYSTEM_ADMIN = 'system_admin';
    case TEAM_ADMIN = 'team_admin';
    case TEAM_MEMBER = 'team_member';

    public function label(): string
    {
        return match($this) {
            self::SYSTEM_ADMIN => 'System Admin',
            self::TEAM_ADMIN => 'Team Admin',
            self::TEAM_MEMBER => 'Team Member',
        };
    }
}