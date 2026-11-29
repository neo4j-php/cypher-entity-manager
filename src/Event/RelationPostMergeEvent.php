<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Event;

use Syndesi\CypherDataStructures\Contract\RelationInterface;
use Syndesi\CypherEntityManager\Contract\Event\RelationPostMergeEventInterface;
use Syndesi\CypherEntityManager\Trait\StoppableEventTrait;

class RelationPostMergeEvent implements RelationPostMergeEventInterface
{
    use StoppableEventTrait;

    public function __construct(private RelationInterface $element)
    {
    }

    #[\Override]
    public function getElement(): RelationInterface
    {
        return $this->element;
    }
}
