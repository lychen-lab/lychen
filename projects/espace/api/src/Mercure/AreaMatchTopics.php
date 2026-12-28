<?php

namespace App\Mercure;

use App\Entity\Person;

/**
 * The private Mercure topic of a person's contacts: every update of a contact or of its
 * messages also goes to the topic of each party, and a subscriber token grants its holder their
 * own (MercureSubscriptionProvider). A subscriber then follows a contact's IRI, or its
 * `/messages`, or every contact of theirs at once on this topic.
 */
final class AreaMatchTopics
{
    public static function forPerson(Person $person): string
    {
        return \sprintf('/api/people/%s/area_matches', rawurlencode($person->getUserIdentifier()));
    }
}
