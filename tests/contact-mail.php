<?php

declare(strict_types=1);

// Run with: php tests/contact-mail.php
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

require_once dirname(__DIR__) . '/private/contact_mail.php';

function expectSame(mixed $expected, mixed $actual, string $context): void
{
    if ($expected !== $actual) {
        throw new RuntimeException(
            "$context\nExpected: " . var_export($expected, true) . "\nActual: " . var_export($actual, true)
        );
    }
}

function contactEmailIsEncodedOnlyInTheHtmlMailBody(): void
{
    // Other contact fields arrive already encoded. The contact email does not.
    $bodies = contactMailBodies(
        'Ann &amp; Lee',
        'Head coach',
        'St. Mary&#039;s',
        'ada&bob\'o"neil<x>@example.com',
        'Workshops',
        'Hello &amp; welcome',
    );

    expectSame(
        "\n"
            . "            <p>Name: Ann &amp; Lee</p>\n"
            . "            <p>Role: Head coach</p>\n"
            . "            <p>Organization: St. Mary&#039;s</p>\n"
            . "            <p>Email: ada&amp;bob&#039;o&quot;neil&lt;x&gt;@example.com</p>\n"
            . "            <p>Interest: Workshops</p>\n"
            . "            <p>Message: Hello &amp; welcome</p>\n"
            . "      ",
        $bodies['html'],
        'HTML mail body encodes the contact email and leaves the other contact fields as given',
    );
    expectSame(
        "Name: Ann &amp; Lee\nRole: Head coach\nOrganization: St. Mary&#039;s\nEmail: ada&bob'o\"neil<x>@example.com\nInterest: Workshops\nMessage: Hello &amp; welcome",
        $bodies['plainText'],
        'plain-text alternative leaves the contact email unencoded',
    );
    echo "PASS contact email encoding in the HTML mail body\n";
}

contactEmailIsEncodedOnlyInTheHtmlMailBody();
