<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class FacilityType
{

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column]
    public string $name;

    #[ORM\Column(nullable: true)]
    public string $description;

    /** @var Collection<int, Facility> */
    #[ORM\OneToMany(targetEntity: Facility::class, mappedBy: 'facilityType', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $facilities;



}
