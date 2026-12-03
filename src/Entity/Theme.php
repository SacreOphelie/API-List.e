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
use Symfony\Component\Validator\Constraints as Assert;
use ApiPlatform\Metadata\Post;

// On autorise l'accès à l'API pour les entités Theme, avec les opérations GET et GET Collection
#[ApiResource(
    operations: [
        new Get(),
        new GetCollection(),
        new Post()
    ],
    // on autorise à lire les données
    normalizationContext: ['groups' => ['theme:read']],
    // on autorise à écrire les données
    denormalizationContext: ['groups' => ['theme:write']]
)]
#[ORM\Entity(repositoryClass: ThemeRepository::class)]
class Theme
{
    // ID
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['theme:read'])]
    private ?int $id = null;

    // Nom du thème
    #[ORM\Column(length: 100)]
    #[Groups(['theme:read', 'theme:write'])]
    // Sécurité : on ajoute des contraintes de validation pour le nom du thème
    #[Assert\NotBlank(message: "Le nom est obligatoire")]
    #[Assert\Length(max: 50, maxMessage: "50 caractères maximum")]
    private ?string $name = null;

    // Description du thème
    #[ORM\Column(type: Types::TEXT)]
    #[Groups(['theme:read', 'theme:write'])]
    #[Assert\NotBlank(message: "La description est obligatoire")]
    #[Assert\Length(max: 200, maxMessage: "200 caractères maximum")]
    private ?string $description = null;

    /**
     * @var Collection<int, ThemeImage>
     */
    #[ORM\OneToMany(targetEntity: ThemeImage::class, mappedBy: 'theme')]
    #[Groups(['theme:read', 'theme:write'])]
    private Collection $themeImages;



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
