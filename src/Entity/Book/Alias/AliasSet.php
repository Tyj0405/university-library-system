<?php

declare(strict_types=1);

namespace App\Entity\Book\Alias;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AliasSet
{
    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\OneToOne(targetEntity: AliasSet::class)]
    #[ORM\JoinColumn(name: 'primary_id', referencedColumnName: 'id')]
    public Alias $primary;

    /** @var Collection<int, Alias> */
    #[ORM\OneToMany(targetEntity: Alias::class, mappedBy: 'set', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $aliases;
}
