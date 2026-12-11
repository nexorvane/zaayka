-- ==========================================
-- ZAAYKA DESI KITCHEN - Link pictures (safe to run again)
-- Run in phpMyAdmin: select zaayka_db, click Import, choose this file.
-- ==========================================
USE zaayka_db;

-- Menu dish pictures
UPDATE menu_items SET image = 'assets/images/food/seekh-kabab.svg' WHERE name = 'Seekh Kabab';
UPDATE menu_items SET image = 'assets/images/food/reshmi-kabab.svg' WHERE name = 'Reshmi Kabab';
UPDATE menu_items SET image = 'assets/images/food/bbq-platter.svg' WHERE name = 'BBQ Platter (for 2)';
UPDATE menu_items SET image = 'assets/images/food/chicken-tikka.svg' WHERE name = 'Chicken Tikka';
UPDATE menu_items SET image = 'assets/images/food/chicken-malai-boti.svg' WHERE name = 'Chicken Malai Boti';
UPDATE menu_items SET image = 'assets/images/food/mutton-chops.svg' WHERE name = 'Mutton Chops';
UPDATE menu_items SET image = 'assets/images/food/mutton-boti.svg' WHERE name = 'Mutton Boti';
UPDATE menu_items SET image = 'assets/images/food/chicken-handi.svg' WHERE name = 'Chicken Handi';
UPDATE menu_items SET image = 'assets/images/food/mutton-handi.svg' WHERE name = 'Mutton Handi';
UPDATE menu_items SET image = 'assets/images/food/chicken-karahi.svg' WHERE name = 'Chicken Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/mutton-karahi.svg' WHERE name = 'Mutton Karahi (Half)';
UPDATE menu_items SET image = 'assets/images/food/chicken-biryani.svg' WHERE name = 'Chicken Biryani';
UPDATE menu_items SET image = 'assets/images/food/mutton-biryani.svg' WHERE name = 'Mutton Biryani';
UPDATE menu_items SET image = 'assets/images/food/plain-pulao.svg' WHERE name = 'Plain Pulao';
UPDATE menu_items SET image = 'assets/images/food/chicken-samosa.svg' WHERE name = 'Chicken Samosa (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/dahi-baray.svg' WHERE name = 'Dahi Baray';
UPDATE menu_items SET image = 'assets/images/food/sweet-lassi.svg' WHERE name = 'Sweet Lassi';
UPDATE menu_items SET image = 'assets/images/food/mint-lemonade.svg' WHERE name = 'Mint Lemonade';
UPDATE menu_items SET image = 'assets/images/food/gulab-jamun.svg' WHERE name = 'Gulab Jamun (2 pcs)';
UPDATE menu_items SET image = 'assets/images/food/zarda.svg' WHERE name = 'Zarda (Sweet Rice)';
UPDATE menu_items SET image = 'assets/images/food/kheer.svg' WHERE name = 'Kheer';

-- Gallery pictures
UPDATE gallery SET image = 'assets/images/gallery/gallery-1.svg' WHERE id = 1;
UPDATE gallery SET image = 'assets/images/gallery/gallery-2.svg' WHERE id = 2;
UPDATE gallery SET image = 'assets/images/gallery/gallery-3.svg' WHERE id = 3;
UPDATE gallery SET image = 'assets/images/gallery/gallery-4.svg' WHERE id = 4;
UPDATE gallery SET image = 'assets/images/gallery/gallery-5.svg' WHERE id = 5;
UPDATE gallery SET image = 'assets/images/gallery/gallery-6.svg' WHERE id = 6;
