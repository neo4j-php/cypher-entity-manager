<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Contract\Event;

use Syndesi\CypherDataStructures\Contract\RelationInterface;

interface RelationPostMergeEventInterface extends PostMergeEventInterface
{
    #[\Override]
    public function getElement(): RelationInterface;
}
