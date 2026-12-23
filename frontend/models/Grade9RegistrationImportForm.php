<?php

declare(strict_types=1);

namespace frontend\models;

class Grade9RegistrationImportForm extends Grade8RegistrationImportForm
{
    protected function registrationTable(): string
    {
        return '{{%zk}}';
    }
}
