<?php

declare(strict_types=1);

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Gedmo\Mapping\Annotation as Gedmo;
use Gedmo\Timestampable\Traits\TimestampableEntity;
use Gedmo\Uploadable\Mapping\Validator;

#[ORM\Entity]
#[Gedmo\Uploadable(
    filenameGenerator: Validator::FILENAME_GENERATOR_SHA1
)]
class File
{
    use TimestampableEntity;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    public ?int $id;

    #[ORM\Column]
    public string $filename;

    #[ORM\Column]
    #[Gedmo\UploadableFilePath]
    public string $path;

    #[ORM\Column]
    #[Gedmo\UploadableFileMimeType]
    public string $mimetype;

    #[ORM\Column(type: Types::DECIMAL, precision: 10)]
    #[Gedmo\UploadableFileSize]
    public string $bytes;

    #[ORM\ManyToOne(targetEntity: FileSet::class, inversedBy: 'files')]
    #[ORM\JoinColumn(name: 'set_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    public FileSet $set;

    public function __construct(?int $id = null)
    {
        $this->id = $id;
    }
}
