<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Embeddable]
class Dimensions
{
    public function __construct(
        #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 2, nullable: true)]
        public ?string $widthMm = null,
        #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 2, nullable: true)]
        public ?string $heightMm = null,
        #[ORM\Column(type: Types::DECIMAL, precision: 6, scale: 2, nullable: true)]
        public ?string $depthMm = null,
    )
    {
    }
}
