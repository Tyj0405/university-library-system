<?php

declare(strict_types=1);

namespace App\Entity\Book\Edition;

use App\Entity\Book\Edition;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class EditionStatus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    /** @var Collection<int, Edition> */
    #[ORM\OneToMany(targetEntity: Edition::class, mappedBy: 'status', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $editions;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->editions = new ArrayCollection();
    }
}
