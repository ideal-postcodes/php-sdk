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
         * The address searched, which is your query with any `postcode`, `post_town` or `county` from the request appended
         *
         * @var string
         */
        public readonly mixed $query,
        /**
         * The nearest address. Weak or nonsense input still returns one, so check `confidence` and `fit` before using it
         *
         * @var Address
         */
        public readonly mixed $match,
        /**
         * The number of candidate addresses the search considered, up to 10. Cleanse returns the closest one.
         *
         * @var int
         */
        public readonly mixed $count,
        /**
         * The share of your input found in the matched address, from 0 to 1. Words the address does not explain lower it, so a wrong address scores a low fit. Elements you leave out do not lower it. Read it alongside `confidence`: a correct address given with little detail and a wrong address can have similar confidence, but the wrong one has the lower fit.
         *
         * @var float
         */
        public readonly mixed $fit,
        /**
         * The share of the matched address that your input confirms, from 0 to 1. Each incorrect, missing or misspelt element lowers it, so an input without a postcode or post town scores lower even when the address is right. It is also lowered when another address matches the input nearly as well. 0 means no element of the matched address appears in the input: the address is a guess, but it is still returned and still costs a lookup.
         *
         * @var float
         */
        public readonly mixed $confidence,
        /**
         * How closely the organisation of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $organisationMatch,
        /**
         * How closely the premise of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $premiseMatch,
        /**
         * How closely the postcode of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $postcodeMatch,
        /**
         * How closely the street of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $thoroughfareMatch,
        /**
         * How closely the locality of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
         *
         * @var 'FULL'|'PARTIAL'|'INCORRECT'|'MISSING'|'NA'
         */
        public readonly mixed $localityMatch,
        /**
         * How closely the post town of the matched address appears in the input. FULL: appears in the input in full. PARTIAL: appears with small differences, such as an abbreviation or a typo. INCORRECT: only a trace appears in the input. MISSING: does not appear in the input. NA: the matched address has no such element.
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
