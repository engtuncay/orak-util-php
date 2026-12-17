<?php

namespace Engtuncay\Phputils8\FiCiHelpers;

/**
 * Route Definition Class for CodeIgniter 4
 */
class FiCiRouteDef
{
  // Fields
  private $verbs;
  private $fullPath;
  private $handler;
  private $options;

  // Getters and Setters

  /**
   * @return mixed
   */
  public function getVerbs()
  {
    return $this->verbs;
  }

  /**
   * @param mixed $verbs
   */
  public function setVerbs($verbs): void
  {
    $this->verbs = $verbs;
  }

  /**
   * @return mixed
   */
  public function getFullPath()
  {
    return $this->fullPath;
  }

  /**
   * @param mixed $fullPath
   */
  public function setFullPath($fullPath): void
  {
    $this->fullPath = $fullPath;
  }

  /**
   * @return mixed
   */
  public function getHandler()
  {
    return $this->handler;
  }

  /**
   * @param mixed $handler
   */
  public function setHandler($handler): void
  {
    $this->handler = $handler;
  }

  /**
   * @return mixed
   */
  public function getOptions()
  {
    return $this->options;
  }

  /**
   * @param mixed $options
   */
  public function setOptions($options): void
  {
    $this->options = $options;
  }


}
