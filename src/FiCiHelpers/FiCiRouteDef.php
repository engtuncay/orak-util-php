<?php

namespace Engtuncay\Phputils8\FiCiHelpers;

use Closure;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Route Definition Class for CodeIgniter 4
 */
class FiCiRouteDef
{
  private array $verbs;
  private string $fullPath;
  private string|array|Closure $handler;
  private ?array $options;

  public function __construct(
    array                $verbs = [],
    string               $fullPath = '',
    string|array|Closure $handler = '',
    ?array               $options = null
  )
  {
    $this->verbs = $verbs;
    $this->fullPath = $fullPath;
    $this->handler = $handler;
    $this->options = $options;
  }

  //Constructor Property Promotion (kısa yazım)
//  /**
//   * @param list<string> $verbs
//   * @param string $fullPath
//   * @param array<array-key, mixed>|(Closure(mixed...): (ResponseInterface|string|void))|string $handler
//   * @param array<string, mixed>|null $options
//   */
//  public function __construct(
//    private array                $verbs = [],
//    private string               $fullPath = '',
//    private string|array|Closure $handler = '',
//    private ?array               $options = null
//  )
//  {
//  }

  // Getter and Setter methods

  public function getVerbs(): array
  {
    return $this->verbs;
  }

  public function setVerbs(array $verbs): self
  {
    $this->verbs = $verbs;
    return $this;
  }

  public function getFullPath(): string
  {
    return $this->fullPath;
  }

  public function setFullPath(string $fullPath): self
  {
    $this->fullPath = $fullPath;
    return $this;
  }

  public function getHandler(): string|array|Closure
  {
    return $this->handler;
  }

  public function setHandler(string|array|Closure $handler): self
  {
    $this->handler = $handler;
    return $this;
  }

  public function getOptions(): ?array
  {
    return $this->options;
  }

  public function setOptions(?array $options): self
  {
    $this->options = $options;
    return $this;
  }
}
