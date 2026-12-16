<?php
namespace App\EventListener;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

// Ranger les fichiers téléchargés dans le dossier public/images/profilePicture et mettre à jour le nom du fichier dans l'entité User
#[AsEntityListener(event: Events::prePersist, entity: User::class)]
final class UserPictureListener
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/images/profilePicture')] private string $directory,
    ) {}

    public function prePersist(User $user): void
    {
        $file = $user->getProfilePictureFile();
        if (!$file) return;

        $name = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
        $file->move($this->directory, $name);

        $user->setProfilePicture($name);
        $user->setProfilePictureFile(null);
    }
}