-- GO SRILANKA destination content (generated from the original city pages).
-- Import AFTER schema.sql. Re-importing resets all destination content to these values.

USE gsl_database;
SET NAMES utf8mb4;

DELETE FROM destinations;  -- facts, seasons and activities are removed with them (ON DELETE CASCADE)
ALTER TABLE destinations AUTO_INCREMENT = 1;

-- Colombo
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('colombo', 'Colombo', 'Colombo City', 'Western Province', 'City,Heritage', '11,12,1,2,3', '6.92710', '79.86120', 'Sri Lanka''s bustling capital, a vibrant mix of modern life and colonial charm.', 'colombo.webp', 'Sri Lanka''s capital and urban hub, blending colonial heritage with modern development.', 'Galle Face & Colombo Fort\nNational Museum & Independence Square\nLotus Tower & One Galle Face', 'November to March', 'Mount Lavinia Beach, Diyatha Uyana', 'Colombo, the commercial capital and largest city of Sri Lanka, is a vibrant metropolis that beautifully blends colonial architecture with modern high-rises. It serves as the gateway to the island, offering a dynamic urban experience alongside historical landmarks.\n\nThe city''s diverse culture, bustling markets, and burgeoning arts scene make it a fascinating destination. Key highlights of Colombo include:', 'Galle Face Green, a popular ocean-side urban park perfect for strolls and street food.\nThe historic Fort area, showcasing remnants of colonial architecture and bustling commercial activity.\nNational Museum of Colombo, housing a vast collection of artifacts depicting Sri Lanka''s rich history.\nThe iconic Lotus Tower, offering panoramic views of the city skyline.\nViharamahadevi Park, Colombo''s largest and oldest park, ideal for relaxation.', 'Colombo, Sri Lanka', 'Colombo City Tour', 10);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~5.6M', 'Population (Metro)', 1),
  (@d, '1815', 'British Capital', 2),
  (@d, '1948', 'Independence', 3),
  (@d, 'Major', 'Port City', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'December to March', 'Dry and sunny, ideal for city exploration.', 1),
  (@d, 'Shoulder Season', 'April, Mid-May to August', 'Inter-monsoon periods, good for deals and fewer crowds.', 2),
  (@d, 'Off-Peak', 'September to November', 'Northeast monsoon, occasional rain, lush scenery.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Stroll at Galle Face Green', 'Enjoy the ocean breeze, street food, and vibrant atmosphere at Colombo''s iconic urban park.', 'colombo-galle-face.webp', 'Galle Face Green in Colombo', 1),
  (@d, 'Visit Lotus Tower', 'Ascend to the observation deck of the Lotus Tower for breathtaking panoramic views of Colombo.', 'colombo-lotus-tower.webp', 'Lotus Tower in Colombo', 2),
  (@d, 'Explore National Museum', 'Delve into Sri Lanka''s history and culture through artifacts and exhibits at the National Museum.', 'colombo-national-museum.webp', 'National Museum of Colombo', 3);

-- Hambantota
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('hambantota', 'Hambantota', 'Hambantota City', 'Southern Province', 'Wildlife,Beaches', '12,1,2,3', '6.12410', '81.11850', 'A rapidly developing southern city, known for its wildlife and coastal beauty.', 'hambantota.webp', 'A rising tourism hub near wildlife sanctuaries and southern beaches.', 'Bundala National Park (birdwatching)\nHambantota Port & Dry Zone Botanical Garden\nSafari trips to Ridiyagama Park', 'December to March', 'Yala, Kataragama Temple, Rekawa Turtle Beach', 'Hambantota is a significant city on the southeastern coast of Sri Lanka, rapidly emerging as a key economic and tourism hub. Known for its dry zone climate, expansive salt pans, and proximity to major wildlife parks, it offers a unique blend of natural beauty and developing infrastructure.\n\nThe city is strategically important with its deep-sea port and international airport, while also serving as a gateway to some of the island''s most incredible wildlife experiences. Key highlights of Hambantota include:', 'Proximity to Bundala National Park, a Ramsar wetland site famous for birdwatching and migratory birds.\nClose access to Yala National Park, renowned for its high density of leopards and diverse wildlife.\nThe Mattala Rajapaksa International Airport and Hambantota International Port, modern infrastructure projects.\nBeautiful coastal stretches and traditional fishing villages.\nThe Dry Zone Botanical Garden, showcasing flora adapted to arid conditions.', 'Hambantota, Sri Lanka', 'Hambantota Wildlife & Beaches', 20);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~60K', 'Population (City)', 1),
  (@d, '2010', 'Port Opened', 2),
  (@d, 'Dry', 'Zone Climate', 3),
  (@d, 'Near', 'Yala NP', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'December to March', 'Dry and sunny, excellent for safaris and beaches.', 1),
  (@d, 'Shoulder Season', 'April, August to September', 'Good weather, fewer crowds, potential for deals.', 2),
  (@d, 'Off-Peak', 'May to July, October to November', 'Monsoon season, lush landscapes, bird migration peaks.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Yala National Park Safari', 'Embark on an exhilarating safari in Yala, one of the best places in the world to spot leopards, elephants, and diverse wildlife.', 'hambantota-yala.webp', 'Leopard in Yala National Park', 1),
  (@d, 'Birdwatching at Bundala', 'Explore Bundala National Park, a paradise for birdwatchers, especially during the migratory season.', 'hambantota-bundala.webp', 'Birdwatching in Bundala National Park', 2),
  (@d, 'Rekawa Turtle Watch', 'Witness sea turtles nesting on Rekawa Beach, a vital conservation site for several species.', 'hambantota-rekawa.webp', 'Sea turtle on Rekawa Beach', 3);

-- Kandy
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('kandy', 'Kandy', 'Kandy City', 'Central Province', 'Heritage,Hill country', '1,2,3,4,5,6,7,8,9', '7.29060', '80.63370', 'The cultural capital of Sri Lanka, home to sacred relics and lush landscapes.', 'kandy.webp', 'Sacred Buddhist city surrounded by hills. Known for the Temple of the Tooth, cultural shows, and colonial charm.', 'Temple of the Tooth Relic (Sri Dalada Maligawa)\nRoyal Botanical Gardens – Peradeniya\nKandy Lake & Esala Perahera festival', 'January to September', 'Udawattakele Forest Reserve, Bahirawakanda Buddha Statue', 'Kandy, nestled amidst the hills of the Central Province, is Sri Lanka''s cultural heart and a UNESCO World Heritage Site. It was the last capital of the ancient kings'' era of Sri Lanka and holds immense historical and religious significance, primarily due to the Temple of the Sacred Tooth Relic.\n\nThe city is a vibrant blend of rich heritage, natural beauty, and spiritual sanctity. Key aspects that make Kandy a must-visit destination include:', 'Home to the sacred Sri Dalada Maligawa (Temple of the Tooth Relic), a vital pilgrimage site for Buddhists worldwide.\nSurrounded by lush tea plantations, diverse rainforests, and the picturesque Kandy Lake.\nRenowned for its vibrant cultural festivals, most notably the Esala Perahera, a grand annual procession.\nGateway to the stunning Royal Botanical Gardens, Peradeniya, showcasing a vast collection of flora.\nOffers a cooler climate compared to the coastal regions, providing a refreshing escape.', 'Kandy, Sri Lanka', 'Kandy City Tour', 30);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~500m', 'Elevation', 1),
  (@d, '125K+', 'Population (City)', 2),
  (@d, '1988', 'UNESCO Site', 3),
  (@d, '15th C.', 'Kingdom Est.', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'December to April', 'Dry and sunny, ideal for sightseeing.', 1),
  (@d, 'Shoulder Season', 'May to July', 'Monsoon begins, lush greenery, fewer crowds.', 2),
  (@d, 'Festival Season', 'July/August (Esala)', 'Vibrant atmosphere, must-see Esala Perahera.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Visit Temple of the Tooth', 'Explore the sacred Sri Dalada Maligawa, housing the relic of the tooth of the Buddha, a spiritual and architectural marvel.', 'kandy-temple-of-the-tooth.webp', 'Temple of the Tooth Relic in Kandy', 1),
  (@d, 'Explore Botanical Gardens', 'Wander through the magnificent Royal Botanical Gardens, Peradeniya, known for its vast collection of orchids and diverse plants.', 'kandy-peradeniya-gardens.webp', 'Royal Botanical Gardens Peradeniya', 2),
  (@d, 'Attend a Cultural Show', 'Experience traditional Kandyan dance and drumming performances, showcasing Sri Lanka''s rich cultural heritage.', 'kandy-cultural-show.webp', 'Kandy cultural dance performance', 3);

-- Kurunegala
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('kurunegala', 'Kurunegala', 'Kurunegala City', 'North Western Province', 'Heritage,Hiking', '1,2,3,4', '7.48630', '80.36470', 'An ancient royal capital surrounded by majestic rock formations.', 'kurunegala.webp', 'Ancient royal capital surrounded by rock hills, ideal for hiking, heritage exploration, and nature.', 'Kurunegala Lake & Ethagala (Elephant Rock)\nRidi Viharaya (silver temple)\nPanduwasnuwara ancient city', 'January to April', 'Yapahuwa Rock Fortress, Kobeigane Tank', 'Kurunegala, located in the North Western Province, is a historic city that once served as a royal capital of Sri Lanka. It is distinctively characterized by its massive rock formations, which dominate the landscape and offer unique natural attractions.\n\nThe city combines historical significance with natural beauty, providing visitors with opportunities for exploration and relaxation. Key highlights of Kurunegala include:', 'Ethagala (Elephant Rock), a prominent rock formation with a large Buddha statue offering panoramic views.\nKurunegala Lake, a serene body of water ideal for leisurely walks and relaxation.\nRidi Viharaya (Silver Temple), an ancient Buddhist temple with intricate carvings and historical importance.\nProximity to other ancient sites like Panduwasnuwara, offering insights into early Sri Lankan kingdoms.\nA blend of urban life with a backdrop of natural rock hills, providing a unique atmosphere.', 'Kurunegala, Sri Lanka', 'Kurunegala Heritage & Rocks', 40);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~200m', 'Elevation', 1),
  (@d, '~30K', 'Population (City)', 2),
  (@d, 'Ancient', 'Royal Capital', 3),
  (@d, 'Rock', 'Formations', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'January to April', 'Dry and pleasant, ideal for outdoor activities and sightseeing.', 1),
  (@d, 'Shoulder Season', 'May, August to September', 'Warmer, but still good for exploring with fewer crowds.', 2),
  (@d, 'Off-Peak', 'October to December', 'Monsoon season, lush greenery, but expect rain.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Climb Ethagala Rock', 'Hike up Ethagala (Elephant Rock) to admire the giant Buddha statue and enjoy panoramic views of the city.', 'kurunegala-ethagala.webp', 'Ethagala Rock and Buddha Statue', 1),
  (@d, 'Visit Ridi Viharaya', 'Explore the ancient Ridi Viharaya (Silver Temple), known for its historical significance and beautiful architecture.', 'kurunegala-ridi-viharaya.webp', 'Ridi Viharaya Temple', 2),
  (@d, 'Relax by Kurunegala Lake', 'Enjoy a peaceful stroll or boat ride on Kurunegala Lake, offering serene views and a refreshing atmosphere.', 'kurunegala-lake.webp', 'Kurunegala Lake scenery', 3);

-- Trincomalee
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('trincomalee', 'Trincomalee', 'Trincomalee City', 'Eastern Province', 'Beaches,Wildlife', '4,5,6,7,8,9,10', '8.58740', '81.21520', 'Coastal town with crystal-clear beaches and rich colonial history.', 'trincomalee.webp', 'Coastal town with crystal-clear beaches and colonial history. A top spot for snorkeling and whale watching.', 'Nilaveli & Uppuveli beaches\nPigeon Island National Park (snorkeling/diving)\nKoneswaram Temple & Lover''s Leap viewpoint', 'April to October', 'Marble Beach, Fort Frederick', 'Trincomalee, located on the northeastern coast of Sri Lanka, is a port city renowned for its beautiful beaches, natural deep-water harbor, and significant historical and cultural sites. It has been a major maritime trading port for centuries, influenced by various colonial powers.\n\nThe city offers a relaxed coastal atmosphere combined with opportunities for adventure and cultural exploration. Key highlights of Trincomalee include:', 'Nilaveli Beach and Uppuveli Beach, famous for their pristine sands and clear waters, ideal for swimming and sunbathing.\nPigeon Island National Park, a popular spot for snorkeling and diving, known for its coral reefs and diverse marine life.\nKoneswaram Temple, an ancient Hindu temple perched on Swami Rock, offering stunning views of the ocean.\nFort Frederick, a historic fort built by the Portuguese, now housing the Koneswaram Temple and providing scenic walks.\nOpportunities for whale and dolphin watching during the season (typically May to October).', 'Trincomalee, Sri Lanka', 'Trincomalee Beaches & Temples', 50);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~50K', 'Population (City)', 1),
  (@d, 'Natural', 'Deep-water Port', 2),
  (@d, 'Eastern', 'Province', 3),
  (@d, 'Pigeon', 'Island NP', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'May to October', 'Dry and sunny, perfect for beach activities and water sports.', 1),
  (@d, 'Shoulder Season', 'April, November', 'Good weather, fewer crowds, transition periods.', 2),
  (@d, 'Off-Peak', 'December to March', 'Northeast monsoon, occasional rain, but still warm.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Relax at Nilaveli Beach', 'Enjoy the serene beauty of Nilaveli, one of Sri Lanka''s most picturesque and tranquil beaches.', 'trincomalee-nilaveli.webp', 'Nilaveli Beach in Trincomalee', 1),
  (@d, 'Snorkel at Pigeon Island', 'Discover vibrant coral reefs and diverse marine life by snorkeling or diving around Pigeon Island National Park.', 'trincomalee-pigeon-island.webp', 'Snorkeling at Pigeon Island National Park', 2),
  (@d, 'Visit Koneswaram Temple', 'Explore the ancient Koneswaram Temple, perched dramatically on Swami Rock, offering stunning ocean views.', 'trincomalee-koneswaram.webp', 'Koneswaram Temple on Swami Rock', 3);

-- Ella
INSERT INTO destinations (slug, name, title, province, tags, best_months, latitude, longitude, tagline, image, card_summary, card_highlights, best_time, nearby, about, about_highlights, map_query, tour_name, sort_order) VALUES ('ella', 'Ella', 'Ella', 'Uva Province', 'Hill country,Hiking', '1,2,3', '6.86670', '81.04660', 'A charming mountain village, famous for its stunning views and adventurous hikes.', 'ella.webp', 'Mountain village with tea plantations, waterfalls, and adventure vibes.', 'Nine Arch Bridge\nLittle Adam''s Peak\nElla Rock hikes', 'January to March', 'Ravana Falls, Lipton''s Seat', 'Ella is a small, picturesque town nestled in the Badulla District of Uva Province, Sri Lanka. It''s a popular destination for travelers seeking stunning natural beauty, adventurous hikes, and a relaxed, bohemian atmosphere. Surrounded by lush green tea plantations, misty mountains, and cascading waterfalls, Ella offers breathtaking panoramic views.\n\nDespite its small size, Ella boasts a variety of attractions that cater to nature lovers and adventure seekers alike. Key highlights of Ella include:', 'The iconic Nine Arch Bridge, a magnificent colonial-era railway bridge surrounded by dense jungle.\nLittle Adam''s Peak, an accessible hike offering rewarding views of the Ella Gap and surrounding valleys.\nElla Rock, a more challenging trek that provides even more expansive and stunning vistas.\nNumerous waterfalls like Ravana Falls, perfect for a refreshing dip or scenic photography.\nA vibrant town center with cozy cafes, restaurants, and guesthouses, offering a relaxed vibe.', 'Ella, Sri Lanka', 'Ella Hill Country Adventure', 60);
SET @d = LAST_INSERT_ID();
INSERT INTO destination_facts (destination_id, value, label, sort_order) VALUES
  (@d, '~1041m', 'Elevation', 1),
  (@d, 'Hill', 'Country Gem', 2),
  (@d, 'Uva', 'Province', 3),
  (@d, 'Tea', 'Plantations', 4);
INSERT INTO destination_seasons (destination_id, name, period, description, sort_order) VALUES
  (@d, 'Peak Season', 'January to March', 'Dry and cool, ideal for hiking and sightseeing.', 1),
  (@d, 'Shoulder Season', 'April, September to November', 'Pleasant weather, fewer crowds, lush greenery after rains.', 2),
  (@d, 'Off-Peak', 'May to August, December', 'Monsoon season, occasional heavy rain, but waterfalls are full.', 3);
INSERT INTO destination_activities (destination_id, title, description, image, image_alt, sort_order) VALUES
  (@d, 'Visit Nine Arch Bridge', 'Witness the architectural marvel of the Nine Arch Bridge, especially when a train passes by.', 'ella-nine-arch-bridge.webp', 'Nine Arch Bridge in Ella', 1),
  (@d, 'Hike Little Adam''s Peak', 'Enjoy an easy and rewarding hike to Little Adam''s Peak for panoramic views of the Ella Gap.', 'ella-little-adams-peak.webp', 'Hiking Little Adam''s Peak', 2),
  (@d, 'Trek Ella Rock', 'Embark on a challenging yet rewarding trek to Ella Rock for breathtaking views of the surrounding landscapes.', 'ella-rock.webp', 'Trekking Ella Rock', 3);
