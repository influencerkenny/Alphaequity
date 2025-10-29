-- ============================================
-- Add German Banks to Database
-- Country Code: DE
-- IBAN Length: 22 characters
-- ============================================

-- Major German Banks for SEPA Transfers

INSERT INTO `banks` (`bkid`, `bkcode`, `bkname`, `country`, `digit_length`, `sort_code`, `swift_code`, `routine_code`, `created_at`, `updated_at`) VALUES
-- Major Commercial Banks
('2001', '10070000', 'Deutsche Bank AG', 'DE', 22, '10070000', 'DEUTDEFF', NULL, NOW(), NULL),
('2002', '10070024', 'Deutsche Bank Privat- und Geschäftskunden AG', 'DE', 22, '10070024', 'DEUTDEDB', NULL, NOW(), NULL),
('2003', '20040000', 'Commerzbank AG', 'DE', 22, '20040000', 'COBADEFF', NULL, NOW(), NULL),
('2004', '70020270', 'HypoVereinsbank (UniCredit Bank AG)', 'DE', 22, '70020270', 'HYVEDEMM', NULL, NOW(), NULL),
('2005', '10090000', 'Postbank Ndl der Deutsche Bank', 'DE', 22, '10090000', 'PBNKDEFF', NULL, NOW(), NULL),

-- Cooperative Banks (Volksbanken)
('2006', '50090800', 'DZ Bank AG', 'DE', 22, '50090800', 'GENODEF1', NULL, NOW(), NULL),
('2007', '60060160', 'Volksbank Stuttgart eG', 'DE', 22, '60060160', 'VOBADESS', NULL, NOW(), NULL),
('2008', '10020890', 'Berliner Volksbank eG', 'DE', 22, '10020890', 'BEVODEBB', NULL, NOW(), NULL),
('2009', '50070024', 'Deutsche Bank Privat- und Firmenkundenbank', 'DE', 22, '50070024', 'DEUTDESP', NULL, NOW(), NULL),

-- Savings Banks (Sparkassen)
('2010', '70050101', 'Bayerische Landesbank', 'DE', 22, '70050101', 'BYLADEMM', NULL, NOW(), NULL),
('2011', '60050101', 'Landesbank Baden-Württemberg', 'DE', 22, '60050101', 'SOLADEST', NULL, NOW(), NULL),
('2012', '25050000', 'Norddeutsche Landesbank', 'DE', 22, '25050000', 'NOLADE2H', NULL, NOW(), NULL),
('2013', '50050000', 'Landesbank Hessen-Thüringen', 'DE', 22, '50050000', 'HELADEFF', NULL, NOW(), NULL),
('2014', '10050000', 'Landesbank Berlin AG', 'DE', 22, '10050000', 'BELADEBB', NULL, NOW(), NULL),

-- Major Sparkassen (Savings Banks)
('2015', '10010010', 'Berliner Sparkasse', 'DE', 22, '10010010', 'BELADEBE', NULL, NOW(), NULL),
('2016', '20050550', 'Sparkasse Hannover', 'DE', 22, '20050550', 'SPKHDE2H', NULL, NOW(), NULL),
('2017', '70150000', 'Stadtsparkasse München', 'DE', 22, '70150000', 'SSKMDEMM', NULL, NOW(), NULL),
('2018', '50050201', 'Sparkasse Frankfurt', 'DE', 22, '50050201', 'HELADEFF', NULL, NOW(), NULL),
('2019', '60050101', 'Sparkasse Stuttgart', 'DE', 22, '60050101', 'SOLADEST', NULL, NOW(), NULL),

-- Development Banks
('2020', '10000000', 'KfW Bank', 'DE', 22, '10000000', 'KFWIDEFF', NULL, NOW(), NULL),
('2021', '30120400', 'NRW.Bank', 'DE', 22, '30120400', 'NWBKDEMM', NULL, NOW(), NULL),

-- Other Important Banks
('2022', '12030000', 'Deutsche Kreditbank AG', 'DE', 22, '12030000', 'BYLADEM1', NULL, NOW(), NULL),
('2023', '10010900', 'PBB Deutsche Pfandbriefbank', 'DE', 22, '10010900', 'DPBKDEFF', NULL, NOW(), NULL),
('2024', '10020500', 'ING DiBa', 'DE', 22, '10020500', 'INGDDEFF', NULL, NOW(), NULL),
('2025', '30020900', 'Hamburger Sparkasse', 'DE', 22, '30020900', 'HASPDEHH', NULL, NOW(), NULL),
('2026', '10011001', 'GLS Gemeinschaftsbank', 'DE', 22, '10011001', 'GENODEM1', NULL, NOW(), NULL),
('2027', '21050170', 'Sparkasse Bremen', 'DE', 22, '21050170', 'SBREDE22', NULL, NOW(), NULL),
('2028', '10070010', 'Deutsche Bank Filiale Berlin', 'DE', 22, '10070010', 'DEUTDEBB', NULL, NOW(), NULL),
('2029', '70021170', 'HypoVereinsbank München', 'DE', 22, '70021170', 'HYVEDEMM', NULL, NOW(), NULL),
('2030', '50080000', 'Commerzbank Frankfurt', 'DE', 22, '50080000', 'DRESDEFF', NULL, NOW(), NULL);

-- Note: 
-- - digit_length = 22 (German IBAN format: DE + 2 check digits + 18 alphanumeric characters)
-- - sort_code = BLZ (Bankleitzahl) - German bank routing code
-- - swift_code = BIC (Bank Identifier Code) for SEPA transfers
-- - country = 'DE' for Germany
