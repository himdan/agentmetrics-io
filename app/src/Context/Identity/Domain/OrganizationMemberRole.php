<?php

namespace App\Context\Identity\Domain;

enum OrganizationMemberRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Viewer = 'viewer';
}
