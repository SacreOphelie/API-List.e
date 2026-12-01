<?php

namespace App\Entity;

use App\Repository\ThemeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\GetCollection;
use Symfony\Component\Serializer\Attribute\Groups;

// On autorise l'accès à l'API pour les entités Theme, avec les opérations GET et GET Collection
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection()
    ],
    normalizationContext: ['groups' => ['theme:read']],
)]
#[ORM\Entity(repositoryClass: ThemeRepository::class)]
class Theme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['theme:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups(['theme:read'])]
    private ?string $name = null;

    /**
     * @var Collection<int, ThemeImage>
     */
    #[ORM\OneToMany(targetEntity: ThemeImage::class, mappedBy: 'theme')]
    // #[Groups(['theme:read'])]
    private Collection $themeImages;

    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['theme:read'])]
    private ?string $description = null;

    public function __construct()
    {
        $this->themeImages = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    /**
     * @return Collection<int, ThemeImage>
     */
    public function getThemeImages(): Collection
    {
        return $this->themeImages;
    }

    public function addThemeImage(ThemeImage $themeImage): static
    {
        if (!$this->themeImages->contains($themeImage)) {
            $this->themeImages->add($themeImage);
            $themeImage->setTheme($this);
        }

        return $this;
    }

    public function removeThemeImage(ThemeImage $themeImage): static
    {
        if ($this->themeImages->removeElement($themeImage)) {
            // set the owning side to null (unless already changed)
            if ($themeImage->getTheme() === $this) {
                $themeImage->setTheme(null);
            }
        }

        return $this;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }
}
