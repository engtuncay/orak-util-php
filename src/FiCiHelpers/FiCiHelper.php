<?php

namespace Engtuncay\Phputils8\FiCiHelpers;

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
   * Verilen controller sınıfındaki #[Route] attribute'larını CodeIgniter 4 RouteCollection eklenmesi için FiCiRouteDef nesnelerine dönüştürür.
   *
   * @param string $controllerClass Controller sınıfının tam namespace'i (örn. App\Controllers\MyController)
   * @return FiCiRouteDef[] Kaydedilen route tanımlarını içeren FiCiRouteDef nesnelerini döndürür.
   */
  public static function getRouteDefsByAtt(string $controllerClass): array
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

        // Sınıf ve metot options tanımları birleştirilir (metot öncelikli)
        $options = array_merge($classOptions, $route->options);

        // Tam namespace ile handler (CI4 defaultNamespace çakışmasını önler)
        $handler = '\\' . ltrim($reflectionClass->getName(), '\\') . '::' . $method->getName();

        $fiRouteEnt = new FiCiRouteDef($verbs, $fullPath, $handler, $options);
        $fiRouteEnts[] = $fiRouteEnt;
      }

      foreach ($method->getAttributes(FiCiRouteGet::class) as $attribute) {
        /** @var FiCiRouteGet $route */
        $route = $attribute->newInstance();

        // Tam yolu birleştir (CI4 baştaki '/' olmadan da çalışır)
        $methodPath = trim($route->path, '/');
        $fullPath = trim($prefix . '/' . $methodPath, '/');
        if ($fullPath === '') {
          $fullPath = '/';
        }

        // HTTP metotlarını küçük harfe çevir (CI4 match() için)
        //$verbs = array_map('strtolower', (array)$route->method);

        // Sınıf ve metot options tanımları birleştirilir (metot öncelikli)
        $options = array_merge($classOptions, $route->options);

        // Tam namespace ile handler (CI4 defaultNamespace çakışmasını önler)
        $handler = '\\' . ltrim($reflectionClass->getName(), '\\') . '::' . $method->getName();

        $fiRouteEnt = new FiCiRouteDef(['get'], $fullPath, $handler, $options);
        $fiRouteEnts[] = $fiRouteEnt;
      }

      foreach ($method->getAttributes(FiCiRoutePost::class) as $attribute) {
        /** @var FiCiRoutePost $route */
        $route = $attribute->newInstance();

        list($methodPath, $fullPath, $options, $handler) = self::formRouteDefs($route, $prefix, $classOptions, $reflectionClass, $method);

        $fiRouteEnt = new FiCiRouteDef(['post'], $fullPath, $handler, $options);
        $fiRouteEnts[] = $fiRouteEnt;
      }
    }

    return $fiRouteEnts;
  }

  /**
   * @param FiCiRoutePost $route
   * @param string $prefix
   * @param array $classOptions
   * @param ReflectionClass $reflectionClass
   * @param ReflectionMethod $method
   * @return array
   */
  public static function formRouteDefs(FiCiRoutePost $route, string $prefix, array $classOptions, ReflectionClass $reflectionClass, ReflectionMethod $method): array
  {

    // Tam yolu birleştir (CI4 baştaki '/' olmadan da çalışır)
    $methodPath = trim($route->path, '/');
    $fullPath = trim($prefix . '/' . $methodPath, '/');
    if ($fullPath === '') {
      $fullPath = '/';
    }

    // HTTP metotlarını küçük harfe çevir (CI4 match() için)
    //$verbs = array_map('strtolower', (array)$route->method);

    // Sınıf ve metot options tanımları birleştirilir (metot öncelikli)
    $options = array_merge($classOptions, $route->options);

    // Tam namespace ile handler (CI4 defaultNamespace çakışmasını önler)
    $handler = '\\' . ltrim($reflectionClass->getName(), '\\') . '::' . $method->getName();
    return array($methodPath, $fullPath, $options, $handler);

  }

}
