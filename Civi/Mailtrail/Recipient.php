<?php

declare(strict_types = 1);

namespace Civi\Mailtrail;

/**
 * Whether a mail's To list reaches a contact: core passes the triggering
 * contact's id also for mails addressed to someone else.
 */
final class Recipient {

  public static function isContact(int $contactId, string $toEmail): bool {
    $addresses = self::mailboxes($toEmail);
    if ($addresses === []) {
      return FALSE;
    }
    return \Civi\Api4\Email::get(checkPermissions: FALSE)
      ->addWhere('contact_id', '=', $contactId)
      ->addWhere('email', 'IN', $addresses)
      ->selectRowCount()
      ->execute()
      ->count() > 0;
  }

  /**
   * Addresses of a comma-separated list; in `Name <address>` only the part in
   * angle brackets counts, so an address used as display name is ignored.
   *
   * @return list<string>
   */
  public static function mailboxes(string $addressList): array {
    if (trim($addressList) === '') {
      return [];
    }
    // The empty default domain prevents local names becoming addresses.
    // Parse only. PEAR's RFC 822 validator rejects UTF-8 display names.
    $parsed = (new \Mail_RFC822())->parseAddressList($addressList, '', FALSE, FALSE);
    if (!is_array($parsed)) {
      return [];
    }
    $addresses = [];
    foreach ($parsed as $mailbox) {
      if (
        !is_object($mailbox)
        || !is_string($mailbox->mailbox ?? NULL)
        || !is_string($mailbox->host ?? NULL)
        || $mailbox->host === ''
      ) {
        continue;
      }
      $addresses[] = $mailbox->mailbox . '@' . $mailbox->host;
    }
    return $addresses;
  }

}
