<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Drop triggers if they already exist (safe)
        DB::unprepared('DROP TRIGGER IF EXISTS pricings_before_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS pricings_before_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS currency_after_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS currency_after_update;');

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER pricings_before_insert
            BEFORE INSERT ON pricings
            FOR EACH ROW
            BEGIN
                DECLARE rate BIGINT;
                IF NEW.currency <> 'IRT' THEN
                    -- pick latest rate for the currency
                    SELECT rate_to_irt
                    INTO rate
                    FROM currency_exchange_rates
                    WHERE currency = NEW.currency
                    LIMIT 1;

                    IF rate IS NOT NULL THEN
                        SET NEW.price_in_irt = NEW.price * rate;
                    ELSE
                        SET NEW.price_in_irt = NULL; -- no known rate
                    END IF;
                ELSE
                    SET NEW.price_in_irt = NEW.price;
                END IF;
            END;
            SQL
        );

        DB::unprepared(<<<'SQL'
            CREATE TRIGGER pricings_before_update
            BEFORE UPDATE ON pricings
            FOR EACH ROW
            BEGIN
                DECLARE rate BIGINT;
                IF NEW.currency <> 'IRT' THEN
                    -- pick latest rate for the currency
                    SELECT rate_to_irt
                    INTO rate
                    FROM currency_exchange_rates
                    WHERE currency = NEW.currency
                    LIMIT 1;

                    IF rate IS NOT NULL THEN
                        SET NEW.price_in_irt = NEW.price * rate;
                    ELSE
                        SET NEW.price_in_irt = NULL; -- no known rate
                    END IF;
                ELSE
                    SET NEW.price_in_irt = NEW.price;
                END IF;
            END;
            SQL
        );

        // Trigger: when a currency rate is inserted, update pricings (only for future tour_dates in Tehran time)
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER currency_after_insert
            AFTER INSERT ON currency_exchange_rates
            FOR EACH ROW
            BEGIN
                IF NEW.rate_to_irt IS NOT NULL THEN
                    UPDATE pricings AS p
                    INNER JOIN `tour_dates` as `td` on `tour_date_id` = `td`.`id` AND `td`.`start_date` > DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', 'Asia/Tehran'))
                    SET p.price_in_irt = p.price * NEW.rate_to_irt
                    WHERE p.currency = NEW.currency;
                    -- WHERE (p.currency = NEW.currency AND p.price IS NOT NULL);
                END IF;
            END;
            SQL
        );

        // Trigger: when a currency rate changes, update pricings (only for future tour_dates in Tehran time)
        DB::unprepared(<<<'SQL'
            CREATE TRIGGER currency_after_update
            AFTER UPDATE ON currency_exchange_rates
            FOR EACH ROW
            BEGIN
                UPDATE pricings AS p
                INNER JOIN `tour_dates` as `td` on `tour_date_id` = `td`.`id` AND `td`.`start_date` > DATE(CONVERT_TZ(UTC_TIMESTAMP(), '+00:00', 'Asia/Tehran'))
                SET p.price_in_irt = p.price * NEW.rate_to_irt
                WHERE p.currency = NEW.currency;
                -- WHERE (p.currency = NEW.currency AND p.price IS NOT NULL);
            END;
            SQL
        );
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS pricings_before_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS pricings_before_update;');
        DB::unprepared('DROP TRIGGER IF EXISTS currency_after_insert;');
        DB::unprepared('DROP TRIGGER IF EXISTS currency_after_update;');
    }
};
