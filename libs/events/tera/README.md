# events-tera

The events tera publishes on the bus, one example body per type: see
[libs/events](../README.md) for how the tests use them, and the event-bus README,
[On the wire](../../php/event-bus/README.md#on-the-wire), for the headers that go with them.

| Event                                                                   | Published when                                                                                                              | May be null                                                                            |
| ----------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| [`tera.seed_stock.entry_added.v1`](tera.seed_stock.entry_added.v1.json) | Seeds enter a member's seed stock, for now a lot a flora seed library gave them (`App\Event\Outgoing\SeedStockEntryAdded`). | `variety`, `quantityInGrams`; `receivedFromSeedLot`, for seeds not from a seed library |

Its subscribers are listed in `projects/common/rabbitmq/subscriptions.conf`.
