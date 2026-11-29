<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\NodeInterface;

interface NodePreCreateEventInterface extends PreCreateEventInterface
{
    #[\Override]
    public function getElement(): NodeInterface;
}
