<?php

function previewName(int|string $page, string $fallback): string
{
    try {
        return pageName($page);
    } catch (TypeError $error) {
        return $fallback;
    }
}
