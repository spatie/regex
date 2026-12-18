<?php

namespace Spatie\Regex;

use Exception;
use Spatie\Regex\Exceptions\RegexFailed;

class ReplaceResult extends RegexResult
{
    public function __construct(
        protected string | array $pattern,
        protected mixed $replacement,
        protected string | array $subject,
        protected string | array $result,
        protected int $count,
    ) {
        //
    }

    public static function for(
        string | array $pattern,
        string | array | callable $replacement,
        string | array $subject,
        int $limit
    ): static {
        try {
            [$result, $count] = ! is_string($replacement) && is_callable($replacement) ?
                static::doReplacementWithCallable($pattern, $replacement, $subject, $limit) :
                static::doReplacement($pattern, $replacement, $subject, $limit);
        } catch (Exception $exception) {
            throw RegexFailed::replace($pattern, $subject, $exception->getMessage());
        }

        if ($result === null) {
            throw RegexFailed::replace($pattern, $subject, static::lastPregError());
        }

        return new static($pattern, $replacement, $subject, $result, $count);
    }

    protected static function doReplacement(
        string | array $pattern,
        string | array | callable $replacement,
        string | array $subject,
        int $limit
    ): array {
        $count = 0;

        $result = preg_replace($pattern, $replacement, $subject, $limit, $count);

        return [$result, $count];
    }

    protected static function doReplacementWithCallable(
        string | array $pattern,
        callable $replacement,
        string | array $subject,
        int $limit
    ): array {
        $count = 0;

        // A MatchResult holds a single pattern and subject, so arrays are replaced one by one: each
        // subject in turn, and each pattern in order, the way preg_replace_callback() applies them.
        if (is_array($subject)) {
            $result = [];

            foreach ($subject as $key => $singleSubject) {
                [$result[$key], $subjectCount] = static::doReplacementWithCallable($pattern, $replacement, (string) $singleSubject, $limit);

                if ($result[$key] === null) {
                    return [null, $count];
                }

                $count += $subjectCount;
            }

            return [$result, $count];
        }

        foreach ((array) $pattern as $singlePattern) {
            $patternCount = 0;

            $subject = preg_replace_callback(
                $singlePattern,
                fn (array $matches) => $replacement(new MatchResult($singlePattern, $subject, true, $matches)),
                $subject,
                $limit,
                $patternCount,
                PREG_UNMATCHED_AS_NULL,
            );

            if ($subject === null) {
                return [null, $count];
            }

            $count += $patternCount;
        }

        return [$subject, $count];
    }

    public function result(): string | array
    {
        return $this->result;
    }

    public function count(): int
    {
        return $this->count;
    }
}
