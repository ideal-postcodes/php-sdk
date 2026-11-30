<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * No Address Match
 *
 * @phpstan-type GbrCleanseNoMatchArray array{query: string, match: array<string, mixed>|null, count: 0, fit: 0, confidence: 0, organisation_match: 'NO_MATCH', premise_match: 'NO_MATCH', postcode_match: 'NO_MATCH', thoroughfare_match: 'NO_MATCH', locality_match: 'NO_MATCH', post_town_match: 'NO_MATCH'}
 *
 * @implements ResponseContract<GbrCleanseNoMatchArray>
 */
final class GbrCleanseNoMatch implements ResponseContract
{
    /** @use ArrayAccessible<GbrCleanseNoMatchArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Originally submitted query
         *
         * @var string
         */
        public readonly mixed $query,
        /**
         * Nearest matching address
         *
         * @var array<string, mixed>|null
         */
        public readonly mixed $match,
        /**
         * @var 0
         */
        public readonly mixed $count,
        /**
         * @var 0
         */
        public readonly mixed $fit,
        /**
         * @var 0
         */
        public readonly mixed $confidence,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $organisationMatch,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $premiseMatch,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $postcodeMatch,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $thoroughfareMatch,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $localityMatch,
        /**
         * @var 'NO_MATCH'
         */
        public readonly mixed $postTownMatch,
    ) {}

    /**
     * @param  GbrCleanseNoMatchArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            query: self::string($attributes['query'] ?? null),
            match: $attributes['match'] ?? null,
            count: $attributes['count'] ?? null,
            fit: $attributes['fit'] ?? null,
            confidence: $attributes['confidence'] ?? null,
            organisationMatch: $attributes['organisation_match'] ?? null,
            premiseMatch: $attributes['premise_match'] ?? null,
            postcodeMatch: $attributes['postcode_match'] ?? null,
            thoroughfareMatch: $attributes['thoroughfare_match'] ?? null,
            localityMatch: $attributes['locality_match'] ?? null,
            postTownMatch: $attributes['post_town_match'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'query' => $this->query,
            'match' => $this->match,
            'count' => $this->count,
            'fit' => $this->fit,
            'confidence' => $this->confidence,
            'organisation_match' => $this->organisationMatch,
            'premise_match' => $this->premiseMatch,
            'postcode_match' => $this->postcodeMatch,
            'thoroughfare_match' => $this->thoroughfareMatch,
            'locality_match' => $this->localityMatch,
            'post_town_match' => $this->postTownMatch,
        ];
    }
}
