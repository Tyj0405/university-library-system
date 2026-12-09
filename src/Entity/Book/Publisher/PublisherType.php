<?php

declare(strict_types=1);

namespace App\Entity\Book\Publisher;

use App\Entity\Book\Publisher;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class PublisherType
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    /** @var Collection<int, Publisher> */
    #[ORM\OneToMany(targetEntity: Publisher::class, mappedBy: 'type', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $publishers;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->publishers = new ArrayCollection();
    }
}
