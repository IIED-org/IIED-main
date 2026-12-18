<?php

namespace Drupal\iied_utils;

use Drupal\Core\DependencyInjection\ContainerBuilder;
use Drupal\Core\DependencyInjection\ServiceProviderBase;

/**
 * Alters other modules' services.
 *
 * Drupal finds this class by its name, the module's name in CamelCase then
 * 'ServiceProvider', so iied_utils.services.yml doesn't list it. It runs only
 * when the container is rebuilt: drush cr.
 */
class IiedUtilsServiceProvider extends ServiceProviderBase {

  /**
   * {@inheritdoc}
   */
  public function alter(ContainerBuilder $container) {
    // IIED's country names: see IiedCountryRepository. This module doesn't
    // depend on address, so the service may not be there.
    if ($container->hasDefinition('address.country_repository')) {
      $container->getDefinition('address.country_repository')
        ->setClass(IiedCountryRepository::class);
    }
  }

}
