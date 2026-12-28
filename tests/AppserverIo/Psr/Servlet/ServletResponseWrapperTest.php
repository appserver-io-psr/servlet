<?php

/**
 * AppserverIo\Psr\Servlet\ServletResponseWrapperTest
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the Open Software License (OSL 3.0)
 * that is available through the world-wide-web at this URL:
 * http://opensource.org/licenses/osl-3.0.php
 *
 * PHP version 5
 *
 * @author    Tim Wagner <tw@appserver.io>
 * @copyright 2015 TechDivision GmbH <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io-psr/servlet
 * @link      http://www.appserver.io
 */

namespace AppserverIo\Psr\Servlet;

/**
 * Test for servlet response wrapper implementation.
 *
 * @author    Tim Wagner <tw@appserver.io>
 * @copyright 2015 TechDivision GmbH <info@appserver.io>
 * @license   http://opensource.org/licenses/osl-3.0.php Open Software License (OSL 3.0)
 * @link      https://github.com/appserver-io-psr/servlet
 * @link      http://www.appserver.io
 */
class ServletResponseWrapperTest extends \PHPUnit\Framework\TestCase
{

    /**
     * Test that the body stream is returned correctly.
     *
     * @return void
     */
    public function testGetBodyStream()
    {

        // create a stub for the ServletResponse interface
        $stub = $this->getMockBuilder('\AppserverIo\Psr\Servlet\ServletResponseInterface')->getMock();

        // Configure the stub.
        $stub->expects($this->any())
             ->method('getBodyStream')
             ->will($this->returnValue($bodyStream = fopen('php://input', 'r')));

        // create a new wrapper instance
        $wrapper = new ServletResponseWrapper();
        $wrapper->injectResponse($stub);

        // check if the accepted encodings has been returned
        $this->assertSame($bodyStream, $wrapper->getBodyStream());
    }
}
