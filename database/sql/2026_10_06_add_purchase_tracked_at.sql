-- ============================================================================
-- Utsav by Shyamoraa – Meta Purchase de-duplication column
-- Use this ONLY if you cannot run `php artisan migrate` (e.g. Hostinger, no SSH).
-- Run once in phpMyAdmin -> database u181167636_utsavbyshya -> SQL tab.
-- ADDITIVE: adds 1 nullable column. Nothing is deleted or modified except the
-- new column's own backfill. TAKE A BACKUP (phpMyAdmin -> Export) FIRST.
-- ============================================================================

-- 1) New column (safe to re-run: IF NOT EXISTS, MariaDB 10.0.2+)
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `purchase_tracked_at` TIMESTAMP NULL DEFAULT NULL AFTER `delivered_at`;

-- 2) Backfill: all existing orders = "already tracked" (they can never fire Purchase)
UPDATE `orders`
   SET `purchase_tracked_at` = COALESCE(`created_at`, NOW())
 WHERE `purchase_tracked_at` IS NULL;

-- 3) Tell Laravel this migration is already applied (so a later `php artisan migrate` skips it)
INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_10_06_120000_add_purchase_tracked_at_to_orders_table', COALESCE(MAX(`batch`), 0) + 1
  FROM `migrations`;

-- ---------------------------------------------------------------------------
-- VERIFY
--   SHOW COLUMNS FROM `orders` LIKE 'purchase_tracked_at';
--   SELECT COUNT(*) AS untracked FROM `orders` WHERE `purchase_tracked_at` IS NULL;  -- must be 0
--
-- ROLLBACK (only if ever needed; removes just the new column)
--   ALTER TABLE `orders` DROP COLUMN `purchase_tracked_at`;
--   DELETE FROM `migrations` WHERE `migration` = '2026_10_06_120000_add_purchase_tracked_at_to_orders_table';
--
-- RE-TEST a TEST order's Purchase event (never do this for real customer orders):
--   UPDATE `orders` SET `purchase_tracked_at` = NULL WHERE `order_number` = 'US-XXXXXX-YYYYMMDD';
-- ---------------------------------------------------------------------------
