<?php

declare(strict_types=1);

namespace App\Entity\Book;

use App\Entity\Book;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class BookCondition
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    /** @var Collection<int, Book> */
    #[ORM\OneToMany(targetEntity: Book::class, mappedBy: 'condition', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $books;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->books = new ArrayCollection();
    }
}
