<?php

declare(strict_types=1);

namespace App\Entity\Book\Author;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class AuthorCreditSet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column]
    public string $beginPhrase;

    /** @var Collection<int, AuthorCredit> */
    #[ORM\OneToMany(targetEntity: AuthorCredit::class, mappedBy: 'set', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $credits;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->credits = new ArrayCollection();
    }
}
