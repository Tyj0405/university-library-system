<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use App\Entity\Book\Edition;
use App\Entity\Book\Work;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EditionWork
{
    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Edition::class, inversedBy: 'works')]
    #[ORM\JoinColumn(name: 'edition_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Edition $edition;

    #[ORM\Id]
    #[ORM\ManyToOne(targetEntity: Work::class, inversedBy: 'editions')]
    #[ORM\JoinColumn(name: 'work_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public Work $work;

    #[ORM\Id]
    #[ORM\Column]
    public int $sortOrder = 0;
}
