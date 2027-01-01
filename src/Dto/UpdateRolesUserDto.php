<?php

namespace App\Dto;

use App\Enum\RolesUser;

final readonly class UpdateRolesUserDto
{
    public function __construct(
        public RolesUser $status,
    ) {}
}
