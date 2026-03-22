-- Update currency to INR
UPDATE settings SET setting_value='₹' WHERE setting_key='currency_symbol';

-- Update contact info to Indian format
UPDATE settings SET setting_value='+91 98765 43210' WHERE setting_key='site_phone';
UPDATE settings SET setting_value='123 MG Road, Koramangala, Bangalore, Karnataka 560034' WHERE setting_key='site_address';
UPDATE settings SET setting_value='info@glamourparlour.in' WHERE setting_key='site_email';

-- Update service prices to INR (realistic Indian salon prices)
UPDATE services SET price=500.00 WHERE slug='haircut-styling';
UPDATE services SET price=2500.00 WHERE slug='hair-coloring';
UPDATE services SET price=1500.00 WHERE slug='hair-treatment';
UPDATE services SET price=800.00 WHERE slug='classic-facial';
UPDATE services SET price=2000.00 WHERE slug='anti-aging-treatment';
UPDATE services SET price=1200.00 WHERE slug='skin-brightening';
UPDATE services SET price=1500.00 WHERE slug='bridal-makeup';
UPDATE services SET price=1000.00 WHERE slug='party-makeup';
UPDATE services SET price=3500.00 WHERE slug='spa-massage';
UPDATE services SET price=2500.00 WHERE slug='body-wraps';
UPDATE services SET price=500.00 WHERE slug='manicure-pedicure';
UPDATE services SET price=800.00 WHERE slug='nail-art';

-- Catch any services that still have USD prices (multiply by 80)
UPDATE services SET price = price * 80 WHERE price < 100;
