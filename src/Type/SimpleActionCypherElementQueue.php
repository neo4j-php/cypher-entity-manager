<?php

declare(strict_types=1);

namespace Syndesi\CypherEntityManager\Type;

use Syndesi\CypherEntityManager\Contract\ActionCypherElementInterface;
use Syndesi\CypherEntityManager\Contract\ActionCypherElementQueueInterface;

class SimpleActionCypherElementQueue implements ActionCypherElementQueueInterface
{
    /**
     * @var \SplQueue<ActionCypherElementInterface>
     */
    private \SplQueue $queue;

    public function __construct()
    {
        $this->queue = new \SplQueue();
    }

    #[\Override]
    public function enqueue(ActionCypherElementInterface $element): self
    {
        $this->queue->enqueue($element);

        return $this;
    }

    #[\Override]
    public function dequeue(): ActionCypherElementInterface
    {
        return $this->queue->dequeue();
    }

    #[\Override]
    public function preFlush(): self
    {
        return $this;
    }

    #[\Override]
    public function postFlush(): self
    {
        return $this;
    }

    #[\Override]
    public function clear(): self
    {
        $this->queue = new \SplQueue();

        return $this;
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
}
