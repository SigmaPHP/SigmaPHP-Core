<?php

use PHPUnit\Framework\TestCase;

use SigmaPHP\Core\Http\Cookie;

/**
 * Cookie Test
 */
class CookieTest extends TestCase
{
    /**
     * @var Cookie $cookie
     */
    private $cookie;

    /**
     * CookieTest SetUp
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->cookie = new Cookie();
    }

    /**
     * Test cookie is set.
     *
     * @return void
     */
    public function testCookieIsSet(): void
    {
        $this->assertTrue($this->cookie->set('hello', 'world'));
    }

    /**
     * Test throws exception if no name was provided to set cookie.
     *
     * @return void
     */
    public function testThrowsExceptionIfNoNameWasProvidedToSetCookie(): void
    {
        $this->expectException(\Exception::class);
        $this->cookie->set(null, 'world');
    }

    /**
     * Test throws exception if no value was provided to set cookie.
     *
     * @return void
     */
    public function testThrowsExceptionIfNoValueWasProvidedToSetCookie(): void
    {
        $this->expectException(\Exception::class);
        $this->cookie->set(null, 'world');
    }

    /**
     * Test get cookie.
     *
     * @return void
     */
    public function testGetCookie(): void
    {
        $_COOKIE['hello'] = 'world';

        $this->assertEquals('world', $this->cookie->get('hello'));
    }

    /**
     * Test get cookie returns false if the name is null.
     *
     * @return void
     */
    public function testGetCookieReturnsFalseIfTheNameIsNull(): void
    {
        $this->assertFalse($this->cookie->get());
    }

    /**
     * Test get cookie returns false if the cookie does not exist.
     *
     * @return void
     */
    public function testGetCookieReturnsFalseIfTheCookieDoesNotExist(): void
    {
        $this->assertFalse($this->cookie->get('foo'));
    }

    /**
     * Test delete cookie.
     *
     * @return void
     */
    public function testDeleteCookie(): void
    {
        $_COOKIE['hello'] = 'world';

        $this->assertTrue($this->cookie->delete('hello'));
    }

    /**
     * Test delete cookie returns false if the name is null.
     *
     * @return void
     */
    public function testDeleteCookieReturnsFalseIfTheNameIsNull(): void
    {
        $this->assertFalse($this->cookie->delete());
    }

    /**
     * Test delete cookie returns false if the cookie does not exist.
     *
     * @return void
     */
    public function testDeleteCookieReturnsFalseIfTheCookieDoesNotExist(): void
    {
        $this->assertFalse($this->cookie->delete('foo'));
    }

    /**
     * Test has cookie.
     *
     * @return void
     */
    public function testHasCookie(): void
    {
        $_COOKIE['hello'] = 'world';

        $this->assertTrue($this->cookie->has('hello'));
    }
}
