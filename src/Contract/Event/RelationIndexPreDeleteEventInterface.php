<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\RelationIndexInterface;

interface RelationIndexPreDeleteEventInterface extends PreDeleteEventInterface
{
    #[\Override]
    public function getElement(): RelationIndexInterface;
}
