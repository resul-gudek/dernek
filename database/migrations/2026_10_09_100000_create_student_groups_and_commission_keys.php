<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menüdeki Lise/Ortaokul komisyonu sayfalarının teşkilat ağacındaki karşılığını adına bağımlı olmadan bulmak için.
        Schema::table('org_units', function (Blueprint $table) {
            $table->string('key')->nullable()->unique()->after('name');
        });

        $rootId = DB::table('org_units')->whereNull('parent_id')->where('name', 'İlçe Başkanı')->value('id');
        if ($rootId) {
            foreach (['Liseler Komisyonu' => 'lise', 'Ortaokullar Komisyonu' => 'ortaokul', 'Üniversite Komisyonu' => 'universite'] as $name => $key) {
                DB::table('org_units')->where('parent_id', $rootId)->where('name', $name)->update(['key' => $key]);
            }
        }

        // Karavan (lise) ve Kâşif (ortaokul) grupları ile öğrencileri.
        Schema::create('student_groups', function (Blueprint $table) {
            $table->id();
            $table->string('type')->index();
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('group_students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_group_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('parent_name')->nullable();
            $table->string('parent_phone')->nullable();
            $table->string('grade')->nullable();
            $table->string('school')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('group_students');
        Schema::dropIfExists('student_groups');
        Schema::table('org_units', fn (Blueprint $table) => $table->dropColumn('key'));
    }
};
