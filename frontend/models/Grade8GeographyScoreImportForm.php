<?php

declare(strict_types=1);

namespace frontend\models;

class Grade8GeographyScoreImportForm extends Grade8BiologyScoreImportForm
{
    protected function scoreField(): string
    {
        return 'dl';
    }

    protected function scoreLabel(): string
    {
        return '地理';
    }
}
