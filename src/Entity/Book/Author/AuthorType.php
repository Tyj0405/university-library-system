<?php

declare(strict_types=1);

namespace App\Entity\Book\Author;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AuthorType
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
