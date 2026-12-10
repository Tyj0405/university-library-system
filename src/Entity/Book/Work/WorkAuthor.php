<?php

declare(strict_types=1);

namespace App\Entity\Book\Work;

use App\Entity\Book\Author;
use App\Entity\Book\Work;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class WorkAuthor
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Work::class, inversedBy: 'authors')]
    #[ORM\JoinColumn(name: 'work_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Work $work;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Author::class, inversedBy: 'works')]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Author $author;

    #[ORM\ManyToOne(targetEntity: WorkAuthorType::class, inversedBy: 'relationships')]
    #[ORM\JoinColumn(name: 'type_id', referencedColumnName: 'id', nullable: false)]
    public WorkAuthorType $type;

    #[ORM\Id]
    #[ORM\Column]
    public int $sortOrder = 0;

    #[ORM\Column]
    public string $name;
}
