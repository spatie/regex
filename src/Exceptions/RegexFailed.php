<?php

namespace Spatie\Regex\Exceptions;

use Exception;

class RegexFailed extends Exception
{
    public static function match(string $pattern, string $subject, string $message): static
    {
        $subject = static::trimString($subject);

        return new static("Error matching pattern `{$pattern}` with subject `{$subject}`. {$message}");
    }

    public static function replace(string | array $pattern, string | array $subject, string $message): static
    {
        $pattern = static::stringify($pattern);
        $subject = static::trimString(static::stringify($subject));

        return new static("Error replacing pattern `{$pattern}` in subject `{$subject}`. {$message}");
    }

    public static function groupDoesntExist(string | array $pattern, string | array $subject, $group): static
    {
        $pattern = static::stringify($pattern);
        $subject = static::stringify($subject);

        return new static("Pattern `{$pattern}` with subject `{$subject}` didn't capture a group named {$group}");
    }

    protected static function stringify(string | array $value): string
    {
        return is_array($value) ? implode(', ', $value) : $value;
    }

    protected static function trimString(string $string): string
    {
        if (strlen($string) < 40) {
            return $string;
        }

        return substr($string, 0, 40).'...';
    }
}
