<?php

namespace Drupal\iied_utils;

use Drupal\address\Repository\CountryRepository;

/**
 * The address module's country list, with IIED's names in English.
 *
 * The address module takes its names from the Unicode CLDR, which says
 * 'Vietnam' and 'Gambia'. IIED says 'Viet Nam' and 'The Gambia'. Every name
 * the address module prints goes through this class: a field's formatter, a
 * views field or filter, a widget's select list.
 *
 * Other languages keep CLDR's name in their own language. A language with no
 * CLDR list falls back to English, and so gets IIED's names.
 *
 * Swapped in for address.country_repository by IiedUtilsServiceProvider.
 */
class IiedCountryRepository extends CountryRepository {

  /**
   * IIED's English names, keyed by country code.
   */
  const IIED_NAMES = [
    'GM' => 'The Gambia',
    'VN' => 'Viet Nam',
  ];

  /**
   * {@inheritdoc}
   */
  protected function loadDefinitions(string $locale): array {
    $definitions = parent::loadDefinitions($locale);
    if ($locale === 'en') {
      // array_replace() keeps each code where it is in the list, so The
      // Gambia stays between Gabon and Georgia in any select list.
      $definitions = array_replace($definitions, self::IIED_NAMES);
    }
    return $definitions;
  }

}
