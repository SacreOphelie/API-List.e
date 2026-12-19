<?php
namespace App\Encoder;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

// Lire la requête HTTP actuelle et récupérer les données du formulaire et les fichiers téléchargés
final class MultipartDecoder implements DecoderInterface
{
    public function __construct(private RequestStack $requestStack) {}

    public function decode(string $data, string $format, array $context = []): mixed
    {
        $request = $this->requestStack->getCurrentRequest();
        if (!$request) {
            return null;
        }

        // Les champs d'un formulaire multipart arrivent tous en texte :
        // on convertit "true" / "false" en vrais booléens
        $fields = array_map(static function (mixed $value) {
            if ($value === 'true') {
                return true;
            }
            if ($value === 'false') {
                return false;
            }
            return $value;
        }, $request->request->all());

        return $fields + $request->files->all();
    }

    public function supportsDecoding(string $format): bool
    {
        return 'multipart' === $format;
    }
}