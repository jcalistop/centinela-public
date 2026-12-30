<?php

namespace App\Support\Validation;

use Illuminate\Support\Exceptions\MathException;
use Illuminate\Validation\Validator;

/**
 * Backport of Laravel's exponent range guard for multiple_of and field comparisons (CVE-2026-142610).
 */
class BoundedExponentValidator extends Validator
{
    public function validateGt($attribute, $value, $parameters): bool
    {
        return $this->comparisonExponentsAreAllowed($attribute, $value, $parameters)
            && parent::validateGt($attribute, $value, $parameters);
    }

    public function validateGte($attribute, $value, $parameters): bool
    {
        return $this->comparisonExponentsAreAllowed($attribute, $value, $parameters)
            && parent::validateGte($attribute, $value, $parameters);
    }

    public function validateLt($attribute, $value, $parameters): bool
    {
        return $this->comparisonExponentsAreAllowed($attribute, $value, $parameters)
            && parent::validateLt($attribute, $value, $parameters);
    }

    public function validateLte($attribute, $value, $parameters): bool
    {
        return $this->comparisonExponentsAreAllowed($attribute, $value, $parameters)
            && parent::validateLte($attribute, $value, $parameters);
    }

    public function validateMultipleOf($attribute, $value, $parameters): bool
    {
        return $this->exponentIsAllowed($attribute, $value)
            && parent::validateMultipleOf($attribute, $value, $parameters);
    }

    protected function replaceGt($message, $attribute, $rule, $parameters): string
    {
        return $this->replaceComparison($message, $attribute, $parameters);
    }

    protected function replaceGte($message, $attribute, $rule, $parameters): string
    {
        return $this->replaceComparison($message, $attribute, $parameters);
    }

    protected function replaceLt($message, $attribute, $rule, $parameters): string
    {
        return $this->replaceComparison($message, $attribute, $parameters);
    }

    protected function replaceLte($message, $attribute, $rule, $parameters): string
    {
        return $this->replaceComparison($message, $attribute, $parameters);
    }

    /**
     * @param  array<int, mixed>  $parameters
     */
    private function replaceComparison(string $message, mixed $attribute, array $parameters): string
    {
        $value = $this->getValue($parameters[0]);

        try {
            $replacement = is_null($value)
                ? $this->getDisplayableAttribute($parameters[0])
                : $this->getSize($attribute, $value);
        } catch (MathException) {
            $replacement = $this->getDisplayableAttribute($parameters[0]);
        }

        return str_replace(':value', (string) $replacement, $message);
    }

    /**
     * @param  array<int, mixed>  $parameters
     */
    private function comparisonExponentsAreAllowed(mixed $attribute, mixed $value, array $parameters): bool
    {
        if (! isset($parameters[0]) || is_numeric($parameters[0]) || ! is_numeric($value)) {
            return true;
        }

        $comparedToValue = $this->getValue($parameters[0]);

        if (! is_numeric($comparedToValue)) {
            return true;
        }

        return $this->exponentIsAllowed($attribute, $value)
            && $this->exponentIsAllowed($attribute, $comparedToValue);
    }

    private function exponentIsAllowed(mixed $attribute, mixed $value): bool
    {
        if (! is_numeric($value)) {
            return true;
        }

        try {
            $this->ensureExponentWithinAllowedRange($attribute, $this->trim($value));
        } catch (MathException) {
            return false;
        }

        return true;
    }
}
