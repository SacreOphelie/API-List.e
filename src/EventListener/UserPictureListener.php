<?php
namespace App\EventListener;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Attribute\AsEntityListener;
use Doctrine\ORM\Events;
use Symfony\Component\DependencyInjection\Attribute\Autowire;

#[AsEntityListener(event: Events::prePersist, entity: User::class)]
final class UserPictureListener
{
    public function __construct(
        #[Autowire('%kernel.project_dir%/public/images/profilePicture')] private string $directory,
        #[Autowire('%kernel.project_dir%/var/upload-error.log')] private string $logFile,
    ) {}

    public function prePersist(User $user): void
    {
        $file = $user->getProfilePictureFile();
        if (!$file) return;

        try {
            $name = bin2hex(random_bytes(16)) . '.' . $file->guessExtension();
            $file->move($this->directory, $name);
        } catch (\Throwable $e) {
            file_put_contents(
                $this->logFile,
                date('c') . ' ' . $e::class . ': ' . $e->getMessage() . "\n",
                FILE_APPEND
            );
            throw $e;
        }

        $user->setProfilePicture($name);
        $user->setProfilePictureFile(null);
    }
}