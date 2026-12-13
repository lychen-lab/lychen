# events-flora

The events flora publishes on the bus, one example body per type: see
[libs/events](../README.md) for how the tests use them, and the event-bus README,
[On the wire](../../php/event-bus/README.md#on-the-wire), for the headers that go with them.

| Event                                                     | Published when                                                                                         | May be null                                                       |
| --------------------------------------------------------- | ------------------------------------------------------------------------------------------------------ | ----------------------------------------------------------------- |
| [`flora.seed_lot.given.v1`](flora.seed_lot.given.v1.json) | A seed library gives a reserved lot to the member who reserved it (`App\Event\Outgoing\SeedLotGiven`). | `harvestYear`; `recipient`, for a lot reserved without signing in |

Its subscribers are listed in `projects/common/rabbitmq/subscriptions.conf`.
