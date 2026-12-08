<?php

declare(strict_types=1);

namespace App\Entity\Book\Publisher;

use App\Entity\Book\Alias\AliasSet;
use App\Entity\Book\Edition\Edition;
use App\Entity\Book\Identifier\IdentifierSet;
use App\Entity\Book\Relationship\RelationshipSet;
use App\Entity\FileSet;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class Publisher
{
    use SoftDeleteableEntity;
    use TimestampableEntity;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\Column(nullable: true)]
    public ?string $disambiguation;

    #[ORM\OneToOne(targetEntity: AliasSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'alias_set_id', referencedColumnName: 'id')]
    public AliasSet $aliasSet;

    #[ORM\OneToOne(targetEntity: IdentifierSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'identifier_set_id', referencedColumnName: 'id', nullable: true)]
    public ?IdentifierSet $identifierSet;

    #[ORM\OneToOne(targetEntity: RelationshipSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'relationship_set_id', referencedColumnName: 'id', nullable: true)]
    public ?RelationshipSet $relationshipSet;

    #[ORM\ManyToOne(targetEntity: FileSet::class)]
    #[ORM\JoinColumn(name: 'image_set_id', referencedColumnName: 'id')]
    public FileSet $imageSet;

    /** @var Collection<int, Edition> */
    #[ORM\OneToMany(targetEntity: Edition::class, mappedBy: 'publisher')]
    public Collection $editions;
}
