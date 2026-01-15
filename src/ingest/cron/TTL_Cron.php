<?php

declare(strict_types=1);

namespace OCWM\Ingest\Cron;

use OCWM\Ingest\OfferStore;

final class TTL_Cron
{
    private const EVENT = 'ocwm_ttl_event';

    public function __construct(
        private readonly OfferStore $offerStore
    ) {}

    public function schedule(): void
    {
        if (!wp_next_scheduled(self::EVENT)) {
            wp_schedule_event(time() + 60, 'hourly', self::EVENT);
        }
    }

    public function clearSchedule(): void
    {
        $timestamp = wp_next_scheduled(self::EVENT);
        if ($timestamp) {
            wp_unschedule_event($timestamp, self::EVENT);
        }
    }

    public function maybeSchedule(): void
    {
        add_action(self::EVENT, function () {
            $this->offerStore->expireAll();
        });
    }
}
