<?php

namespace Spatie\Regex\Test;

use PHPUnit\Framework\TestCase;
use Spatie\Regex\MatchResult;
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
    public function it_can_replace_an_array_of_patterns_with_a_callback()
    {
        $result = Regex::replace(['/a/', '/b/'], function (MatchResult $match) {
            return strtoupper($match->result());
        }, 'aabbc');

        $this->assertEquals('AABBc', $result->result());
        $this->assertEquals(4, $result->count());
    }

    /** @test */
    public function it_applies_an_array_of_patterns_with_a_callback_in_order()
    {
        $this->assertEquals('cc', Regex::replace(['/a/', '/b/'], function (MatchResult $match) {
            return $match->result() === 'a' ? 'b' : 'c';
        }, 'ab')->result());
    }

    /** @test */
    public function it_can_replace_an_array_of_subjects_with_a_callback()
    {
        $result = Regex::replace('/a/', function (MatchResult $match) {
            return 'x';
        }, ['first' => 'abc', 'second' => 'bca', 'third' => 'b'], 1);

        $this->assertEquals(['first' => 'xbc', 'second' => 'bcx', 'third' => 'b'], $result->result());
        $this->assertEquals(2, $result->count());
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
    public function it_passes_unmatched_subpatterns_as_null_to_a_callable()
    {
        $groups = [];

        Regex::replace('/(?<A>a)|(?<B>b)|(?<C>c)/', function (MatchResult $result) use (&$groups) {
            $groups[] = $result->groups();

            return '';
        }, 'b');

        $this->assertCount(1, $groups);
        $this->assertNull($groups[0]['A']);
        $this->assertNull($groups[0][1]);
        $this->assertSame('b', $groups[0]['B']);
    }

    /** @test */
    public function it_uses_the_default_for_an_unmatched_group_in_a_callable()
    {
        $this->assertSame('none', Regex::match('/a(b)?(c)/', 'ac')->groupOr(1, 'none'));

        $this->assertSame('none', Regex::replace('/a(b)?(c)/', function (MatchResult $result) {
            return $result->groupOr(1, 'none');
        }, 'ac')->result());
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
