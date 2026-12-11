<?php

declare(strict_types=1);

namespace App\Entity\Book\Author;

use App\Entity\Book\Author;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AuthorCredit
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: AuthorCreditSet::class, inversedBy: 'credits')]
    #[ORM\JoinColumn(name: 'set_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public AuthorCreditSet $set;

    #[ORM\Id]
    #[ORM\Column]
    public int $position;

    #[ORM\ManyToOne(targetEntity: Author::class, inversedBy: 'editionCredits')]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Author $author;

    #[ORM\Column]
    public string $name;

    #[ORM\Column]
    public string $joinPhrase;
}
