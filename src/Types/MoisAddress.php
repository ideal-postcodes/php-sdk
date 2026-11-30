<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace IdealPostcodes\Types;

use IdealPostcodes\Concerns\ArrayAccessible;
use IdealPostcodes\Contracts\ResponseContract;

/**
 * South Korea MOIS Address
 *
 * A South Korean road name address (도로명주소) as published by the Ministry of the Interior and Safety (MOIS).
 *
 * Every address is indexed twice, once in Hangul and once in Revised Romanization. `line_1` and `line_2` follow the language of the matched document; the API returns the underlying MOIS fields under their original Hangul names.
 *
 * Korean-named fields are empty strings when the source record does not carry a value.
 *
 * @phpstan-type MoisAddressArray array{id: string, dataset: 'mois', country: 'South Korea', country_iso: 'KOR', country_iso_2: 'KR', language: 'ko', address: string, line_1: string, line_2: string, city: string, province: string, 법정읍면동명: string, 법정동코드: string, 법정리명: string, 비고1: string, 비고2: string, 변동전도로명주소: string, 변경이력정보: string, 변경이력사유: string, 변경전_도로명주소: string, 변경사유: string, 변경사유코드: string, 층일련번호: string, 층명칭: string, 대표지번여부: string, 대표여부: string, 다량배달처명: string, 동일련번호: string, 동명칭: string, 도로명: string, 도로명_로마자: string, 도로명번호: string, 도로명코드: string, 도로명코드_고시일자: string, 도로명코드_말소일자: string, 읍면동구분: string, 읍면동일련번호: string, 읍면동코드: string, 읍면동명: string, 읍면동명_로마자: string, 건축물대장_건물명: string, 건물본번: string, 건물부번: string, 건물관리번호: string, 기초구역번호: string, 공동주택여부: string, 고시일자: string, 관리번호: string, 행정동코드: string, 행정동명: string, 호일련번호: string, 호명칭: string, 호접미사일련번호: string, 호접미사명칭: string, 이동사유코드: string, 일련번호: string, 지번일련번호: string, 지번본번_번지: string, 지번부번_호: string, 지하구분: string, 지하여부: string, 산여부: string, 상위도로명: string, 상위도로명번호: string, 상세건물명: string, 상세주소_부여여부: string, 상세주소여부: string, 사용여부: string, 시도명: string, 시도명_로마자: string, 시군구_건물명: string, 시군구코드: string, 시군구명: string, 시군구명_로마자: string, 시군구용_건물명: string, 우편일련번호: string, 우편번호: string, 우편번호_일련번호: string, 영문_법정리명: string, 영문읍면동명: string, 영문_법정읍면동명: string, 영문도로명: string, 영문시도명: string, 영문시군구명: string}
 *
 * @implements ResponseContract<MoisAddressArray>
 */
final class MoisAddress implements ResponseContract
{
    /** @use ArrayAccessible<MoisAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Globally unique internally generated identifier for an address
         *
         * @var string
         */
        public readonly mixed $id,
        /**
         * Dataset the address originates from.
         *
         * @var 'mois'
         */
        public readonly mixed $dataset,
        /**
         * Full country names (ISO 3166)
         *
         * @var 'South Korea'
         */
        public readonly mixed $country,
        /**
         * 3 letter country code (ISO 3166-1)
         *
         * @var 'KOR'
         */
        public readonly mixed $countryIso,
        /**
         * 2 letter country code (ISO 3166-1)
         *
         * @var 'KR'
         */
        public readonly mixed $countryIso2,
        /**
         * Language represented by 2 letter ISO Code (639-1)
         *
         * @var 'ko'
         */
        public readonly mixed $language,
        /**
         * Jibeon (land lot) number: `지번본번_번지` and `지번부번_호` joined by a hyphen.
         *
         * @var string
         */
        public readonly mixed $address,
        /**
         * First address line.
         *
         * @var string
         */
        public readonly mixed $line1,
        /**
         * Second address line.
         *
         * @var string
         */
        public readonly mixed $line2,
        /**
         * Preferred city name.
         *
         * @var string
         */
        public readonly mixed $city,
        /**
         * Preferred province name.
         *
         * @var string
         */
        public readonly mixed $province,
        /**
         * Legal town name.
         *
         * @var string
         */
        public readonly mixed $법정읍면동명,
        /**
         * Legal district code.
         *
         * @var string
         */
        public readonly mixed $법정동코드,
        /**
         * Legal name.
         *
         * @var string
         */
        public readonly mixed $법정리명,
        /**
         * Note 1.
         *
         * @var string
         */
        public readonly mixed $비고1,
        /**
         * Note 2.
         *
         * @var string
         */
        public readonly mixed $비고2,
        /**
         * Changed street name address.
         *
         * @var string
         */
        public readonly mixed $변동전도로명주소,
        /**
         * Change history information.
         *
         * @var string
         */
        public readonly mixed $변경이력정보,
        /**
         * Change history reason.
         *
         * @var string
         */
        public readonly mixed $변경이력사유,
        /**
         * Previous road name address.
         *
         * @var string
         */
        public readonly mixed $변경전도로명주소,
        /**
         * Change reason.
         *
         * @var string
         */
        public readonly mixed $변경사유,
        /**
         * Change reason code.
         *
         * @var string
         */
        public readonly mixed $변경사유코드,
        /**
         * Floor serial number.
         *
         * @var string
         */
        public readonly mixed $층일련번호,
        /**
         * Floor name.
         *
         * @var string
         */
        public readonly mixed $층명칭,
        /**
         * Is representative address.
         *
         * @var string
         */
        public readonly mixed $대표지번여부,
        /**
         * Is representative.
         *
         * @var string
         */
        public readonly mixed $대표여부,
        /**
         * Bulk delivery location name.
         *
         * @var string
         */
        public readonly mixed $다량배달처명,
        /**
         * Building serial number.
         *
         * @var string
         */
        public readonly mixed $동일련번호,
        /**
         * Building name.
         *
         * @var string
         */
        public readonly mixed $동명칭,
        /**
         * Road name.
         *
         * @var string
         */
        public readonly mixed $도로명,
        /**
         * Romanised road name.
         *
         * @var string
         */
        public readonly mixed $도로명로마자,
        /**
         * Road name number.
         *
         * @var string
         */
        public readonly mixed $도로명번호,
        /**
         * Road name code.
         *
         * @var string
         */
        public readonly mixed $도로명코드,
        /**
         * Road name code creation date.
         *
         * @var string
         */
        public readonly mixed $도로명코드고시일자,
        /**
         * Road name code deletion date.
         *
         * @var string
         */
        public readonly mixed $도로명코드말소일자,
        /**
         * Town classification.
         *
         * @var string
         */
        public readonly mixed $읍면동구분,
        /**
         * Town serial number.
         *
         * @var string
         */
        public readonly mixed $읍면동일련번호,
        /**
         * Town code.
         *
         * @var string
         */
        public readonly mixed $읍면동코드,
        /**
         * Town name.
         *
         * @var string
         */
        public readonly mixed $읍면동명,
        /**
         * Romanised town name.
         *
         * @var string
         */
        public readonly mixed $읍면동명로마자,
        /**
         * Building name in building register.
         *
         * @var string
         */
        public readonly mixed $건축물대장건물명,
        /**
         * Building number.
         *
         * @var string
         */
        public readonly mixed $건물본번,
        /**
         * Building sub-number.
         *
         * @var string
         */
        public readonly mixed $건물부번,
        /**
         * Building management number.
         *
         * @var string
         */
        public readonly mixed $건물관리번호,
        /**
         * Basic area number.
         *
         * @var string
         */
        public readonly mixed $기초구역번호,
        /**
         * Is apartment.
         *
         * @var string
         */
        public readonly mixed $공동주택여부,
        /**
         * Creation date.
         *
         * @var string
         */
        public readonly mixed $고시일자,
        /**
         * Management number.
         *
         * @var string
         */
        public readonly mixed $관리번호,
        /**
         * Administrative district code.
         *
         * @var string
         */
        public readonly mixed $행정동코드,
        /**
         * Administrative district name.
         *
         * @var string
         */
        public readonly mixed $행정동명,
        /**
         * Unit serial number.
         *
         * @var string
         */
        public readonly mixed $호일련번호,
        /**
         * Unit name.
         *
         * @var string
         */
        public readonly mixed $호명칭,
        /**
         * Unit suffix serial number.
         *
         * @var string
         */
        public readonly mixed $호접미사일련번호,
        /**
         * Unit suffix name.
         *
         * @var string
         */
        public readonly mixed $호접미사명칭,
        /**
         * Movement reason code.
         *
         * @var string
         */
        public readonly mixed $이동사유코드,
        /**
         * Serial number.
         *
         * @var string
         */
        public readonly mixed $일련번호,
        /**
         * Address serial number.
         *
         * @var string
         */
        public readonly mixed $지번일련번호,
        /**
         * Jibeon (land lot) main number.
         *
         * @var string
         */
        public readonly mixed $지번본번번지,
        /**
         * Jibeon (land lot) sub-number.
         *
         * @var string
         */
        public readonly mixed $지번부번호,
        /**
         * Is basement.
         *
         * @var string
         */
        public readonly mixed $지하구분,
        /**
         * Level (ground level, underground, aerial).
         *
         * @var string
         */
        public readonly mixed $지하여부,
        /**
         * Is mountain.
         *
         * @var string
         */
        public readonly mixed $산여부,
        /**
         * Upper road name.
         *
         * @var string
         */
        public readonly mixed $상위도로명,
        /**
         * Upper road name number.
         *
         * @var string
         */
        public readonly mixed $상위도로명번호,
        /**
         * Detailed building name.
         *
         * @var string
         */
        public readonly mixed $상세건물명,
        /**
         * Whether detailed address assigned.
         *
         * @var string
         */
        public readonly mixed $상세주소부여여부,
        /**
         * Whether detailed address exists.
         *
         * @var string
         */
        public readonly mixed $상세주소여부,
        /**
         * In use.
         *
         * @var string
         */
        public readonly mixed $사용여부,
        /**
         * City name.
         *
         * @var string
         */
        public readonly mixed $시도명,
        /**
         * Romanised city name.
         *
         * @var string
         */
        public readonly mixed $시도명로마자,
        /**
         * District (sigungu) building name, as recorded in the address DB (주소DB).
         *
         * @var string
         */
        public readonly mixed $시군구건물명,
        /**
         * District code.
         *
         * @var string
         */
        public readonly mixed $시군구코드,
        /**
         * District name.
         *
         * @var string
         */
        public readonly mixed $시군구명,
        /**
         * Romanised district name.
         *
         * @var string
         */
        public readonly mixed $시군구명로마자,
        /**
         * District (sigungu) building name, as recorded in the building and PO box DBs (건물DB, 사서함주소DB).
         *
         * @var string
         */
        public readonly mixed $시군구용건물명,
        /**
         * Postal sequence number.
         *
         * @var string
         */
        public readonly mixed $우편일련번호,
        /**
         * Postal code.
         *
         * @var string
         */
        public readonly mixed $우편번호,
        /**
         * Postal code serial number.
         *
         * @var string
         */
        public readonly mixed $우편번호일련번호,
        /**
         * English legal name.
         *
         * @var string
         */
        public readonly mixed $영문법정리명,
        /**
         * English town name.
         *
         * @var string
         */
        public readonly mixed $영문읍면동명,
        /**
         * English legal town name.
         *
         * @var string
         */
        public readonly mixed $영문법정읍면동명,
        /**
         * English road name.
         *
         * @var string
         */
        public readonly mixed $영문도로명,
        /**
         * English city name.
         *
         * @var string
         */
        public readonly mixed $영문시도명,
        /**
         * English district name.
         *
         * @var string
         */
        public readonly mixed $영문시군구명,
    ) {}

    /**
     * @param  MoisAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            id: self::string($attributes['id'] ?? null),
            dataset: $attributes['dataset'] ?? null,
            country: $attributes['country'] ?? null,
            countryIso: $attributes['country_iso'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
            language: $attributes['language'] ?? null,
            address: self::string($attributes['address'] ?? null),
            line1: self::string($attributes['line_1'] ?? null),
            line2: self::string($attributes['line_2'] ?? null),
            city: self::string($attributes['city'] ?? null),
            province: self::string($attributes['province'] ?? null),
            법정읍면동명: self::string($attributes['법정읍면동명'] ?? null),
            법정동코드: self::string($attributes['법정동코드'] ?? null),
            법정리명: self::string($attributes['법정리명'] ?? null),
            비고1: self::string($attributes['비고1'] ?? null),
            비고2: self::string($attributes['비고2'] ?? null),
            변동전도로명주소: self::string($attributes['변동전도로명주소'] ?? null),
            변경이력정보: self::string($attributes['변경이력정보'] ?? null),
            변경이력사유: self::string($attributes['변경이력사유'] ?? null),
            변경전도로명주소: self::string($attributes['변경전_도로명주소'] ?? null),
            변경사유: self::string($attributes['변경사유'] ?? null),
            변경사유코드: self::string($attributes['변경사유코드'] ?? null),
            층일련번호: self::string($attributes['층일련번호'] ?? null),
            층명칭: self::string($attributes['층명칭'] ?? null),
            대표지번여부: self::string($attributes['대표지번여부'] ?? null),
            대표여부: self::string($attributes['대표여부'] ?? null),
            다량배달처명: self::string($attributes['다량배달처명'] ?? null),
            동일련번호: self::string($attributes['동일련번호'] ?? null),
            동명칭: self::string($attributes['동명칭'] ?? null),
            도로명: self::string($attributes['도로명'] ?? null),
            도로명로마자: self::string($attributes['도로명_로마자'] ?? null),
            도로명번호: self::string($attributes['도로명번호'] ?? null),
            도로명코드: self::string($attributes['도로명코드'] ?? null),
            도로명코드고시일자: self::string($attributes['도로명코드_고시일자'] ?? null),
            도로명코드말소일자: self::string($attributes['도로명코드_말소일자'] ?? null),
            읍면동구분: self::string($attributes['읍면동구분'] ?? null),
            읍면동일련번호: self::string($attributes['읍면동일련번호'] ?? null),
            읍면동코드: self::string($attributes['읍면동코드'] ?? null),
            읍면동명: self::string($attributes['읍면동명'] ?? null),
            읍면동명로마자: self::string($attributes['읍면동명_로마자'] ?? null),
            건축물대장건물명: self::string($attributes['건축물대장_건물명'] ?? null),
            건물본번: self::string($attributes['건물본번'] ?? null),
            건물부번: self::string($attributes['건물부번'] ?? null),
            건물관리번호: self::string($attributes['건물관리번호'] ?? null),
            기초구역번호: self::string($attributes['기초구역번호'] ?? null),
            공동주택여부: self::string($attributes['공동주택여부'] ?? null),
            고시일자: self::string($attributes['고시일자'] ?? null),
            관리번호: self::string($attributes['관리번호'] ?? null),
            행정동코드: self::string($attributes['행정동코드'] ?? null),
            행정동명: self::string($attributes['행정동명'] ?? null),
            호일련번호: self::string($attributes['호일련번호'] ?? null),
            호명칭: self::string($attributes['호명칭'] ?? null),
            호접미사일련번호: self::string($attributes['호접미사일련번호'] ?? null),
            호접미사명칭: self::string($attributes['호접미사명칭'] ?? null),
            이동사유코드: self::string($attributes['이동사유코드'] ?? null),
            일련번호: self::string($attributes['일련번호'] ?? null),
            지번일련번호: self::string($attributes['지번일련번호'] ?? null),
            지번본번번지: self::string($attributes['지번본번_번지'] ?? null),
            지번부번호: self::string($attributes['지번부번_호'] ?? null),
            지하구분: self::string($attributes['지하구분'] ?? null),
            지하여부: self::string($attributes['지하여부'] ?? null),
            산여부: self::string($attributes['산여부'] ?? null),
            상위도로명: self::string($attributes['상위도로명'] ?? null),
            상위도로명번호: self::string($attributes['상위도로명번호'] ?? null),
            상세건물명: self::string($attributes['상세건물명'] ?? null),
            상세주소부여여부: self::string($attributes['상세주소_부여여부'] ?? null),
            상세주소여부: self::string($attributes['상세주소여부'] ?? null),
            사용여부: self::string($attributes['사용여부'] ?? null),
            시도명: self::string($attributes['시도명'] ?? null),
            시도명로마자: self::string($attributes['시도명_로마자'] ?? null),
            시군구건물명: self::string($attributes['시군구_건물명'] ?? null),
            시군구코드: self::string($attributes['시군구코드'] ?? null),
            시군구명: self::string($attributes['시군구명'] ?? null),
            시군구명로마자: self::string($attributes['시군구명_로마자'] ?? null),
            시군구용건물명: self::string($attributes['시군구용_건물명'] ?? null),
            우편일련번호: self::string($attributes['우편일련번호'] ?? null),
            우편번호: self::string($attributes['우편번호'] ?? null),
            우편번호일련번호: self::string($attributes['우편번호_일련번호'] ?? null),
            영문법정리명: self::string($attributes['영문_법정리명'] ?? null),
            영문읍면동명: self::string($attributes['영문읍면동명'] ?? null),
            영문법정읍면동명: self::string($attributes['영문_법정읍면동명'] ?? null),
            영문도로명: self::string($attributes['영문도로명'] ?? null),
            영문시도명: self::string($attributes['영문시도명'] ?? null),
            영문시군구명: self::string($attributes['영문시군구명'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'dataset' => $this->dataset,
            'country' => $this->country,
            'country_iso' => $this->countryIso,
            'country_iso_2' => $this->countryIso2,
            'language' => $this->language,
            'address' => $this->address,
            'line_1' => $this->line1,
            'line_2' => $this->line2,
            'city' => $this->city,
            'province' => $this->province,
            '법정읍면동명' => $this->법정읍면동명,
            '법정동코드' => $this->법정동코드,
            '법정리명' => $this->법정리명,
            '비고1' => $this->비고1,
            '비고2' => $this->비고2,
            '변동전도로명주소' => $this->변동전도로명주소,
            '변경이력정보' => $this->변경이력정보,
            '변경이력사유' => $this->변경이력사유,
            '변경전_도로명주소' => $this->변경전도로명주소,
            '변경사유' => $this->변경사유,
            '변경사유코드' => $this->변경사유코드,
            '층일련번호' => $this->층일련번호,
            '층명칭' => $this->층명칭,
            '대표지번여부' => $this->대표지번여부,
            '대표여부' => $this->대표여부,
            '다량배달처명' => $this->다량배달처명,
            '동일련번호' => $this->동일련번호,
            '동명칭' => $this->동명칭,
            '도로명' => $this->도로명,
            '도로명_로마자' => $this->도로명로마자,
            '도로명번호' => $this->도로명번호,
            '도로명코드' => $this->도로명코드,
            '도로명코드_고시일자' => $this->도로명코드고시일자,
            '도로명코드_말소일자' => $this->도로명코드말소일자,
            '읍면동구분' => $this->읍면동구분,
            '읍면동일련번호' => $this->읍면동일련번호,
            '읍면동코드' => $this->읍면동코드,
            '읍면동명' => $this->읍면동명,
            '읍면동명_로마자' => $this->읍면동명로마자,
            '건축물대장_건물명' => $this->건축물대장건물명,
            '건물본번' => $this->건물본번,
            '건물부번' => $this->건물부번,
            '건물관리번호' => $this->건물관리번호,
            '기초구역번호' => $this->기초구역번호,
            '공동주택여부' => $this->공동주택여부,
            '고시일자' => $this->고시일자,
            '관리번호' => $this->관리번호,
            '행정동코드' => $this->행정동코드,
            '행정동명' => $this->행정동명,
            '호일련번호' => $this->호일련번호,
            '호명칭' => $this->호명칭,
            '호접미사일련번호' => $this->호접미사일련번호,
            '호접미사명칭' => $this->호접미사명칭,
            '이동사유코드' => $this->이동사유코드,
            '일련번호' => $this->일련번호,
            '지번일련번호' => $this->지번일련번호,
            '지번본번_번지' => $this->지번본번번지,
            '지번부번_호' => $this->지번부번호,
            '지하구분' => $this->지하구분,
            '지하여부' => $this->지하여부,
            '산여부' => $this->산여부,
            '상위도로명' => $this->상위도로명,
            '상위도로명번호' => $this->상위도로명번호,
            '상세건물명' => $this->상세건물명,
            '상세주소_부여여부' => $this->상세주소부여여부,
            '상세주소여부' => $this->상세주소여부,
            '사용여부' => $this->사용여부,
            '시도명' => $this->시도명,
            '시도명_로마자' => $this->시도명로마자,
            '시군구_건물명' => $this->시군구건물명,
            '시군구코드' => $this->시군구코드,
            '시군구명' => $this->시군구명,
            '시군구명_로마자' => $this->시군구명로마자,
            '시군구용_건물명' => $this->시군구용건물명,
            '우편일련번호' => $this->우편일련번호,
            '우편번호' => $this->우편번호,
            '우편번호_일련번호' => $this->우편번호일련번호,
            '영문_법정리명' => $this->영문법정리명,
            '영문읍면동명' => $this->영문읍면동명,
            '영문_법정읍면동명' => $this->영문법정읍면동명,
            '영문도로명' => $this->영문도로명,
            '영문시도명' => $this->영문시도명,
            '영문시군구명' => $this->영문시군구명,
        ];
    }
}
