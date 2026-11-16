<?php

namespace App\Entity;

use App\Repository\WishlistRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: WishlistRepository::class)]
class Wishlist
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    #[ORM\Column]
    private ?bool $isPublic = false;

    #[ORM\Column(type: Types::DATE_MUTABLE, nullable: true)]
    private ?\DateTime $eventDate = null;

    #[ORM\Column(type: Types::TIME_MUTABLE, nullable: true)]
    private ?\DateTime $eventTime = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $eventLocation = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $information = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $updatedAt = null;

    #[ORM\ManyToOne(inversedBy: 'wishlists')]
    // Supprimer les listes si un utilisateur est supprimé
    #[ORM\JoinColumn(nullable: false,onDelete: 'CASCADE')]
    private ?User $owner = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Theme $theme = null;

    #[ORM\ManyToOne]
    // Si l'image de couverture est supprimée, définir la valeur sur null
    #[ORM\JoinColumn(nullable: false,onDelete: 'SET NULL')]
    private ?ThemeImage $coverImage = null;

    #[ORM\Column]
    private ?bool $showGift = false;

    /**
     * @var Collection<int, Gift>
     */
    #[ORM\OneToMany(targetEntity: Gift::class, mappedBy: 'wishlist')]
    private Collection $gifts;

    /**
     * @var Collection<int, User>
     */
    #[ORM\ManyToMany(targetEntity: User::class)]
    #[ORM\JoinTable(name: 'wishlist_share')]
    #[ORM\JoinColumn(name: 'wishlist_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    #[ORM\InverseJoinColumn(name: 'user_id', referencedColumnName: 'id', onDelete: 'CASCADE')]
    private Collection $share;

    public function __construct()
    {
        $this->gifts = new ArrayCollection();
        $this->share = new ArrayCollection();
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

    public function isPublic(): ?bool
    {
        return $this->isPublic;
    }

    public function setIsPublic(bool $isPublic): static
    {
        $this->isPublic = $isPublic;

        return $this;
    }

    public function getEventDate(): ?\DateTime
    {
        return $this->eventDate;
    }

    public function setEventDate(?\DateTime $eventDate): static
    {
        $this->eventDate = $eventDate;

        return $this;
    }

    public function getEventTime(): ?\DateTime
    {
        return $this->eventTime;
    }

    public function setEventTime(?\DateTime $eventTime): static
    {
        $this->eventTime = $eventTime;

        return $this;
    }

    public function getEventLocation(): ?string
    {
        return $this->eventLocation;
    }

    public function setEventLocation(?string $eventLocation): static
    {
        $this->eventLocation = $eventLocation;

        return $this;
    }

    public function getInformation(): ?string
    {
        return $this->information;
    }

    public function setInformation(?string $information): static
    {
        $this->information = $information;

        return $this;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function setUpdatedAt(\DateTimeImmutable $updatedAt): static
    {
        $this->updatedAt = $updatedAt;

        return $this;
    }

    public function getOwner(): ?User
    {
        return $this->owner;
    }

    public function setOwner(?User $owner): static
    {
        $this->owner = $owner;

        return $this;
    }

    public function getTheme(): ?Theme
    {
        return $this->theme;
    }

    public function setTheme(?Theme $theme): static
    {
        $this->theme = $theme;

        return $this;
    }

    public function getCoverImage(): ?ThemeImage
    {
        return $this->coverImage;
    }

    public function setCoverImage(?ThemeImage $coverImage): static
    {
        $this->coverImage = $coverImage;

        return $this;
    }

    public function isShowGift(): ?bool
    {
        return $this->showGift;
    }

    public function setShowGift(bool $showGift): static
    {
        $this->showGift = $showGift;

        return $this;
    }

    /**
     * @return Collection<int, Gift>
     */
    public function getGifts(): Collection
    {
        return $this->gifts;
    }

    public function addGift(Gift $gift): static
    {
        if (!$this->gifts->contains($gift)) {
            $this->gifts->add($gift);
            $gift->setWishlist($this);
        }

        return $this;
    }

    public function removeGift(Gift $gift): static
    {
        if ($this->gifts->removeElement($gift)) {
            // set the owning side to null (unless already changed)
            if ($gift->getWishlist() === $this) {
                $gift->setWishlist(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, User>
     */
    public function getShare(): Collection
    {
        return $this->share;
    }

    public function addShare(User $share): static
    {
        if (!$this->share->contains($share)) {
            $this->share->add($share);
        }

        return $this;
    }

    public function removeShare(User $share): static
    {
        $this->share->removeElement($share);

        return $this;
    }
}
