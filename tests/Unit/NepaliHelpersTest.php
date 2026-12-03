<?php

namespace Tests\Unit;

use App\Services\BikramSambatService;
use App\Services\NepaliNumberService;
use Carbon\Carbon;
use Tests\TestCase;

class NepaliHelpersTest extends TestCase
{
    public function test_bikram_sambat_conversion(): void
    {
        $service = app(BikramSambatService::class);
        $bs = $service->toBs(Carbon::create(2026, 4, 14));

        $this->assertSame(2083, $bs['year']);
        $this->assertSame(1, $bs['month']);
        $this->assertSame(1, $bs['day']);
    }

    public function test_nepali_numerals_and_npr_formatting(): void
    {
        $this->assertSame('रु १,२५०', NepaliNumberService::formatCurrency(1250, true));
        $this->assertSame('रु 1,25,000', NepaliNumberService::formatCurrency(125000, false));
        $this->assertSame('२०८३', NepaliNumberService::toNepaliDigits(2083));
    }
}
