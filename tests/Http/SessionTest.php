<?php

use PHPUnit\Framework\TestCase;

use SigmaPHP\Core\Http\Session;

/**
 * Session Test
 */
class SessionTest extends TestCase
{
    /**
     * @var Session $session
     */
    private $session;

    /**
     * SessionTest SetUp
     *
     * @return void
     */
    public function setUp(): void
    {
        $this->session = new Session();
    }

    /**
     * Test session is set.
     *
     * @return void
     */
    public function testSessionIsSet(): void
    {
        $this->assertTrue($this->session->set('hello', 'world'));
    }

    /**
     * Test throws exception if no name was provided to set session.
     *
     * @return void
     */
    public function testThrowsExceptionIfNoNameWasProvidedToSetSession(): void
    {
        $this->expectException(\Exception::class);
        $this->session->set(null, 'world');
    }

    /**
     * Test throws exception if no value was provided to set session.
     *
     * @return void
     */
    public function testThrowsExceptionIfNoValueWasProvidedToSetSession(): void
    {
        $this->expectException(\Exception::class);
        $this->session->set(null, 'world');
    }

    /**
     * Test get session.
     *
     * @return void
     */
    public function testGetSession(): void
    {
        @session_start();
        $_SESSION['hello'] = 'world';

        $this->assertEquals('world', $this->session->get('hello'));
    }

    /**
     * Test get session returns false if the name is null.
     *
     * @return void
     */
    public function testGetSessionReturnsFalseIfTheNameIsNull(): void
    {
        $this->assertFalse($this->session->get());
    }

    /**
     * Test get session returns false if the session does not exist.
     *
     * @return void
     */
    public function testGetSessionReturnsFalseIfTheSessionDoesNotExist(): void
    {
        $this->assertFalse($this->session->get('foo'));
    }

    /**
     * Test delete session.
     *
     * @return void
     */
    public function testDeleteSession(): void
    {
        @session_start();
        $_SESSION['hello'] = 'world';

        $this->assertTrue($this->session->delete('hello'));
    }

    /**
     * Test delete session returns false if the name is null.
     *
     * @return void
     */
    public function testDeleteSessionReturnsFalseIfTheNameIsNull(): void
    {
        $this->assertFalse($this->session->delete());
    }

    /**
     * Test delete session returns false if the session does not exist.
     *
     * @return void
     */
    public function testDeleteSessionReturnsFalseIfSessionDoesNotExist(): void
    {
        $this->assertFalse($this->session->delete('foo'));
    }

    /**
     * Test has session.
     *
     * @return void
     */
    public function testHasSession(): void
    {
        @session_start();
        $_SESSION['hello'] = 'world';

        $this->assertTrue($this->session->has('hello'));
    }
}
