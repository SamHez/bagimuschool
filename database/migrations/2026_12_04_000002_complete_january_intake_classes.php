<?php

use App\Models\Intake;
use App\Models\IntakeClass;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        $intake = Intake::where('term', 'January Intake')->where('academic_year', 2027)->first();

        if ($intake !== null) {
            IntakeClass::openSchoolClasses($intake);
        }
    }

    public function down(): void
    {
        // Classes can have applications and staff changes after this migration.
    }
};
