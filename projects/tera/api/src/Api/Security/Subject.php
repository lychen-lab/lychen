<?php

namespace App\Api\Security;

/**
 * What a security expression hands its voter: the entity behind the resource, never the
 * resource itself.
 *
 * Tera's voters decide on entities (LandAwareInterface, the land's members and roles). On an
 * operation that maps its entity onto its resource, `object` is that resource and API Platform
 * keeps the entity it read in the `mapped_data` request attribute; on an operation with
 * `map: false` (a deletion, a workflow transition), nothing is mapped and `object` is the
 * entity. ENTITY is whichever applies:
 *
 *     #[Get(security: "is_granted('".LandVoter::GET."', ".Subject::ENTITY.")")]
 *
 * On a Patch, it is the entity as read, before the input is mapped onto it: what the
 * previous_object of an entity resource used to be.
 *
 * A creation has no entity to check yet: its securityPostDenormalize gets the input DTO as
 * `object`, which names its land by uuid (LandUuidAwareInterface).
 */
final class Subject
{
    public const string ENTITY = "(request.attributes.get('mapped_data') ?? object)";
}
