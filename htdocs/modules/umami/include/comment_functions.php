<?php

declare(strict_types=1);

function umami_comments_approve(\XoopsComment $comment): bool
{
    return true;
}

function umami_comments_update(int $itemId, int $totalNum): bool
{
    return true;
}
