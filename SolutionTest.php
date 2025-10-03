<?php

// Incluir el archivo de la solución para poder usar la clase
require_once 'Solution.php';

// Usar el TestCase de PHPUnit
use PHPUnit\Framework\TestCase;

class SolutionTest extends TestCase
{
    private $solution;

    protected function setUp(): void
    {
        $this->solution = new Solution();
    }

    public function testExample1()
    {
        $this->assertEquals(3, $this->solution->lengthOfLongestSubstring('abcabcbb'));
    }

    public function testExample2()
    {
        $this->assertEquals(1, $this->solution->lengthOfLongestSubstring('bbbbb'));
    }

    public function testExample3()
    {
        $this->assertEquals(3, $this->solution->lengthOfLongestSubstring('pwwkew'));
    }

    public function testEmptyString()
    {
        $this->assertEquals(0, $this->solution->lengthOfLongestSubstring(''));
    }

    public function testNoRepeatingChars()
    {
        $this->assertEquals(6, $this->solution->lengthOfLongestSubstring('abcdef'));
    }

    public function testSingleCharacter()
    {
        $this->assertEquals(1, $this->solution->lengthOfLongestSubstring('a'));
    }
}
