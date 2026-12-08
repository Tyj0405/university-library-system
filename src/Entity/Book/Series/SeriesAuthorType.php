<?php

declare(strict_types=1);

namespace App\Entity\Book\Series;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class SeriesAuthorType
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

    #[ORM\Column]
    public string $linkPhrase;

    #[ORM\Column]
    public string $reverseLinkPhrase;
}
