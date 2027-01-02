SET @japan_id = (
SELECT countries_id FROM countries WHERE countries_iso_code_2 = 'JP' LIMIT 1);
SET @USA_id = (
SELECT countries_id FROM countries WHERE countries_iso_code_2 = 'US' LIMIT 1);

ALTER TABLE address_book DROP COLUMN entry_firstname_kana;
ALTER TABLE address_book DROP COLUMN entry_lastname_kana;
ALTER TABLE address_book DROP COLUMN entry_telephone;
ALTER TABLE address_book DROP COLUMN entry_fax;

ALTER TABLE customers DROP COLUMN customers_firstname_kana;
ALTER TABLE customers DROP COLUMN customers_lastname_kana;

ALTER TABLE orders DROP COLUMN customers_name_kana;
ALTER TABLE orders DROP COLUMN delivery_name_kana;
ALTER TABLE orders DROP COLUMN billing_name_kana;
ALTER TABLE orders DROP COLUMN delivery_telephone;
ALTER TABLE orders DROP COLUMN delivery_fax;
ALTER TABLE orders DROP COLUMN billing_telephone;
ALTER TABLE orders DROP COLUMN billing_fax;
ALTER TABLE orders DROP COLUMN customers_fax;
ALTER TABLE orders DROP COLUMN delivery_timespec;

UPDATE address_book a
INNER JOIN zones z ON a.entry_zone_id = z.zone_id AND a.entry_country_id = z.zone_country_id
SET a.entry_state = z.zone_code, a.entry_zone_id = 0
WHERE z.zone_country_id = @japan_id;

UPDATE configuration SET configuration_value = '0', last_modified = now() WHERE configuration_key = 'STORE_ZONE' AND configuration_value IN (
SELECT zone_id FROM zones WHERE zone_country_id = @japan_id);

DELETE FROM address_format WHERE address_format LIKE '〒%';
UPDATE countries SET address_format_id = 1 WHERE countries_id = @japan_id;

UPDATE configuration SET configuration_value = 'USD', last_modified = now() WHERE configuration_key = 'DEFAULT_CURRENCY';
DELETE FROM currencies WHERE title = 'Japanese Yen';

DELETE FROM tax_rates_description WHERE tax_rates_id IN (
SELECT tax_rates_id FROM tax_rates WHERE tax_class_id IN (
SELECT tax_class_id FROM tax_class WHERE tax_class_title = '消費税'));
DELETE FROM tax_rates WHERE tax_class_id IN (
SELECT tax_class_id FROM tax_class WHERE tax_class_title = '消費税');
DELETE FROM tax_class WHERE tax_class_title = '消費税';

DELETE gz.*
FROM geo_zones gz
INNER JOIN zones_to_geo_zones zgz ON zgz.geo_zone_id = gz.geo_zone_id
INNER JOIN zones z ON zgz.zone_id = z.zone_id AND zgz.zone_country_id = z.zone_country_id
WHERE zgz.zone_country_id = @japan_id AND (z.zone_name = 0 OR z.zone_name IS NULL OR z.zone_name IN ('Hokkaido', 'Aomori', 'Iwate', 'Miyagi', 'Akita', 'Yamagata', 'Fukushima', 'Ibaraki', 'Tochigi', 'Gunma', 'Saitama', 'Chiba', 'Tokyo', 'Kanagawa', 'Niigata', 'Toyama', 'Ishikawa', 'Fukui', 'Yamanashi', 'Nagano', 'Gifu', 'Shizuoka', 'Aichi', 'Mie', 'Shiga', 'Kyoto', 'Osaka', 'Hyogo', 'Nara', 'Wakayama', 'Tottori', 'Shimane', 'Okayama', 'Hiroshima', 'Yamaguchi', 'Tokushima', 'Kagawa', 'Ehime', 'Kochi', 'Fukuoka', 'Saga', 'Nagasaki', 'Kumamoto', 'Oita', 'Miyazaki', 'Kagoshima', 'Okinawa'));

DELETE zgz.*
FROM zones_to_geo_zones zgz
LEFT JOIN zones z ON zgz.zone_id = z.zone_id AND zgz.zone_country_id = z.zone_country_id
WHERE zgz.zone_country_id = @japan_id AND (zgz.zone_id = 0 OR zgz.zone_id IS NULL OR zgz.zone_id IN ('Hokkaido', 'Aomori', 'Iwate', 'Miyagi', 'Akita', 'Yamagata', 'Fukushima', 'Ibaraki', 'Tochigi', 'Gunma', 'Saitama', 'Chiba', 'Tokyo', 'Kanagawa', 'Niigata', 'Toyama', 'Ishikawa', 'Fukui', 'Yamanashi', 'Nagano', 'Gifu', 'Shizuoka', 'Aichi', 'Mie', 'Shiga', 'Kyoto', 'Osaka', 'Hyogo', 'Nara', 'Wakayama', 'Tottori', 'Shimane', 'Okayama', 'Hiroshima', 'Yamaguchi', 'Tokushima', 'Kagawa', 'Ehime', 'Kochi', 'Fukuoka', 'Saga', 'Nagasaki', 'Kumamoto', 'Oita', 'Miyazaki', 'Kagoshima', 'Okinawa'));

DELETE FROM zones WHERE zone_country_id = @japan_id AND zone_name IN ('Hokkaido', 'Aomori', 'Iwate', 'Miyagi', 'Akita', 'Yamagata', 'Fukushima', 'Ibaraki', 'Tochigi', 'Gunma', 'Saitama', 'Chiba', 'Tokyo', 'Kanagawa', 'Niigata', 'Toyama', 'Ishikawa', 'Fukui', 'Yamanashi', 'Nagano', 'Gifu', 'Shizuoka', 'Aichi', 'Mie', 'Shiga', 'Kyoto', 'Osaka', 'Hyogo', 'Nara', 'Wakayama', 'Tottori', 'Shimane', 'Okayama', 'Hiroshima', 'Yamaguchi', 'Tokushima', 'Kagawa', 'Ehime', 'Kochi', 'Fukuoka', 'Saga', 'Nagasaki', 'Kumamoto', 'Oita', 'Miyazaki', 'Kagoshima', 'Okinawa');

UPDATE configuration SET configuration_value = '2', last_modified = now() WHERE configuration_key = 'ENTRY_FIRST_NAME_MIN_LENGTH';
UPDATE configuration SET configuration_value = '2', last_modified = now() WHERE configuration_key = 'ENTRY_LAST_NAME_MIN_LENGTH';
UPDATE configuration SET configuration_value = '5', last_modified = now() WHERE configuration_key = 'ENTRY_STREET_ADDRESS_MIN_LENGTH';
UPDATE configuration SET configuration_value = 'true', last_modified = now() WHERE configuration_key = 'ACCOUNT_SUBURB';
UPDATE configuration SET configuration_value = 'false', last_modified = now() WHERE configuration_key = 'DISPLAY_PRICE_WITH_TAX';
UPDATE configuration SET configuration_value = @USA_id, last_modified = now() WHERE configuration_key = 'SHOW_CREATE_ACCOUNT_DEFAULT_COUNTRY';
UPDATE configuration SET configuration_value = 'false', last_modified = now() WHERE configuration_key = 'ACCOUNT_STATE_DRAW_INITIAL_DROPDOWN';


#### VERSION UPDATE STATEMENTS
## THE FOLLOWING 2 SECTIONS SHOULD BE THE "LAST" ITEMS IN THE FILE, so that if the upgrade fails prematurely, the version info is not updated.
##The following updates the version HISTORY to store the prior version info (Essentially "moves" the prior version info from the "project_version" to "project_version_history" table
SET @prec_minor_version = (SELECT project_version_minor FROM project_version_history WHERE project_version_key = 'Zen-Cart Main' AND project_version_comment NOT LIKE '%Japanese%' ORDER BY project_version_id DESC LIMIT 1);
SET @prec_minor_version_db = (SELECT project_version_minor FROM project_version_history WHERE project_version_key = 'Zen-Cart Database' AND project_version_comment NOT LIKE '%Japanese%' ORDER BY project_version_id DESC LIMIT 1);
INSERT INTO project_version_history (project_version_key, project_version_major, project_version_minor, project_version_patch, project_version_date_applied, project_version_comment)
SELECT project_version_key, project_version_major, project_version_minor, project_version_patch1 as project_version_patch, project_version_date_applied, project_version_comment
FROM project_version;

UPDATE project_version SET project_version_minor = @prec_minor_version, project_version_comment = 'Uninstall Japanese Language Pack v2.2.6', project_version_date_applied = now() WHERE project_version_key = 'Zen-Cart Main';
UPDATE project_version SET project_version_minor = @prec_minor_version_db, project_version_comment = 'Uninstall Japanese Language Pack v2.2.6', project_version_date_applied = now() WHERE project_version_key = 'Zen-Cart Database';
