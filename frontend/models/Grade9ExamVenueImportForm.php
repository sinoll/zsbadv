<?php

declare(strict_types=1);

namespace frontend\models;

class Grade9ExamVenueImportForm extends ExamVenueImportForm
{
    /**
     * @return list<string>
     */
    protected function requiredDbfColumns(): array
    {
        return ['bmh', 'zkzh', 'sfzh', 'xm', 'byxxdm'];
    }

    protected function registrationTable(): string
    {
        return '{{%zk}}';
    }

    /**
     * @param array{bmh: string, zkzh: string, bkkm: string, sfzh: string, xm: string, school_code: string} $row
     * @return array<string, string>
     */
    protected function venueUpdateAttributes(array $row): array
    {
        return ['zkzh' => $row['zkzh']];
    }

    /**
     * @param int|string $studentId
     * @param array{bmh: string, zkzh: string, bkkm: string, sfzh: string, xm: string, school_code: string} $row
     * @return array<string, int|string>
     */
    protected function newRegistrationAttributes(int|string $studentId, array $row): array
    {
        return [
            'stu_id' => $studentId,
            'bmh' => $row['bmh'],
            'bmYear' => (int) $this->bmYear,
            'school_code' => $row['school_code'],
            'zkzh' => $row['zkzh'],
        ];
    }
}
