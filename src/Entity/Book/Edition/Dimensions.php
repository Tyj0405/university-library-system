<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
class Dimensions
{
    public function __construct(
        #[ORM\Column]
        public int $width,
        #[ORM\Column]
        public int $height,
        #[ORM\Column]
        public int $depth,
    )
    {
    }
}
