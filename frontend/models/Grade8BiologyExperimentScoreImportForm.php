<?php

declare(strict_types=1);

namespace frontend\models;

class Grade8BiologyExperimentScoreImportForm extends Grade8BiologyScoreImportForm
{
    protected function scoreField(): string
    {
        return 'swsy';
    }

    protected function scoreLabel(): string
    {
        return '生物实验';
    }
}
