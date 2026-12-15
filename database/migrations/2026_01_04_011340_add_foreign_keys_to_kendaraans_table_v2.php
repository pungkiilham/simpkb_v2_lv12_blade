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
        Schema::table('kendaraans', function (Blueprint $table) {
            // Check if columns don't exist before adding
            if (!Schema::hasColumn('kendaraans', 'kelasjalan_id')) {
                $table->unsignedBigInteger('kelasjalan_id')->nullable()->after('status');
            }
            if (!Schema::hasColumn('kendaraans', 'fuel_id')) {
                $table->unsignedBigInteger('fuel_id')->nullable()->after('kelasjalan_id');
            }
            if (!Schema::hasColumn('kendaraans', 'vehicle_brand_id')) {
                $table->unsignedBigInteger('vehicle_brand_id')->nullable()->after('fuel_id');
            }
            if (!Schema::hasColumn('kendaraans', 'vehicle_type_id')) {
                $table->unsignedBigInteger('vehicle_type_id')->nullable()->after('vehicle_brand_id');
            }
            if (!Schema::hasColumn('kendaraans', 'vehicle_varian_type_id')) {
                $table->unsignedBigInteger('vehicle_varian_type_id')->nullable()->after('vehicle_type_id');
            }
            if (!Schema::hasColumn('kendaraans', 'vehicle_varian_id')) {
                $table->unsignedBigInteger('vehicle_varian_id')->nullable()->after('vehicle_varian_type_id');
            }
            if (!Schema::hasColumn('kendaraans', 'vehicle_sub_id')) {
                $table->unsignedBigInteger('vehicle_sub_id')->nullable()->after('vehicle_varian_id');
            }
            if (!Schema::hasColumn('kendaraans', 'user_id')) {
                $table->unsignedBigInteger('user_id')->nullable()->after('vehicle_sub_id');
            }
            if (!Schema::hasColumn('kendaraans', 'area_id')) {
                $table->unsignedBigInteger('area_id')->nullable()->after('user_id');
            }
        });

        // Add foreign key constraints using try-catch to prevent duplicate errors
        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('kelasjalan_id')->references('kelasjalan_id')->on('DataKlsJln')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('fuel_id')->references('fuel_id')->on('DataFuel')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('vehicle_brand_id')->references('vehicle_brand_id')->on('DataBrand')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('vehicle_type_id')->references('vehicle_type_id')->on('DataVehicleType')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('vehicle_varian_type_id')->references('vehicle_varian_type_id')->on('DataVarianType')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('vehicle_varian_id')->references('vehicle_varian_id')->on('VarianData')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('vehicle_sub_id')->references('vehicle_sub_id')->on('DataSubVehicle')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('user_id')->references('user_id')->on('DataUser')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }

        try {
            Schema::table('kendaraans', function (Blueprint $table) {
                $table->foreign('area_id')->references('area_id')->on('DataArea')->onDelete('set null');
            });
        } catch (\Exception $e) {
            // Foreign key already exists, skip
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            // Drop foreign key constraints if exist
            try {
                $table->dropForeign(['kelasjalan_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['fuel_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['vehicle_brand_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['vehicle_type_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['vehicle_varian_type_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['vehicle_varian_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['vehicle_sub_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['user_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            try {
                $table->dropForeign(['area_id']);
            } catch (\Exception $e) {
                // Foreign key doesn't exist, skip
            }

            // Drop columns if exist
            if (Schema::hasColumn('kendaraans', 'kelasjalan_id')) {
                $table->dropColumn('kelasjalan_id');
            }
            if (Schema::hasColumn('kendaraans', 'fuel_id')) {
                $table->dropColumn('fuel_id');
            }
            if (Schema::hasColumn('kendaraans', 'vehicle_brand_id')) {
                $table->dropColumn('vehicle_brand_id');
            }
            if (Schema::hasColumn('kendaraans', 'vehicle_type_id')) {
                $table->dropColumn('vehicle_type_id');
            }
            if (Schema::hasColumn('kendaraans', 'vehicle_varian_type_id')) {
                $table->dropColumn('vehicle_varian_type_id');
            }
            if (Schema::hasColumn('kendaraans', 'vehicle_varian_id')) {
                $table->dropColumn('vehicle_varian_id');
            }
            if (Schema::hasColumn('kendaraans', 'vehicle_sub_id')) {
                $table->dropColumn('vehicle_sub_id');
            }
            if (Schema::hasColumn('kendaraans', 'user_id')) {
                $table->dropColumn('user_id');
            }
            if (Schema::hasColumn('kendaraans', 'area_id')) {
                $table->dropColumn('area_id');
            }
        });
    }
};
