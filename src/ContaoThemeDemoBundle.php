<?php

declare(strict_types=1);

namespace NutshellFramework\ContaoThemeDemoBundle;

use Symfony\Component\HttpKernel\Bundle\Bundle;

class ContaoThemeDemoBundle extends Bundle
{
    public function getPath(): string
    {
        return \dirname(__DIR__);
    }
}
