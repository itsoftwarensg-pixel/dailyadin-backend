<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('team_departments', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_department_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('role');
            $table->string('photo')->nullable();
            $table->string('portrait_class_name')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->boolean('is_leadership')->default(false);
            $table->boolean('is_digital_lead')->default(false);
            $table->boolean('fill_portrait')->default(false);
            $table->timestamps();
        });

        // Import the existing public team page once, preserving its order and portraits.
        $initial = json_decode(file_get_contents(database_path('seeders/team-data.json')), true, 512, JSON_THROW_ON_ERROR);
        foreach ($initial['leadership'] as $order => $person) {
            DB::table('team_members')->insert([
                'name' => $person['name'], 'role' => $person['role'], 'photo' => $person['photo'],
                'sort_order' => $order, 'is_leadership' => true, 'is_visible' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        if (!empty($initial['digitalLead'])) {
            $person = $initial['digitalLead'];
            DB::table('team_members')->insert([
                'name' => $person['name'], 'role' => $person['role'], 'photo' => $person['photo'],
                'sort_order' => 0, 'is_digital_lead' => true, 'is_visible' => true,
                'created_at' => now(), 'updated_at' => now(),
            ]);
        }
        foreach ($initial['departments'] as $order => $section) {
            $departmentId = DB::table('team_departments')->insertGetId([
                'slug' => $section['slug'], 'title' => $section['title'], 'sort_order' => $order,
                'is_visible' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($section['members'] as $memberOrder => $person) {
                DB::table('team_members')->insert([
                    'team_department_id' => $departmentId, 'name' => $person['name'],
                    'role' => $person['role'], 'photo' => $person['photo'],
                    'portrait_class_name' => $person['portrait_class_name'] ?? null,
                    'fill_portrait' => $person['fill_portrait'], 'sort_order' => $memberOrder,
                    'is_visible' => true, 'is_leadership' => false,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('team_members');
        Schema::dropIfExists('team_departments');
    }
};
