<?php

namespace Engtuncay\Phputils8\FiCiHelpers;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_METHOD | Attribute::IS_REPEATABLE)]
class FiCiRoute
{
  /**
   * @param string $path Rota yolu (ör. '/users/{id}' veya 'users/(:num)')
   * @param string|string[] $method HTTP metodu ('GET', 'POST' veya ['GET', 'POST'])
   * @param array $options CI4 rota seçenekleri (ör. ['filter' => 'auth', 'as' => 'user.show'])
   */
  public function __construct(
      public string $path,
      public string|array $method = 'GET',
      public array $options = []
  ) {
    //
  }
}
