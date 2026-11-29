<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\RelationInterface;

interface RelationPreCreateEventInterface extends PreCreateEventInterface
{
    #[\Override]
    public function getElement(): RelationInterface;
}
