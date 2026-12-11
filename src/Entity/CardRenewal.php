<?php

declare(strict_types=1);

namespace App\Entity;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class CardRenewal
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\ManyToOne(targetEntity: LibraryCard::class, inversedBy: 'renewals')]
    #[ORM\JoinColumn(name: 'library_card_id', referencedColumnName: 'user_id', nullable: false, onDelete: 'CASCADE')]
    public LibraryCard $libraryCard;

    #[ORM\Column]
    public DateTimeImmutable $expiresAt;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }
}
