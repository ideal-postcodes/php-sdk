<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * Address Match
 *
 * @phpstan-import-type AddressArray from Address
 * @phpstan-type GbrCleanseMatchArray array{query: string, match: AddressArray, count: int, fit: float|int, confidence: float|int, organisation_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA', premise_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA', postcode_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA', thoroughfare_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA', locality_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA', post_town_match: 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'}
 *
 * @implements ResponseContract<GbrCleanseMatchArray>
 */
final class GbrCleanseMatch implements ResponseContract
{
    /** @use ArrayAccessible<GbrCleanseMatchArray> */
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
         * @var Address
         */
        public readonly mixed $match,
        /**
         * The number of addresses we matched to the input. We return the closest match by default.
         *
         * @var int
         */
        public readonly mixed $count,
        /**
         * A score represented as a number between 1 and 0. Fit compares the address elements present in your query against the matching address elements. It does not incorporate elements you have not presented in the score. A partial address (e.g. 12 Pye Green Road) will have a fit of 1 even though it is missing post town and postcode. Its confidence score will be less than 1, however, because it is missing some crucial elements.
         *
         * @var float
         */
        public readonly mixed $fit,
        /**
         * A confidence score represented as a number between 1 and 0. 1 indicates a full match. 0 indicates no complete matching elements.
         *
         * @var float
         */
        public readonly mixed $confidence,
        /**
         * Match indicator for the organisation
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $organisationMatch,
        /**
         * Match indicator for the premise
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $premiseMatch,
        /**
         * Match indicator for the postcode
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $postcodeMatch,
        /**
         * Match indicator for the street
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $thoroughfareMatch,
        /**
         * Match indicator for the locality
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $localityMatch,
        /**
         * Match indicator for the post_town
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $postTownMatch,
    ) {}

    /**
     * @param  GbrCleanseMatchArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            query: self::string($attributes['query'] ?? null),
            match: self::object($attributes['match'] ?? null, Address::from(...)),
            count: self::int($attributes['count'] ?? null),
            fit: self::float($attributes['fit'] ?? null),
            confidence: self::float($attributes['confidence'] ?? null),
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
            'match' => self::export($this->match),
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
