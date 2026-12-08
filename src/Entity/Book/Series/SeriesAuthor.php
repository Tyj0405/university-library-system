<?php

declare(strict_types=1);

namespace App\Entity\Book\Series;

use App\Entity\Book\Author;

use App\Entity\Book\Series;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class SeriesAuthor
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Series::class, inversedBy: 'authors')]
    #[ORM\JoinColumn(name: 'series_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public Series $series;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Author::class, inversedBy: 'series')]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    public Author $author;

    #[ORM\ManyToOne(targetEntity: SeriesAuthorType::class)]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: false)]
    public SeriesAuthorType $type;

    #[ORM\Id]
    #[ORM\Column]
    public int $sortOrder = 0;

    #[ORM\Column]
    public string $name;
}
