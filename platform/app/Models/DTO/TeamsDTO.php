<?php

namespace App\Models\DTO;


use App\Models\Organization;
use App\Models\Status;
use App\Models\Team;
use App\Models\TeamsEngineer;
use App\Models\TeamsOrganization;
use App\Models\User;

class TeamsDTO
{
    /**
     * @var \App\Models\Team
     */
    public Team $teams;

    /**
     * @var \App\Models\User
     */
    public User $employees;

    /**
     * @var \App\Models\TeamsEngineer
     */
    public TeamsEngineer $teamsEngineer;

    /**
     * @var \App\Models\TeamsOrganization
     */
    public TeamsOrganization $teamsOrganizations;

    /**
     * @var \App\Models\Organization
     */
    public Organization $organization;

    /**
     * @var \App\Models\Status
     */
    public Status $statuses;

    public function __construct()
    {
        $this->teams              = new Team();
        $this->employees          = new User();
        $this->statuses           = new Status();
        $this->teamsEngineer      = new TeamsEngineer();
        $this->teamsOrganizations = new TeamsOrganization();
        $this->organization       = new Organization();
    }
}
