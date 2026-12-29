<?php

declare(strict_types=1);

namespace Easner;

/**
 * One page: `$page->data` and `$page->has_more`. `autoPagingIterator()` walks this page and every page after it.
 *
 * @property-read list<EasnerObject> $data
 * @property-read bool $has_more
 */
final class ListObject extends EasnerObject
{
    /** @var (\Closure(string): ListObject)|null */
    private ?\Closure $next = null;

    /**
     * @internal
     * @param \Closure(string): ListObject $next
     */
    public function withNext(\Closure $next): self
    {
        $this->next = $next;
        return $this;
    }

    /** @return \Generator<int, EasnerObject> */
    public function autoPagingIterator(): \Generator
    {
        $page = $this;
        while (true) {
            $last = null;
            foreach ($page->data as $item) {
                yield $item;
                $last = $item;
            }
            if (!$page->has_more || $last === null || !isset($last['id']) || $page->next === null) {
                return;
            }
            $page = ($page->next)($last['id']);
        }
    }
}
