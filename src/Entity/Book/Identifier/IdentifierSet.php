<?php

declare(strict_types=1);

namespace App\Entity\Book\Identifier;

use App\Entity\Book\Identifier;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class IdentifierSet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    /** @var Collection<int, Identifier> */
    #[ORM\OneToMany(targetEntity: Identifier::class, mappedBy: 'set', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $identifiers;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->identifiers = new ArrayCollection();
    }
}
