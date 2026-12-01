<?php

namespace Spatie\Regex\Test;

use PHPUnit\Framework\TestCase;
use Spatie\Regex\MatchResult;
use Spatie\Regex\Exceptions\RegexFailed;
use Spatie\Regex\Regex;

class ReplaceTest extends TestCase
{
    /** @test */
    public function it_can_replace_a_pattern_with_a_string()
    {
        $this->assertEquals('bbbb', Regex::replace('/a/', 'b', 'aabb')->result());
    }

    /** @test */
    public function it_throws_exception_on_invalid_pattern()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Error replacing pattern `/a` in subject `aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa...`. preg_replace(): No ending delimiter \'/\' found');

        Regex::replace('/a', 'b', 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa')->result();
    }

    /** @test */
    public function it_can_replace_a_patterns_with_a_callback()
    {
        $this->assertEquals('ababc', Regex::replace('/a(b)/', function (MatchResult $match) {
            return $match->result().$match->result();
        }, 'abc')->result());
    }

    /** @test */
    public function it_can_replace_with_a_callback_in_an_array_of_subjects()
    {
        $result = Regex::replace('/a/', function (MatchResult $match) {
            return strtoupper($match->result());
        }, ['abc', 'bca'])->result();

        $this->assertEquals(['Abc', 'bcA'], $result);
    }

    /** @test */
    public function it_can_replace_an_array_of_patterns_with_a_callback()
    {
        $result = Regex::replace(['/a/', '/b/'], function (MatchResult $match) {
            return strtoupper($match->result());
        }, 'aabb')->result();

        $this->assertEquals('AABB', $result);
    }

    /** @test */
    public function it_throws_a_regex_failed_exception_for_an_invalid_pattern_in_an_array()
    {
        $this->expectException(RegexFailed::class);
        $this->expectExceptionMessage('Error replacing pattern `/a, /b/` in subject `aabb`.');

        Regex::replace(['/a', '/b/'], 'c', 'aabb');
    }

    /** @test */
    public function it_throws_a_regex_failed_exception_for_an_invalid_pattern_in_an_array_of_subjects()
    {
        $this->expectException(RegexFailed::class);
        $this->expectExceptionMessage('Error replacing pattern `/a` in subject `aabb, cc`.');

        Regex::replace('/a', 'c', ['aabb', 'cc']);
    }

    /** @test */
    public function it_can_use_an_existing_function_name_as_replacement_string()
    {
        $this->assertEquals('_b_b', Regex::replace('/a/', '_', 'abab')->result());
    }

    /** @test */
    public function it_can_replace_an_array_of_patterns_with_a_replacement()
    {
        $this->assertEquals('cccc', Regex::replace(['/a/', '/b/'], 'c', 'aabb')->result());
    }

    /** @test */
    public function it_can_replace_an_array_of_patterns_with_an_array()
    {
        $this->assertEquals('ccdd', Regex::replace(['/a/', '/b/'], ['c', 'd'], 'aabb')->result());
    }

    /** @test */
    public function it_can_limit_the_amount_of_replacements()
    {
        $this->assertEquals('babb', Regex::replace('/a/', 'b', 'aabb', 1)->result());
    }

    /** @test */
    public function it_counts_the_amount_of_replacements()
    {
        $this->assertEquals(2, Regex::replace('/a/', 'b', 'aabb')->count());
    }
}
