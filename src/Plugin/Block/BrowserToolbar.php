<?php

namespace Drupal\stop14_tools\Plugin\Block;

use Drupal\Core\Block\BlockBase;
use Drupal\Core\Block\Attribute\Block;
use Drupal\Core\StringTranslation\TranslatableMarkup;

#[Block(
  id: 'stop14_tools_browser_toolbar',
  admin_label: new TranslatableMarkup('Stop14 Browser Toolbar'),
  category: new TranslatableMarkup('Stop14'),
)]
class BrowserToolbar extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function build() {
    $build['content'] = [
      '#theme' => 'stop14_browser_toolbar',
      '#attached' =>[
        'library' => [
          'stop14_tools/browsertools',
        ],
      ],

    ];
    return $build;
  }

}
