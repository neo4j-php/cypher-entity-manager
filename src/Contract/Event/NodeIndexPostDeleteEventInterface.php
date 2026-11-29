<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\NodeIndexInterface;

interface NodeIndexPostDeleteEventInterface extends PostDeleteEventInterface
{
    #[\Override]
    public function getElement(): NodeIndexInterface;
}
