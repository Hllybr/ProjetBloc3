<?php

namespace App\Dto;

use App\Enum\RolesInscription;

final readonly class UpdateRolesInscriptionDto
{
    public function __construct(
        public RolesInscription $status,
    ) {}
}
