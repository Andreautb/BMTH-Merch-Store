-- V phpMyAdmin otevři prázdnou databázi bmth_merch_.
SET NAMES utf8mb4;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  category VARCHAR(20) NOT NULL,
  price INT NOT NULL,
  release_year INT,
  description VARCHAR(500) NOT NULL,
  image VARCHAR(100) NOT NULL
) DEFAULT CHARSET=utf8mb4;

-- Oblečení a doplňky nemají rok vydání.
INSERT INTO products (name, category, price, description, image) VALUES
  ('Spirit Zip Hoodie', 'Oblečení', 70, 'Washed black zip hoodie s nápisem SPIRIT na hrudi a výrazným Umbrella motivem na zádech.', 'produkt1.webp'),
  ('No Love Like Your Own Longsleeve', 'Oblečení', 50, 'Oversized washed black longsleeve s textem na rukávech a výraznými Hex heart symboly.', 'produkt2.webp'),
  ('Dying to Live Hoodie', 'Oblečení', 65, 'Černá mikina inspirovaná singlem sTraNgeRs v jednoduchém a tmavém stylu.', 'produkt3.webp'),
  ('Hex 2.0 Necklace', 'Doplňky', 15, 'Náhrdelník s pevným hex přívěskem na nastavitelném řetízku, dodávaný v černém pouzdře.', 'produkt4.webp'),
  ('That’s The Spirit Mug', 'Doplňky', 20, 'Heat sensitive hrnek, který mění vzhled po nalití horkého nápoje.', 'produkt5.webp'),
  ('That’s The Spirit Umbrella', 'Doplňky', 25, 'Kompaktní deštník inspirovaný artworkem alba s teleskopickou rukojetí a pouzdrem.', 'produkt6.webp');

-- Ceny vinylů jsou ukázkové v librách.
INSERT INTO products (name, category, price, release_year, description, image)
VALUES
  ('Lo-files', 'Vinyl', 24, 2025, 'Kolekce skladeb Bring Me The Horizon přepracovaných do klidnějších lo-fi verzí. V katalogu je vedená jako ukázkový vinyl.', 'album1.webp'),
  ('POST HUMAN: NeX GEn', 'Vinyl', 28, 2024, 'Moderní a futuristicky pojaté album s výraznou elektronikou a tvrdší energií.', 'album2.webp'),
  ('POST HUMAN: SURVIVAL HORROR', 'Vinyl', 25, 2020, 'Temnější release, který kombinuje agresivní zvuk, emoce a výraznou atmosféru.', 'album3.webp'),
  ('amo', 'Vinyl', 27, 2019, 'Rozmanité album, které míchá alternativní rock, elektroniku a jemnější melodie.', 'album4.jpg'),
  ('That’s The Spirit', 'Vinyl', 25, 2015, 'Jedno z nejznámějších alb kapely s temnou náladou a silnými refrény.', 'album5.jpg'),
  ('Sempiternal', 'Vinyl', 24, 2013, 'Ikonické album, které patří mezi nejdůležitější nahrávky v historii BMTH.', 'album6.jpg'),
  ('Count Your Blessings', 'Vinyl', 24, 2006, 'Debutové album kapely s výrazným deathcorovým zvukem, rychlými kytarami a těžkými breakdowny. Otevírá ho skladba Pray for Plagues.', 'album7.jpg'),
  ('Suicide Season', 'Vinyl', 25, 2008, 'Druhé studiové album posunulo kapelu k metalcoru. Mezi jeho skladby patří Chelsea Smile, The Comedown a Diamonds Aren’t Forever.', 'album8.jpg'),
  ('There Is a Hell Believe Me I''ve Seen It. There Is a Heaven Let''s Keep It a Secret.', 'Vinyl', 27, 2010, 'Třetí studiové album spojuje tvrdé kytary s elektronikou a atmosférickými pasážemi. Obsahuje skladby Crucify Me, It Never Ends a Don’t Go.', 'album9.jpg');
