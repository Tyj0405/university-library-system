<?php

declare(strict_types=1);

namespace App\Entity\Book;

use App\Entity\Book\Alias\AliasSet;
use App\Entity\Book\Edition\EditionWork;
use App\Entity\Book\Identifier\IdentifierSet;
use App\Entity\Book\Work\WorkAuthor;
use App\Entity\Book\Work\WorkType;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class Work
{
    use SoftDeleteableEntity;
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(nullable: true)]
    public ?string $disambiguation;

    #[ORM\ManyToOne(targetEntity: WorkType::class, inversedBy: 'works')]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: true)]
    public ?WorkType $type;

    #[ORM\ManyToOne(targetEntity: Language::class, inversedBy: 'works')]
    #[ORM\JoinColumn(name: 'language_id', referencedColumnName: 'id', nullable: true)]
    public ?Language $language;

    #[ORM\OneToOne(targetEntity: AliasSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'alias_set_id', referencedColumnName: 'id')]
    public AliasSet $aliasSet;

    #[ORM\OneToOne(targetEntity: IdentifierSet::class, orphanRemoval: true)]
    #[ORM\JoinColumn(name: 'identifier_set_id', referencedColumnName: 'id', nullable: true)]
    public ?IdentifierSet $identifierSet;

    #[ORM\ManyToOne(targetEntity: Series::class, inversedBy: 'works')]
    #[ORM\JoinColumn(name: 'part_of_series_id', referencedColumnName: 'id', nullable: true)]
    public ?Series $partOfSeries;

    /** @var Collection<int, Edition> */
    #[ORM\OneToMany(targetEntity: EditionWork::class, mappedBy: 'work', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $editions;

    /** @var Collection<int, WorkAuthor> */
    #[ORM\OneToMany(targetEntity: WorkAuthor::class, mappedBy: 'work', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $authors;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->editions = new ArrayCollection();
        $this->authors = new ArrayCollection();
    }

}
