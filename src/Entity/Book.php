<?php

declare(strict_types=1);

namespace App\Entity;

use App\Entity\Book\BookCondition;
use App\Entity\Book\Edition;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\SoftDeleteable\Traits\SoftDeleteableEntity;
use Gedmo\Timestampable\Traits\TimestampableEntity;

#[ORM\Entity]
class Book
{
    use SoftDeleteableEntity;
    use TimestampableEntity;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public readonly ?int $id;

    #[ORM\Column(nullable: true)]
    public ?string $comment;

    #[ORM\Column(nullable: true)]
    public ?string $shelfLocation;

    #[ORM\ManyToOne(targetEntity: Edition::class)]
    #[ORM\JoinColumn(name: 'edition_id', referencedColumnName: 'id')]
    public Edition $edition;

    #[ORM\ManyToOne(targetEntity: BookCondition::class)]
    #[ORM\JoinColumn(name: 'condition_id', referencedColumnName: 'id')]
    public BookCondition $condition;

    #[ORM\ManyToOne(targetEntity: FileSet::class)]
    #[ORM\JoinColumn(name: 'image_set_id', referencedColumnName: 'id')]
    public ?FileSet $imageSet;

    // TODO: join borrow id
//    #[ORM\OneToOne(targetEntity: Borrow::class)]
//    #[ORM\JoinColumn(name: 'current_borrow_id', referencedColumnName: 'id')]
//    public ?Borrow $currentBorrow;
}
