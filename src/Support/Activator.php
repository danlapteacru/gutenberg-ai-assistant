<?php

declare(strict_types=1);

namespace DanLapteacru\AiEditorAssistant\Support;

use DanLapteacru\AiEditorAssistant\Logging\Schema;

class Activator
{
    public static function activate(): void
    {
        Schema::create();
    }
}
