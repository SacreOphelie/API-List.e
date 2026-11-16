<?php

namespace App\Entity;

use App\Repository\ThemeRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ThemeRepository::class)]
class Theme
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    /**
     * @var Collection<int, ThemeImage>
     */
    #[ORM\OneToMany(targetEntity: ThemeImage::class, mappedBy: 'theme')]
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
            // set the owning side to null (unless already changed)
            if ($themeImage->getTheme() === $this) {
                $themeImage->setTheme(null);
            }
        }

        return $this;
    }
}
