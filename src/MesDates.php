<?php

declare(strict_types=1);

namespace UPJV;

use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;

final class MesDates
{
    private DateTimeInterface $referenceDate;

    public function __construct(?DateTimeInterface $referenceDate = null)
    {
        $this->referenceDate = $referenceDate ?? new DateTimeImmutable(
            'now',
            new DateTimeZone('Europe/Paris')
        );
    }

    public function demain(): string
    {
        $demain = DateTimeImmutable::createFromInterface($this->referenceDate)
            ->modify('+1 day');

        return json_encode(
            ['demain' => $demain->format('d-m-Y')],
            JSON_THROW_ON_ERROR
        );
    }
}