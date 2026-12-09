<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Add electric scooter and detailed EV attributes to vehicles table
        Schema::table('vehicles', function (Blueprint $table) {
            if (!Schema::hasColumn('vehicles', 'model_variant')) {
                $table->string('model_variant', 100)->nullable()->after('brand');
            }
            if (!Schema::hasColumn('vehicles', 'category')) {
                $table->string('category', 100)->nullable()->after('type');
            }
            if (!Schema::hasColumn('vehicles', 'daily_price')) {
                $table->decimal('daily_price', 10, 2)->nullable()->after('price_per_hour');
            }
            if (!Schema::hasColumn('vehicles', 'registration_number')) {
                $table->string('registration_number', 50)->nullable()->after('city');
            }
            if (!Schema::hasColumn('vehicles', 'colour')) {
                $table->string('colour', 50)->nullable()->after('registration_number');
            }
            if (!Schema::hasColumn('vehicles', 'manufacturing_year')) {
                $table->integer('manufacturing_year')->nullable()->after('colour');
            }
            if (!Schema::hasColumn('vehicles', 'battery_voltage')) {
                $table->string('battery_voltage', 50)->nullable()->after('battery_capacity');
            }
            if (!Schema::hasColumn('vehicles', 'charging_connector_type')) {
                $table->string('charging_connector_type', 100)->nullable()->after('charging_time');
            }
            if (!Schema::hasColumn('vehicles', 'top_speed')) {
                $table->string('top_speed', 50)->nullable()->after('charging_connector_type');
            }
            if (!Schema::hasColumn('vehicles', 'security_deposit')) {
                $table->decimal('security_deposit', 10, 2)->default(1000.00)->after('price_per_hour');
            }
            if (!Schema::hasColumn('vehicles', 'dashboard_image')) {
                $table->string('dashboard_image', 2048)->nullable()->after('interior_image');
            }
            if (!Schema::hasColumn('vehicles', 'battery_image')) {
                $table->string('battery_image', 2048)->nullable()->after('dashboard_image');
            }
            if (!Schema::hasColumn('vehicles', 'charging_port_image')) {
                $table->string('charging_port_image', 2048)->nullable()->after('battery_image');
            }
            if (!Schema::hasColumn('vehicles', 'charging_image')) {
                $table->string('charging_image', 2048)->nullable()->after('charging_port_image');
            }
        });

        // 2. vehicle_images table
        if (!Schema::hasTable('vehicle_images')) {
            Schema::create('vehicle_images', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
                $table->string('image_url', 2048);
                $table->string('view_type', 50)->default('gallery'); // main, front, side, rear, interior, dashboard, battery, charging_port, charging
                $table->boolean('is_primary')->default(false);
                $table->integer('display_order')->default(0);
                $table->timestamps();
            });
        }

        // 3. vehicle_battery_details table
        if (!Schema::hasTable('vehicle_battery_details')) {
            Schema::create('vehicle_battery_details', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
                $table->string('battery_capacity', 50)->nullable();
                $table->string('battery_type', 100)->nullable();
                $table->string('battery_voltage', 50)->nullable();
                $table->string('charging_time', 50)->nullable();
                $table->integer('estimated_range')->nullable();
                $table->string('connector_type', 100)->nullable();
                $table->string('top_speed', 50)->nullable();
                $table->string('motor_power', 50)->nullable();
                $table->timestamps();
            });
        }

        // 4. pickup_hubs table
        if (!Schema::hasTable('pickup_hubs')) {
            Schema::create('pickup_hubs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('city_id')->nullable()->constrained('cities')->nullOnDelete();
                $table->string('city', 100);
                $table->string('name', 255);
                $table->text('address')->nullable();
                $table->string('status', 20)->default('active');
                $table->timestamps();
            });
        }

        // 5. vehicle_city_availability table
        if (!Schema::hasTable('vehicle_city_availability')) {
            Schema::create('vehicle_city_availability', function (Blueprint $table) {
                $table->id();
                $table->foreignId('vehicle_id')->constrained('vehicles')->onDelete('cascade');
                $table->string('city', 100);
                $table->boolean('available')->default(true);
                $table->decimal('price_per_hour', 10, 2)->nullable();
                $table->decimal('daily_price', 10, 2)->nullable();
                $table->decimal('security_deposit', 10, 2)->nullable();
                $table->string('pickup_hub', 255)->nullable();
                $table->timestamps();

                $table->unique(['vehicle_id', 'city']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle_city_availability');
        Schema::dropIfExists('pickup_hubs');
        Schema::dropIfExists('vehicle_battery_details');
        Schema::dropIfExists('vehicle_images');

        Schema::table('vehicles', function (Blueprint $table) {
            $table->dropColumn([
                'model_variant',
                'category',
                'daily_price',
                'registration_number',
                'colour',
                'manufacturing_year',
                'battery_voltage',
                'charging_connector_type',
                'top_speed',
                'security_deposit',
                'dashboard_image',
                'battery_image',
                'charging_port_image',
                'charging_image',
            ]);
        });
    }
};
