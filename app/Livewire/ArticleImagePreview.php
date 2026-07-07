<?php

namespace App\Livewire;

use Exception;
use Illuminate\Support\Facades\Http;
use Livewire\Component;

class ArticleImagePreview extends Component
{
    public string $imageUrl = '';
    public string $imageData = '';
    public bool $isLoading = false;
    public string $errorMessage = '';

    public function updatedImageUrl(): void
    {
        $this->imageData = '';
        $this->errorMessage = '';
        $this->isLoading = false;

        if (!$this->imageUrl) {
            return;
        }

        $this->isLoading = true;

        try {
            $url = $this->imageUrl;

            // 1. URL validation
            $parsed = parse_url($url);

            if (!$parsed || !isset($parsed['scheme'], $parsed['host'])) {
                throw new Exception('Invalid URL');
            }

            // 2. Only HTTPS allowed
            if (strtolower($parsed['scheme']) !== 'https') {
                throw new Exception('Only HTTPS URLs are allowed');
            }

            // 3. Whitelist allowed domains
            $allowedDomains = [
                'placehold.co',
                'picsum.photos',
                'images.unsplash.com',
                'ui-avatars.com',
            ];

            $host = strtolower($parsed['host']);

            if (!in_array($host, $allowedDomains, true)) {
                throw new Exception('Domain not allowed');
            }

            // 4. Resolve IP and block private/local addresses
            $ip = gethostbyname($host);

            if (
                !$ip ||
                !filter_var(
                    $ip,
                    FILTER_VALIDATE_IP,
                    FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
                )
            ) {
                throw new Exception('Private/local addresses are not allowed');
            }

            // 5. Short timeout and no redirects
            $response = Http::timeout(5)
                ->withOptions([
                    'allow_redirects' => false,
                    'verify' => true,
                    'max_redirects' => 0,
                ])
                ->get($url);

            if (!$response->successful()) {
                throw new Exception('Unable to fetch image');
            }

            // 6. Content-Type check
            $contentType = $response->header('Content-Type');
            $contentType = strtolower(trim(explode(';', $contentType)[0]));

            $allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp',
            ];

            if (!in_array($contentType, $allowedTypes, true)) {
                throw new Exception('Content type not allowed');
            }

            // 7. Response size limit, max 1MB
            $body = $response->body();

            if (strlen($body) > 1024 * 1024) {
                throw new Exception('Response too large');
            }

            $this->imageData = 'data:' . $contentType . ';base64,' . base64_encode($body);
        } catch (Exception $e) {
            $this->imageData = '';
            $this->errorMessage = $e->getMessage();
        } finally {
            $this->isLoading = false;
        }
    }

    public function render()
    {
        return view('livewire.article-image-preview');
    }
}