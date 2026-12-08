<?php

declare(strict_types=1);

namespace App\Entity\Book\Work;

use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;

#[Gedmo\Tree(type: 'nested')]
#[ORM\Entity]
class WorkType
{
    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column(unique: true)]
    public string $label;

    #[ORM\Column(length: 1024)]
    public string $description;

    #[Gedmo\TreeLeft]
    #[ORM\Column(name: 'lft', type: Types::INTEGER)]
    public int $lft;

    #[Gedmo\TreeRight]
    #[ORM\Column(name: 'rgt', type: Types::INTEGER)]
    public int $rgt;

    #[Gedmo\TreeParent]
    #[ORM\ManyToOne(targetEntity: WorkType::class, inversedBy: 'children')]
    #[ORM\JoinColumn(name: 'parent_id', referencedColumnName: 'id', nullable: true, onDelete: 'CASCADE')]
    public ?WorkType $parent;

    /**
     * @var Collection<int, WorkType>
     */
    #[ORM\OneToMany(targetEntity: WorkType::class, mappedBy: 'parent', cascade: ['persist', 'remove'])]
    #[ORM\OrderBy(['left' => 'ASC'])]
    public Collection $children;
}
