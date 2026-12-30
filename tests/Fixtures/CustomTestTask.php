<?php

declare(strict_types=1);

use GrumPHP\Runner\TaskResultInterface;
use GrumPHP\Task\Context\ContextInterface;
use Wunderio\GrumPHP\Task\AbstractProcessingTask;

/**
 * Class CustomTestTask.
 *
 * Extender class for test cases.
 */
class CustomTestTask extends AbstractProcessingTask {

  /**
   * {@inheritdoc}
   */
  public function run(ContextInterface $context): TaskResultInterface {}

}
