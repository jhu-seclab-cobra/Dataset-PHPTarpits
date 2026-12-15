<?php

class Footer
{
    public string $caption = '';

    public function render(): void
    {
        // XSS vulnerability
        echo $this->caption;
    }
}

$input = $_GET["p1"];
$footer = new Footer();
register_shutdown_function(function () use ($footer, $input): void {
    $footer->caption = 'Prepared by ' . trim($input);
});
register_shutdown_function([$footer, 'render']);
