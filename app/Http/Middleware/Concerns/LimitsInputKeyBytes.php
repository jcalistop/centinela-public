<?php

namespace App\Http\Middleware\Concerns;

use Illuminate\Http\Exceptions\PostTooLargeException;

/**
 * Backport of Laravel's TransformsRequest key byte limit (CVE-2026-142612).
 */
trait LimitsInputKeyBytes
{
    protected int $maxKeyBytes = 20 * 1024 * 1024;

    protected int $keyBytes = 0;

    protected function clean($request): void
    {
        $this->keyBytes = 0;

        parent::clean($request);
    }

    /**
     * @param  array<array-key, mixed>  $data
     * @return array<array-key, mixed>
     */
    protected function cleanArray(array $data, $keyPrefix = ''): array
    {
        $prefixLength = strlen($keyPrefix);

        foreach ($data as $key => $value) {
            $this->keyBytes += $prefixLength + strlen((string) $key);

            if ($this->keyBytes > $this->maxKeyBytes) {
                throw new PostTooLargeException('The cumulative size of the input keys is too large.');
            }

            $cleaned = $this->cleanValue($keyPrefix.$key, $value);

            if ($cleaned !== $value) {
                $data[$key] = $cleaned;
            }
        }

        return $data;
    }
}
