<?php

namespace Engtuncay\Phputils8\FiCiHelpers;

use App\Attributes\Route;
use ReflectionClass;
use ReflectionMethod;

//use CodeIgniter\Router\RouteCollection;

class FiCiHelper
{
  /**
   * Get a FiRouteEnt object for a given route name and controller.
   *
   * @param string $txRouteName
   * @param mixed $controller
   * @return FiRouteEnt
   */
  public static function getRouteEnt(string $txRouteName, mixed $controller): FiRouteEnt
  {
    // Fast class short name without Reflection 
    // eğer string ise direkt kullan, değilse get_class ile al
    if (is_string($controller)) {
      $controllerClass = $controller;
    } else {
      $controllerClass = get_class($controller);
    }

    $shortName = basename(str_replace('\\', '/', $controllerClass));

    // route -> method mapping: '-' and '/' become '_'
    $method = str_replace(['-', '/'], '_', $txRouteName);

    // Optional: ensure method exists on controller, otherwise fallback to 'index'
    if (!method_exists($controllerClass, $method)) {
      $method = 'index';
    }

    $txRouteName = str_replace('-', '_', $txRouteName);

    $fiRouteEnt = new FiRouteEnt();
    $fiRouteEnt->setTxRelUrl("/$txRouteName");
    $fiRouteEnt->setClassMethodTarget($shortName . '::' . $method);
    return $fiRouteEnt;
  }


  /**
   * Verilen controller sınıfındaki #[Route] attribute'larını CodeIgniter 4 RouteCollection'a kaydeder.
   *
   * @param string $controllerClass Controller sınıfının tam namespace'i (örn. App\Controllers\MyController)
   * @return FiCiRouteDef[] Kaydedilen route'ların FiCiRouteDef nesnelerini döndürür.
   */
  public function registerAttributeRoutes(string $controllerClass): array
  {
    $fiRouteEnts = [];

    // RouteCollection $routes
    try {
      $reflectionClass = new ReflectionClass($controllerClass);
    } catch (\ReflectionException $e) {
      return $fiRouteEnts; // Hata durumunda boş dizi döndür
    }

    // Sınıf seviyesinde prefix veya ortak options varsa al
    $prefix = '';
    $classOptions = [];
    $classAttrs = $reflectionClass->getAttributes(FiCiRoute::class);

    if (!empty($classAttrs)) {
      /** @var FiCiRoute $classRoute */
      $classRoute = $classAttrs[0]->newInstance();
      $prefix = trim($classRoute->path, '/');
      $classOptions = $classRoute->options;
    }

    foreach ($reflectionClass->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
      // Sadece bu sınıfta tanımlanan metotları al (BaseController metotlarını atla)
      if ($method->getDeclaringClass()->getName() !== $reflectionClass->getName()) {
        continue;
      }

      foreach ($method->getAttributes(FiCiRoute::class) as $attribute) {
        /** @var FiCiRoute $route */
        $route = $attribute->newInstance();

        // Tam yolu birleştir (CI4 baştaki '/' olmadan da çalışır)
        $methodPath = trim($route->path, '/');
        $fullPath = trim($prefix . '/' . $methodPath, '/');
        if ($fullPath === '') {
          $fullPath = '/';
        }

        // HTTP metotlarını küçük harfe çevir (CI4 match() için)
        $verbs = array_map('strtolower', (array)$route->method);

        // Sınıf ve metot seçeneklerini birleştir (metot öncelikli)
        $options = array_merge($classOptions, $route->options);

        // Tam namespace ile handler (CI4 defaultNamespace çakışmasını önler)
        $handler = '\\' . ltrim($reflectionClass->getName(), '\\') . '::' . $method->getName();


        $fiRouteEnt = new FiCiRouteDef();
        $fiRouteEnt->setVerbs($verbs);
        $fiRouteEnt->setFullPath($fullPath);
        $fiRouteEnt->setHandler($handler);
        $fiRouteEnt->setOptions($options);
        $fiRouteEnts[] = $fiRouteEnt;
      }
    }

    return $fiRouteEnts;
  }

}
