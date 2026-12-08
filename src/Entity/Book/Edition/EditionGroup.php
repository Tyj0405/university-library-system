<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use App\Entity\Book\Alias\AliasSet;
use App\Entity\Book\Author\AuthorCreditSet;
use App\Entity\Book\Edition;
use App\Entity\Book\Identifier\IdentifierSet;
use App\Entity\Book\Relationship\RelationshipSet;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class EditionGroup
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
    #[ORM\JoinColumn(name: 'alias_set_id', referencedColumnName: 'id', nullable: false)]
    public AliasSet $aliasSet;

    #[ORM\ManyToOne(targetEntity: EditionGroupType::class)]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: true)]
    public ?EditionGroupType $type;

    #[ORM\OneToOne(targetEntity: IdentifierSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'identifier_set_id', referencedColumnName: 'id', nullable: true)]
    public ?IdentifierSet $identifierSet;

    #[ORM\OneToOne(targetEntity: RelationshipSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'relationship_set_id', referencedColumnName: 'id', nullable: true)]
    public ?RelationshipSet $relationshipSet;

    #[ORM\OneToOne(targetEntity: AuthorCreditSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'author_credit_set_id', referencedColumnName: 'id', nullable: false)]
    public AuthorCreditSet $authorCreditSet;

    /** @var Collection<int, Edition> */
    #[ORM\OneToMany(targetEntity: Edition::class, mappedBy: 'group', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $editions;
}
