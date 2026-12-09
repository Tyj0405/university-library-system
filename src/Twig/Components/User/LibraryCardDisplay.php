<?php

declare(strict_types=1);

namespace App\Twig\Components\User;

use App\Entity\User;
use Symfony\UX\TwigComponent\Attribute\AsTwigComponent;

#[AsTwigComponent]
class LibraryCardDisplay
{
    public ?User $user = null;
}
