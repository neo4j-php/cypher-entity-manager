<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\NodeConstraintInterface;

interface NodeConstraintPreCreateEventInterface extends PreCreateEventInterface
{
    #[\Override]
    public function getElement(): NodeConstraintInterface;
}
