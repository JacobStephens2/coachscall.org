<?php

declare(strict_types=1);

/**
 * HTML mail body and plain-text alternative for a contact message.
 *
 * $email is the validated contact address. The other arguments are already
 * HTML-encoded. Only the HTML body encodes $email.
 *
 * @return array{html: string, plainText: string}
 */
function contactMailBodies(
    string $name,
    string $role,
    string $organization,
    string $email,
    string $interest,
    string $message,
): array {
    return [
        'html' => "
            <p>Name: " . $name . "</p>
            <p>Role: " . $role . "</p>
            <p>Organization: " . $organization . "</p>
            <p>Email: " . htmlspecialchars($email, ENT_QUOTES, 'UTF-8') . "</p>
            <p>Interest: " . $interest . "</p>
            <p>Message: " . $message . "</p>
      ",
        'plainText' => "Name: $name\nRole: $role\nOrganization: $organization\nEmail: $email\nInterest: $interest\nMessage: $message",
    ];
}
