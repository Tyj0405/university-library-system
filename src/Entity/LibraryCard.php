<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class LibraryCard
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\OneToOne(targetEntity: User::class, inversedBy:'libraryCard')]
    #[ORM\JoinColumn(name: 'user_id', referencedColumnName: 'id', nullable: false)]
    public User $user;

    #[ORM\Column]
    public string $cardHolderName;

    /** @var Collection<int, CardRenewal> */
    #[ORM\OneToMany(targetEntity: CardRenewal::class, mappedBy:'libraryCard', cascade: ['persist', 'remove'], orphanRemoval: true)]
    #[ORM\OrderBy(['createdAt' => 'ASC'])]
    public Collection $renewals;

    public function __construct()
    {
        $this->renewals = new ArrayCollection();
    }

    public function addRenewal(CardRenewal $renewal): void
    {
        if (!$this->renewals->contains($renewal)) {
            $this->renewals->add($renewal);
            $renewal->libraryCard = $this;
        }
    }

    public function removeRenewal(CardRenewal $renewal): void
    {
        if ($this->renewals->removeElement($renewal)) {
            // No need to remove the database record manually here.
        }
    }
}
