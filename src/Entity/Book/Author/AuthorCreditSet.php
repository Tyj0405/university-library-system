<?php

declare(strict_types=1);

namespace App\Entity\Book\Author;

use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AuthorCreditSet
{
    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\Column]
    public string $beginPhrase = '';

    /** @var Collection<int, AuthorCredit> */
    #[ORM\OneToMany(targetEntity: AuthorCredit::class, mappedBy: 'set', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $credits;
}
