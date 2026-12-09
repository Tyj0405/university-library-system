<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EditionAuthorType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    #[ORM\Column]
    public string $linkPhrase;

    #[ORM\Column]
    public string $reverseLinkPhrase;

    /** @var Collection<int, EditionAuthor> */
    #[ORM\OneToMany(targetEntity: EditionAuthor::class, mappedBy: 'type', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $relationships;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->relationships = new ArrayCollection();
    }
}
