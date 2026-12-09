<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class FileSet
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    /** @var Collection<int, File> */
    #[ORM\OneToMany(targetEntity: File::class, mappedBy: 'set', cascade: ['persist', 'remove'], orphanRemoval: true)]
    public Collection $files;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
        $this->files = new ArrayCollection();
    }
}
