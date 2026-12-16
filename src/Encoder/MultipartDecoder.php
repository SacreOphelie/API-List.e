<?php
namespace App\Encoder;

use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Serializer\Encoder\DecoderInterface;

final class MultipartDecoder implements DecoderInterface
{
    public function __construct(private RequestStack $requestStack) {}

    public function decode(string $data, string $format, array $context = []): mixed
    {
        $request = $this->requestStack->getCurrentRequest();
        return $request ? $request->request->all() + $request->files->all() : null;
    }

    public function supportsDecoding(string $format): bool
    {
        return 'multipart' === $format;
    }
}