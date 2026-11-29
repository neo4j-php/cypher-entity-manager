<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\NodeInterface;

interface NodePostCreateEventInterface extends PostCreateEventInterface
{
    #[\Override]
    public function getElement(): NodeInterface;
}
