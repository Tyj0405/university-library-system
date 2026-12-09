<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class FacilityType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column]
    public string $name;

    #[ORM\Column(nullable: true)]
    public string $description;

    /** @var Collection<int, Facility> */
    #[ORM\OneToMany(targetEntity: Facility::class, mappedBy: 'type', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $facilities;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->facilities = new ArrayCollection();
    }
}
