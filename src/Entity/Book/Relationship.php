<?php

declare(strict_types=1);

namespace App\Entity\Book;

use App\Entity\Book\Relationship\RelationshipSet;
use App\Entity\Book\Relationship\RelationshipType;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Relationship
{
    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\ManyToOne(targetEntity: RelationshipType::class)]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id')]
    public RelationshipType $type;

    #[ORM\ManyToOne(targetEntity: RelationshipSet::class, inversedBy: 'sourceRelationships')]
    #[ORM\JoinColumn(name: 'source_set_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public RelationshipSet $sourceSet;

    #[ORM\ManyToOne(targetEntity: RelationshipSet::class, inversedBy: 'targetRelationships')]
    #[ORM\JoinColumn(name: 'target_set_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public RelationshipSet $targetSet;

    // TODO: maybe add unique
    #[ORM\Column]
    public int $relationshipOrder = 0;
}
