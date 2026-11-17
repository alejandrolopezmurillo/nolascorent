<?php

namespace App\Notifications\Concerns;

use App\Models\Lease;

/**
 * Notifications about a lease are signed with the owner's company name.
 *
 * @property Lease $lease
 */
trait SignsWithOwnerCompany
{
    /**
     * The owner's company name, or the platform name when the owner has not set one.
     */
    protected function brandName(string $default = 'Nolasco Rent'): string
    {
        $this->lease->loadMissing('property.landlord');

        return $this->lease->property?->landlord?->brandName($default) ?? $default;
    }

    /**
     * Address emails come from, under the owner's company name.
     *
     * @return array{0: string, 1: string}
     */
    protected function mailSender(): array
    {
        return [(string) config('mail.from.address'), $this->brandName()];
    }
}
