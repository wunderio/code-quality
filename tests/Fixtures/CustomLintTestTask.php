<?php

declare(strict_types=1);

use GrumPHP\Linter\LinterInterface;
use Wunderio\GrumPHP\Task\AbstractLintTask;

/**
 * Class CustomLintTestTask.
 *
 * Extender class for test cases.
 */
class CustomLintTestTask extends AbstractLintTask {

  /**
   * {@inheritdoc}
   */
  public function configureLint(LinterInterface $linter): void {}

}
