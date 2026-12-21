<?php

/*
|--------------------------------------------------------------------------
| Hotel Magnolia — content & pricing
|--------------------------------------------------------------------------
| Everything the hotel may want to change without touching templates.
| Values in [brackets] are placeholders to fill in before launch.
| Prices are per room per night in GEL, taxes included:
|   p2 = [room only, with breakfast] for 2 guests (also used for 3 in the Triple)
|   p1 = [room only, with breakfast] for 1 guest
|   w2 / w1 = price before the autumn discount
*/

return [

    'name' => 'Hotel Magnolia Tbilisi by Calora Group',
    'short_name' => 'Hotel Magnolia Tbilisi',

    // Public SEO origin, independent of Laravel Cloud's temporary address.
    'public_url' => env('HOTEL_PUBLIC_URL', 'https://magnoliatbilisi.com'),
    // Do not redirect to the domain until DNS and HTTPS have been verified.
    'custom_domain_ready' => filter_var(env('HOTEL_CUSTOM_DOMAIN_READY', false), FILTER_VALIDATE_BOOLEAN),

    'contact' => [
        'phone_display' => env('HOTEL_PHONE_DISPLAY', '+995 533 33 44 22'),
        'phone_tel' => env('HOTEL_PHONE_TEL', '+995533334422'),
        'whatsapp' => env('HOTEL_WHATSAPP', '995533334422'),
        'email' => env('HOTEL_EMAIL', 'hello@example.com'),
        'email_display' => env('HOTEL_EMAIL_DISPLAY', '[EMAIL]'),
        'address' => env('HOTEL_ADDRESS', '5 Kirile Ukleba St'),
        'city' => 'Tbilisi',
        'country' => 'GE',
        'neighbourhood' => 'Old Town',
        // Google Business Profile (CID from Google Maps / Search).
        'google_maps' => env('HOTEL_GOOGLE_MAPS', 'https://maps.google.com/?cid=15414144500935940587'),
        'map_embed' => 'https://maps.google.com/maps?q='.rawurlencode('Hotel Magnolia, 5 Kirile Ukleba St, Tbilisi').'&output=embed',
        'instagram' => env('HOTEL_INSTAGRAM', ''),
        'facebook' => env('HOTEL_FACEBOOK', ''),
        'booking_com' => env('HOTEL_BOOKING_COM', ''),
    ],

    // Google Maps Platform. Without a key the site falls back to a plain
    // map embed and a normal address field. The key is public by design:
    // restrict it to your domain in Google Cloud (see README).
    'google' => [
        'maps_key' => env('GOOGLE_MAPS_API_KEY', ''),
        // Google Maps Quick Builder Locator Plus iframe created for this hotel.
        // The branded Maps JavaScript map remains available if this is blank.
        'locator_plus_iframe' => env('HOTEL_LOCATOR_PLUS_IFRAME', 'https://storage.googleapis.com/maps-solutions-er47d39hch/locator-plus/8z5f/locator-plus.html'),
        // Exact pin position. Leave empty to look the address up once in the browser.
        'lat' => env('HOTEL_LAT', ''),
        'lng' => env('HOTEL_LNG', ''),
        'directions' => 'https://www.google.com/maps/dir/?api=1&destination='.rawurlencode('Hotel Magnolia Tbilisi, 5 Kirile Ukleba St, Tbilisi, Georgia'),
    ],

    // Where new booking requests are emailed.
    'bookings_email' => env('HOTEL_BOOKINGS_EMAIL', 'K.tsitlidze@episodegroup.ge'),

    // The book-direct offer. Prices above (p1/p2) are the offer prices; when
    // `ends` has passed they automatically go back to the full price (w1/w2),
    // the countdown disappears and every "−25%" line is hidden. Times are Tbilisi time.
    'offer' => [
        'label' => env('HOTEL_OFFER_LABEL', 'Autumn at Magnolia'),
        'discount' => (int) env('HOTEL_OFFER_DISCOUNT', 25),
        'ends' => env('HOTEL_OFFER_ENDS', '2026-11-30 23:59:59'), // [confirm the real end date]
        'timezone' => 'Asia/Tbilisi',
    ],

    'policies' => [
        'check_in' => 'From [14:00]',
        'check_out' => 'Until [12:00]',
        'cancellation' => 'Free until [deadline]',
        'payment' => 'At the hotel · [cards, cash]',
        'breakfast' => 'Buffet, [07:30–10:30]',
        'parking' => 'Free for guests',
        'children' => '[Policy]',
        'pets' => '[Policy]',
    ],

    'rating' => [
        'score' => 10,
        'label' => 'Exceptional',
        'source' => 'Booking.com',
        'count' => '[N]',
    ],

    // Short, factual answers. Shown on the Contact page, marked up as FAQPage
    // and listed in /llms.txt so search and AI answers can quote them.
    'faq' => [
        ['Where is Hotel Magnolia Tbilisi by Calora Group?', 'At 5 Kirile Ukleba St in the Old Town of Tbilisi, Georgia, on a quiet street below Mount Mtatsminda. Freedom Square is 950 m away and Freedom Square metro station 750 m.'],
        ['How much does a room cost?', 'It depends on the room, the number of guests and your dates. Taxes are always included, and the Rooms page shows the exact price per night and the total before you book. While our book-direct offer runs, every room is discounted.'],
        ['What types of rooms are there?', 'Seven: Single Room (15 m²), Single Room with a Balcony (15 m²), Double Room (18 m², king bed), Double Room with a Balcony (18 m², king bed), Double or Twin (26 m², two single beds), Triple Room (26 m², three beds, balcony) and Deluxe Room (30 m², king bed, balcony). All have air conditioning, a private bathroom, a flat-screen TV and free Wi-Fi.'],
        ['Do you serve breakfast?', 'Yes, a buffet breakfast every morning. You can add it when you book, from GEL 11 per room per night.'],
        ['Is there parking?', 'Yes. Parking at the hotel is free for every guest, which is rare in Tbilisi\'s Old Town.'],
        ['Do I need to pay in advance?', 'No. There is no prepayment: you pay at the hotel, and cancellation is free within the cancellation period.'],
        ['Is booking directly cheaper than on Booking.com?', 'Booking on our website is never more expensive. If you find a lower price for the same room and dates, send it to us and we will match it.'],
        ['Is the front desk open 24 hours?', 'Yes. Someone is at the front desk day and night, and you can also reach us on WhatsApp at +995 533 33 44 22.'],
        ['Which room is best for a family of three?', 'The Triple Room: 26 m² with three single beds and a balcony. For larger groups we can give you rooms next to each other.'],
        ['How far is the airport?', 'Tbilisi International Airport is about 15 km from the hotel.'],
        ['What is special about the hotel?', 'Magnolia is a small hotel in a restored brick house, with classic furniture, a rooftop terrace with glass domes facing Mount Mtatsminda, and a 127-year-old magnolia tree in the courtyard.'],
    ],

    // Booking limits. Larger groups are asked to contact the hotel.
    // 'stock' on each room = how many rooms of that type can be booked at once.
    'max_adults' => 12,
    'max_children' => 6,
    'child_max_age' => 17,
    'max_nights' => 30,

    // Where photos uploaded in the admin panel are stored. "public" works on a single
    // server (run `php artisan storage:link`). On Laravel Cloud attach an Object Storage
    // bucket and put its disk name here, so photos survive deploys.
    'media_disk' => env('HOTEL_MEDIA_DISK', 'public'),

    // Booking emails: use the Mailchimp Transactional templates "magnolia-booking-guest"
    // and "magnolia-booking-admin" (editable in Mailchimp). Off = the same design from our own views.
    'mailchimp_templates' => (bool) env('HOTEL_MAILCHIMP_TEMPLATES', false),

    // Zapier: every new booking is also posted to this "Catch Hook" URL (empty = off).
    'zapier_hook_url' => env('HOTEL_ZAPIER_HOOK_URL', ''),
    // Set to false once Zapier sends the booking emails, so guests don't get two.
    'send_booking_emails' => (bool) env('HOTEL_SEND_BOOKING_EMAILS', true),

    // Exely Booking Engine (integration files from Exely, context dated 2026-11-11).
    // The head script loads on every public page; the booking engine lives at /booking,
    // the path set in Exely. Each room's 'exely' value below is its Exely room-type ID.
    'exely' => [
        'context' => env('HOTEL_EXELY_CONTEXT', 'BE-INT-magnoliatbilisi-com_2026-11-11'),
        'language' => 'en',
        // Google Search Console verification tag that Exely sent with the head script.
        'site_verification' => 'SZY_JwJ1N543vDPIMkfzI5bjEOVLv0PkHVwxpqAWqoE',
        // "Best price of the day" special offer in Exely.
        'special_offer' => 10179310,
    ],

    'rooms' => [
        'double' => [
            'exely' => 5082391,
            'name' => 'Double Room', 'img' => 'assets/img/room-double.webp',
            'alt' => 'Double Room with a skylight over a writing desk, a sofa and a king bed',
            'cap' => 2, 'size' => '18 m²', 'bed' => 'King bed', 'extra' => 'Skylight',
            'blurb' => 'Skylight above, king bed below. Simple, quiet and our best value for two.',
            'stock' => 7,
            'p2' => [129, 142], 'w2' => 172, 'p1' => [106, 117], 'w1' => 142,
        ],
        'double-balcony' => [
            'exely' => 5082390,
            'name' => 'Double Room with a Balcony', 'img' => '',
            'alt' => '',
            'cap' => 2, 'size' => '18 m²', 'bed' => 'King bed', 'extra' => 'Balcony',
            'blurb' => 'Our Double Room with a balcony of its own. Coffee outside, Old Tbilisi below.',
            // Booked online through Exely, which holds live availability.
            'stock' => 0,
            'p2' => [129, 142], 'w2' => 172, 'p1' => [106, 117], 'w1' => 142,
        ],
        'deluxe' => [
            'exely' => 5082396,
            'name' => 'Deluxe Room', 'img' => 'assets/img/room-deluxe.webp',
            'alt' => 'Deluxe Room with two skylights, a king bed and a red armchair',
            'cap' => 2, 'size' => '30 m²', 'bed' => 'King bed', 'extra' => 'Balcony',
            'blurb' => 'Our biggest room, with a balcony. Space to unpack properly and stay a while.',
            'stock' => 4,
            'p2' => [152, 166], 'w2' => 202, 'p1' => [129, 142], 'w1' => 172,
        ],
        'twin' => [
            'exely' => 5082394,
            'name' => 'Double or Twin', 'img' => 'assets/img/room-twin.webp',
            'alt' => 'Double or Twin Room with dusty blue walls, two beds and a framed painting',
            'cap' => 2, 'size' => '26 m²', 'bed' => '2 single beds', 'extra' => 'Original art',
            'blurb' => 'Two beds, blue walls and a painting of Georgian haystacks to wake up to.',
            'stock' => 3, // [confirm real number]
            'p2' => [137, 150], 'w2' => 182, 'p1' => [114, 125], 'w1' => 152,
        ],
        'triple' => [
            'exely' => 5082395,
            'name' => 'Triple Room', 'img' => '',
            'alt' => '',
            'cap' => 3, 'size' => '26 m²', 'bed' => '3 single beds', 'extra' => 'Balcony',
            'blurb' => 'Three beds and a balcony, for families or friends travelling together.',
            'stock' => 2, // [confirm real number]
            'p2' => [190, 208], 'w2' => 253, 'p1' => [167, 183], 'w1' => 222,
        ],
        'single' => [
            'exely' => 5082386,
            'name' => 'Single Room', 'img' => '',
            'alt' => '',
            'cap' => 1, 'size' => '15 m²', 'bed' => 'Single bed', 'extra' => 'Quiet',
            'blurb' => 'A small, calm room of your own, close to everything.',
            'stock' => 4,
            'p2' => [106, 117], 'w2' => 142, 'p1' => [106, 117], 'w1' => 142,
        ],
        'single-balcony' => [
            'exely' => 5082385,
            'name' => 'Single Room with a Balcony', 'img' => '',
            'alt' => '',
            'cap' => 1, 'size' => '15 m²', 'bed' => 'Single bed', 'extra' => 'Balcony',
            'blurb' => 'A calm room of your own, with a balcony for fresh air and city views.',
            // Booked online through Exely, which holds live availability.
            'stock' => 0,
            'p2' => [106, 117], 'w2' => 142, 'p1' => [106, 117], 'w1' => 142,
        ],
    ],

];
