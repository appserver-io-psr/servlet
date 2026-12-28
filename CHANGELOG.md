# Version 5.0.0

## Bugfixes

* None

## Features

* Compatibility with PHP 8 (requires at least 8.2)
* setException() of the servlet request/response accepts every \Throwable
* Switch unit tests to PHPUnit 10.5

# Version 4.1.0

## Bugfixes

* None

## Features

* Add ServletRequestInterface::IDENTIFIER and ServletSessionInterface::IDENTIFIER constants

# Version 4.0.0

## Bugfixes

* None

## Features

* Refactor annotations, make them compatible with Doctrine Annotations library

# Version 3.2.0

## Bugfixes

* None

## Features

* Switch to latest appserver-io/lang branch ~3.0

# Version 3.1.0

## Bugfixes

* None

## Features

* Add new utility class RequestHandlerKeys

# Version 3.0.0

## Bugfixes

* None

## Features

* Add addInitParameter() method to ServletContextInterface
* Add getProposedSessionId() method to HttpServletRequestInterface

# Version 2.0.0

## Bugfixes

* None

## Features

* Add method HttpServlet::doPatch() to handle the HTTP PATCH request method

# Version 1.3.2

## Bugfixes

* None

## Features

* Use oject class instead for __CLASS__ for do*() method exceptions in HttpServlet implementation

# Version 1.3.1

## Bugfixes

* Fixed required initParams attribute when using @Route annotation

## Features

* None

# Version 1.3.0

## Bugfixes

* None

## Features

* Added method hinting for ServletDescriptorInterface common implementations

# Version 1.2.0

## Bugfixes

* None

## Features

* Added method hinting for several interfaces' common implementations
* Updated build process

# Version 1.1.0

## Bugfixes

* None

## Features

* Move Descriptor implementations from appserver-io/appserver to this package

# Version 1.0.0

## Bugfixes

* None

## Features

* Switched to stable dependencies due to version 1.0.0 release

# Version 0.8.1

## Bugfixes

* None

## Features

* Upgraded dependency of appserver-io-psr/http-message

# Version 0.8.0

## Bugfixes

* None

## Features

* Unified the interface naming conventions
* Moved to new documentation schema

# Version 0.7.0

## Bugfixes

* None

## Features

* Extended the HttpServletRequest interface to be more compliant with corresponding Java6 interface + new set- and getBaseModifier method

# Version 0.6.7

## Bugfixes

* None

## Features

* Pre-Initialize the Route annotation class initialization params and url mapping arrays

# Version 0.6.6

## Bugfixes

* None

## Features

* Add @Route annotation implementation for allow annotation based configuration for servlets

# Version 0.6.5

## Bugfixes

* None

## Features

* Update constant IDENTIFIER to use short class name instead of fully qualified one

# Version 0.6.4

## Bugfixes

* None

## Features

* Replace HttpSessionWrapper with simple wrapper implementation => move original implementation to TechDivision_ServletEngine

# Version 0.6.3

## Bugfixes

* Replace PHP 5.4 incompatible ServletContext::class usage in ServletContext
* Remove compser.lock/composer.lock from tracking

## Features

* None

# Version 0.6.2

## Bugfixes

* None

## Features

* Add HttpServletResponse::setStatusCode() method to interface
* Add composer dependency in techdivision/application package

# Version 0.6.1

## Bugfixes

* None

## Features

* Refactoring ANT PHPUnit execution process
* Composer integration by optimizing folder structure (move bootstrap.php + phpunit.xml.dist => phpunit.xml)
* Switch to new appserver-io/build build- and deployment environment
