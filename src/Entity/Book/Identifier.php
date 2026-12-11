<?php

declare(strict_types=1);

namespace App\Entity\Book;

use App\Entity\Book\Identifier\IdentifierType;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\UniqueConstraint(columns: ['type_id', 'value'])]
class Identifier
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\ManyToOne(targetEntity: IdentifierType::class, inversedBy: 'identifiers')]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: false)]
    public IdentifierType $type;

    #[ORM\ManyToOne(targetEntity: IdentifierSet::class, inversedBy: 'identifiers')]
    #[ORM\JoinColumn(name: 'set_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public IdentifierSet $set;

    #[ORM\Column]
    public string $value;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }
}
