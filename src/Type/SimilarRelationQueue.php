<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Type;

use Syndesi\CypherDataStructures\Contract\RelationInterface;
use Syndesi\CypherEntityManager\Contract\SimilarRelationQueueInterface;
use Syndesi\CypherEntityManager\Exception\InvalidArgumentException;
use Syndesi\CypherEntityManager\Helper\StructureHelper;

class SimilarRelationQueue implements SimilarRelationQueueInterface
{
    /**
     * @var \SplQueue<RelationInterface>
     */
    private \SplQueue $queue;
    private ?string $relationStructure = null;

    public function __construct()
    {
        $this->queue = new \SplQueue();
    }

    #[\Override]
    public function current(): mixed
    {
        return $this->queue->current();
    }

    #[\Override]
    public function next(): void
    {
        $this->queue->next();
    }

    #[\Override]
    public function key(): mixed
    {
        return $this->queue->key();
    }

    #[\Override]
    public function valid(): bool
    {
        return $this->queue->valid();
    }

    #[\Override]
    public function rewind(): void
    {
        $this->queue->rewind();
    }

    /**
     * @throws InvalidArgumentException
     */
    #[\Override]
    public function enqueue(RelationInterface $relation): SimilarRelationQueueInterface
    {
        if (null === $this->relationStructure) {
            $this->relationStructure = StructureHelper::getRelationStructure($relation);
        }
        if (!$this->supports($relation)) {
            throw InvalidArgumentException::createForNotSimilar(RelationInterface::class, $this->relationStructure, StructureHelper::getRelationStructure($relation));
        }
        $this->queue->enqueue($relation);

        return $this;
    }

    #[\Override]
    public function dequeue(): ?RelationInterface
    {
        return $this->queue->dequeue();
    }

    #[\Override]
    public function supports(RelationInterface $relation): bool
    {
        if (null === $this->relationStructure) {
            return true;
        }

        return $this->relationStructure === StructureHelper::getRelationStructure($relation);
    }

    #[\Override]
    public function count(): int
    {
        return $this->queue->count();
    }
}
