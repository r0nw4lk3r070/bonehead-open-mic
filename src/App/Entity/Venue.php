<?php

declare(strict_types=1);

namespace Bone\App\Entity;

use Bone\BoneDoctrine\Attributes\Visibility;
use Bone\BoneDoctrine\Traits\HasId;
use Bone\BoneDoctrine\Traits\HasName;
use Del\Form\Field\Attributes\Field;
use Del\Form\Traits\HasFormFields;
use Del\Traits\HasCountryTrait;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\HasLifecycleCallbacks]
class Venue
{
    use HasFormFields;
    use HasId;
    use HasName;

    #[ORM\Column(type: 'string', length: 255)]
    #[Field('required|string|max:255')]
    #[Visibility('all')]
    private string $description = '';

    #[ORM\Column(type: 'integer')]
    #[Field('required|integer')]
    #[Visibility('all')]
    private int $createdBy;

    use HasCountryTrait;

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): void
    {
        $this->description = $description;
    }

    public function getCreatedBy(): int
    {
        return $this->createdBy;
    }

    public function setCreatedBy(int $createdBy): void
    {
        $this->createdBy = $createdBy;
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'createdBy' => $this->createdBy,
        ];
    }
}
