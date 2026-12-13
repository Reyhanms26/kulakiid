-- Menggeser SEMUA tanggal data dummy agar pesanan terbaru jatuh di HARI INI (supaya filter Harian ada isinya).
-- Aman dijalankan kapan saja setelah kulaki_full.sql / kulaki_dummy_150.sql; jalankan lagi di hari berikutnya untuk menggeser lagi.
USE `kulaki`;
SET @d = DATEDIFF(CURDATE(), (SELECT DATE(MAX(created_at)) FROM orders));
UPDATE orders SET order_no = CONCAT('T', order_no);
UPDATE orders SET created_at = DATE_ADD(created_at, INTERVAL @d DAY), updated_at = DATE_ADD(updated_at, INTERVAL @d DAY), handed_over_at = DATE_ADD(handed_over_at, INTERVAL @d DAY);
UPDATE orders SET order_no = CONCAT('KL-', DATE_FORMAT(created_at, '%y%m%d'), '-', RIGHT(order_no, 3));
UPDATE order_items SET created_at = DATE_ADD(created_at, INTERVAL @d DAY), updated_at = DATE_ADD(updated_at, INTERVAL @d DAY);
UPDATE kitchen_jobs SET started_at = DATE_ADD(started_at, INTERVAL @d DAY), finished_at = DATE_ADD(finished_at, INTERVAL @d DAY), created_at = DATE_ADD(created_at, INTERVAL @d DAY), updated_at = DATE_ADD(updated_at, INTERVAL @d DAY);
UPDATE activity_logs SET created_at = DATE_ADD(created_at, INTERVAL @d DAY), updated_at = DATE_ADD(updated_at, INTERVAL @d DAY);
UPDATE shift_assignments SET `date` = DATE_ADD(`date`, INTERVAL @d DAY) ORDER BY `date` DESC;
SELECT @d AS hari_digeser, MAX(created_at) AS pesanan_terbaru FROM orders;
