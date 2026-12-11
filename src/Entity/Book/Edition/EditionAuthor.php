<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use App\Entity\Book\Author;
use App\Entity\Book\Edition;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EditionAuthor
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Edition::class, inversedBy: 'authors')]
    #[ORM\JoinColumn(name: 'edition_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Edition $edition;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Author::class, inversedBy: 'editions')]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Author $author;

    #[ORM\ManyToOne(targetEntity: EditionAuthorType::class, inversedBy: 'relationships')]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: false)]
    public EditionAuthorType $type;

    #[ORM\Id]
    #[ORM\Column]
    public int $sortOrder = 0;

    #[ORM\Column]
    public string $name;
}
