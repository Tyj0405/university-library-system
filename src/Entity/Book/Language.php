<?php

declare(strict_types=1);

namespace App\Entity\Book;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Language
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true, options: ['collation' => 'utf8mb4_bin'])]
    public string $label;

    // https://en.wikipedia.org/wiki/List_of_ISO_639_language_codes
    #[ORM\Column(length: 2, unique: true, nullable: true, options: ['fixed' => true])]
    public ?string $isoCode1;

    #[ORM\Column(length: 3, unique: true, nullable: true, options: ['fixed' => true])]
    public ?string $isoCode2t;

    #[ORM\Column(length: 3, unique: true, nullable: true, options: ['fixed' => true])]
    public ?string $isoCode2b;

    #[ORM\Column(length: 3, unique: true, nullable: true, options: ['fixed' => true])]
    public ?string $isoCode3;

    /** @var Collection<int, Alias> */
    #[ORM\OneToMany(targetEntity: Alias::class, mappedBy: 'language', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $aliases;

    /** @var Collection<int, Work> */
    #[ORM\OneToMany(targetEntity: Work::class, mappedBy: 'language', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $works;

    /** @var Collection<int, Edition> */
    #[ORM\OneToMany(targetEntity: Edition::class, mappedBy: 'language', cascade: ['persist', 'remove'], fetch: 'EXTRA_LAZY')]
    public Collection $editions;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->aliases = new ArrayCollection();
        $this->works = new ArrayCollection();
        $this->editions = new ArrayCollection();
    }
}
