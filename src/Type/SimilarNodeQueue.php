<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Type;

use Syndesi\CypherDataStructures\Contract\NodeInterface;
use Syndesi\CypherEntityManager\Contract\SimilarNodeQueueInterface;
use Syndesi\CypherEntityManager\Exception\InvalidArgumentException;
use Syndesi\CypherEntityManager\Helper\StructureHelper;

class SimilarNodeQueue implements SimilarNodeQueueInterface
{
    /**
     * @var \SplQueue<NodeInterface>
     */
    private \SplQueue $queue;
    private ?string $nodeStructure = null;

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
    public function enqueue(NodeInterface $node): SimilarNodeQueueInterface
    {
        if (null === $this->nodeStructure) {
            $this->nodeStructure = StructureHelper::getNodeStructure($node);
        }
        if (!$this->supports($node)) {
            throw InvalidArgumentException::createForNotSimilar(NodeInterface::class, $this->nodeStructure, StructureHelper::getNodeStructure($node));
        }
        $this->queue->enqueue($node);

        return $this;
    }

    #[\Override]
    public function dequeue(): ?NodeInterface
    {
        return $this->queue->dequeue();
    }

    #[\Override]
    public function count(): int
    {
        return $this->queue->count();
    }

    #[\Override]
    public function supports(NodeInterface $node): bool
    {
        if (null === $this->nodeStructure) {
            return true;
        }

        return $this->nodeStructure === StructureHelper::getNodeStructure($node);
    }
}
