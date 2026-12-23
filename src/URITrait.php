<?php

declare(strict_types=1);

namespace SimpleSAML\Assert;

use InvalidArgumentException;
use Uri\InvalidUriException;
use Uri\Rfc3986\Uri;
use Uri\WhatWg\InvalidUrlException;
use Uri\WhatWg\Url;

use function strlen;
use function substr;

/**
 * @package simplesamlphp/assert
 */
trait URITrait
{
    /***********************************************************************************
     *  NOTE:  Custom assertions may be added below this line.                         *
     *         They SHOULD be marked as `protected` to ensure the call is forced       *
     *          through __callStatic().                                                *
     *         Assertions marked `public` are called directly and will                 *
     *          not handle any custom exception passed to it.                          *
     ***********************************************************************************/


    /**
     */
    protected static function validURN(string $value, string $message = ''): Uri
    {
        try {
            $uri = new Uri($value);
        } catch (InvalidUriException $e) {
            throw new InvalidArgumentException(
                self::formatMessage($message, '\'%s\' is not a valid RFC3986 compliant URI', $value),
            );
        }

        if (
            $uri->getScheme() !== 'urn'
            || $uri->getPath() !== substr($value, strlen($uri->getScheme()) + 1)
        ) {
            throw new InvalidArgumentException(
                self::formatMessage($message, '\'%s\' is not a valid RFC8141 compliant URN', $value),
            );
        }

        return $uri;
    }


    /**
     */
    protected static function validURL(string $value, string $message = ''): Url
    {
        try {
            $uri = new Url($value);
        } catch (InvalidUrlException $e) {
            throw new InvalidArgumentException(
                self::formatMessage($message, '\'%s\' is not a valid WhatWg compliant URI', $value),
            );
        }

        if ($uri->getScheme() !== 'http' && $uri->getScheme() !== 'https') {
            throw new InvalidArgumentException(
                self::formatMessage($message, '\'%s\' is not a valid WhatWg compliant URL', $value),
            );
        }

        return $uri;
    }


    /**
     */
    protected static function validURI(string $value, string $message = ''): Uri|Url
    {
        try {
            $uri = new Url($value);
            return $uri;
        } catch (InvalidUrlException $uri) {
            try {
                $uri = new Uri($value);
                return $uri;
            } catch (InvalidUriException $uri) {
            }
        }

        throw new InvalidArgumentException(
            self::formatMessage($message, '\'%s\' is not a valid RFC3986 compliant URI', $value),
        );
    }
}
