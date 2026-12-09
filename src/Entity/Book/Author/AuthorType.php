<?php

declare(strict_types=1);

namespace App\Entity\Book\Author;

use App\Entity\Book\Author;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AuthorType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    /** @var Collection<int, Author> */
    #[ORM\OneToMany(targetEntity: Author::class, mappedBy: 'type', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $authors;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->authors = new ArrayCollection();
    }
}
