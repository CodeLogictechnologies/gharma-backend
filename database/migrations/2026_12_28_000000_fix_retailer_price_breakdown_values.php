<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('retailer_prices', function (Blueprint $table) {
            if (!Schema::hasColumn('retailer_prices', 'price_before_discount')) {
                $table->decimal('price_before_discount', 15, 2)->nullable()->after('price');
            }
            if (!Schema::hasColumn('retailer_prices', 'price_after_discount')) {
                $table->decimal('price_after_discount', 15, 2)->nullable()->after('price_before_discount');
            }
        });

        // Backfill existing retailer prices that were saved without the computed breakdown.
        DB::statement("
            UPDATE retailer_prices rp
            SET
                price_before_discount = ROUND(
                    (
                        rp.price
                        + CASE
                            WHEN i.excise_status = 'Y' THEN
                                CASE
                                    WHEN i.excise_type = 'percentage' THEN rp.price * COALESCE(i.excise_percentage, 0) / 100
                                    ELSE COALESCE(i.excise_value, 0)
                                END
                            ELSE 0
                          END
                    ) * (1 + (
                        CASE WHEN i.vat_status = 'Y' THEN COALESCE(i.vat_percent, 0) ELSE 0 END
                    ) / 100),
                    2
                ),
                price_after_discount = ROUND(
                    (
                        rp.price
                        - CASE
                            WHEN iv.discount_type = 'percentage' THEN rp.price * COALESCE(iv.discount, 0) / 100
                            WHEN iv.discount_type = 'fixed' THEN COALESCE(iv.discount_amount, 0)
                            ELSE 0
                          END
                        + CASE
                            WHEN i.excise_status = 'Y' THEN
                                CASE
                                    WHEN i.excise_type = 'percentage' THEN rp.price * COALESCE(i.excise_percentage, 0) / 100
                                    ELSE COALESCE(i.excise_value, 0)
                                END
                            ELSE 0
                          END
                    ) * (1 + (
                        CASE WHEN i.vat_status = 'Y' THEN COALESCE(i.vat_percent, 0) ELSE 0 END
                    ) / 100),
                    2
                )
            FROM items i
            LEFT JOIN itemvariations iv ON iv.id = rp.variation_id
            WHERE rp.itemid = i.id
              AND (rp.price_before_discount IS NULL OR rp.price_after_discount IS NULL)
        ");
    }

    public function down(): void
    {
        // Backfilled values are intentionally preserved.
    }
};
