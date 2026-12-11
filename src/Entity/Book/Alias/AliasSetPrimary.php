<?php

declare(strict_types=1);

namespace App\Entity\Book\Alias;

use App\Entity\Book\Alias;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AliasSetPrimary
{
    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: AliasSet::class, inversedBy: 'primary')]
    #[ORM\JoinColumn(name: 'set_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public AliasSet $set;

    #[ORM\OneToOne(targetEntity: Alias::class)]
    #[ORM\JoinColumn(name: 'alias_id', referencedColumnName: 'id', unique: true, nullable: false, onDelete: 'CASCADE')]
    public Alias $alias;
}
