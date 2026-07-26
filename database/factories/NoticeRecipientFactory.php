<?php

namespace Database\Factories;

use App\Models\Notice;
use App\Models\NoticeRecipient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<NoticeRecipient>
 */
class NoticeRecipientFactory extends Factory
{
    protected $model = NoticeRecipient::class;

    public function definition(): array
    {
        return [
            'notice_id' => Notice::factory(),
            'role' => 'teacher',
            'class_id' => null,
        ];
    }
}
