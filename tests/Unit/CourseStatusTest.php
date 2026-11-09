<?php

namespace Tests\Unit;

use App\Enums\CourseStatus;
use PHPUnit\Framework\TestCase;

class CourseStatusTest extends TestCase
{
    public function test_active_status_has_a_public_label(): void
    {
        $this->assertSame('Active', CourseStatus::Active->label());
    }
}
