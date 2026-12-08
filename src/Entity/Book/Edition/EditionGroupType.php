<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EditionGroupType
{
    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column]
    public string $description;
}
