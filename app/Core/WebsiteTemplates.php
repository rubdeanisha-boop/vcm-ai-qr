<?php

namespace App\Core;

class WebsiteTemplates
{
    /**
     * Exact 1-to-1 unique high-resolution photograph map — ZERO repeated images across all 50 templates.
     */
    public static function uniqueImages(): array
    {
        return [
            'obsidian-gold'       => 'https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1200&q=80',
            'warm-hospitality'    => 'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?auto=format&fit=crop&w=1200&q=80',
            'ivory-clinic'        => 'https://images.unsplash.com/photo-1519494026892-80bbd2d6fd0d?auto=format&fit=crop&w=1200&q=80',
            'azure-dental'        => 'https://images.unsplash.com/photo-1606811841689-23dfddce3e95?auto=format&fit=crop&w=1200&q=80',
            'midnight-gym'        => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?auto=format&fit=crop&w=1200&q=80',
            'rose-salon'          => 'https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&fit=crop&w=1200&q=80',
            'slate-legal'         => 'https://images.unsplash.com/photo-1589829545856-d10d557cf95f?auto=format&fit=crop&w=1200&q=80',
            'emerald-ayurveda'    => 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=1200&q=80',
            'sand-realty'         => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
            'indigo-saas'         => 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80',

            'espresso-cafe'       => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=1200&q=80',
            'mint-pharmacy'       => 'https://images.unsplash.com/photo-1587854692152-cbe660dbde88?auto=format&fit=crop&w=1200&q=80',
            'royal-jewels'        => 'https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1200&q=80',
            'crimson-auto'        => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=1200&q=80',
            'cobalt-tech'         => 'https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=1200&q=80',
            'blush-bridal'        => 'https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=1200&q=80',
            'sage-yoga'           => 'https://images.unsplash.com/photo-1544367567-0f2fcb009e0b?auto=format&fit=crop&w=1200&q=80',
            'terracotta-interior' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?auto=format&fit=crop&w=1200&q=80',
            'graphite-architect'  => 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1200&q=80',
            'ocean-travel'        => 'https://images.unsplash.com/photo-1469854523086-cc02fe5d8800?auto=format&fit=crop&w=1200&q=80',

            'amber-bakery'        => 'https://images.unsplash.com/photo-1509440159596-0249088772ff?auto=format&fit=crop&w=1200&q=80',
            'violet-events'       => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1200&q=80',
            'steel-solar'         => 'https://images.unsplash.com/photo-1509391366360-2e959784a276?auto=format&fit=crop&w=1200&q=80',
            'sky-pediatrics'      => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?auto=format&fit=crop&w=1200&q=80',
            'charcoal-photo'      => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=1200&q=80',
            'peach-preschool'     => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
            'navy-finance'        => 'https://images.unsplash.com/photo-1554224155-8d04cb21cd6c?auto=format&fit=crop&w=1200&q=80',
            'olive-organic'       => 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=1200&q=80',
            'plum-boutique'       => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
            'cyan-diagnostic'     => 'https://images.unsplash.com/photo-1579684385127-1ef15d508118?auto=format&fit=crop&w=1200&q=80',

            'bronze-hotel'        => 'https://images.unsplash.com/photo-1566073771259-6a8506099945?auto=format&fit=crop&w=1200&q=80',
            'coral-catering'      => 'https://images.unsplash.com/photo-1555244162-803834f70033?auto=format&fit=crop&w=1200&q=80',
            'teal-physio'         => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?auto=format&fit=crop&w=1200&q=80',
            'slate-movers'        => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1200&q=80',
            'lavender-spa'        => 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?auto=format&fit=crop&w=1200&q=80',
            'forest-landscape'    => 'https://images.unsplash.com/photo-1558904541-efa843a96f01?auto=format&fit=crop&w=1200&q=80',
            'ruby-dance'          => 'https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?auto=format&fit=crop&w=1200&q=80',
            'ivory-optical'       => 'https://images.unsplash.com/photo-1588776814546-1ffcf47267a5?auto=format&fit=crop&w=1200&q=80',
            'cobalt-coaching'     => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
            'amber-pets'          => 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1200&q=80',

            'carbon-music'        => 'https://images.unsplash.com/photo-1511379938547-c1f69419868d?auto=format&fit=crop&w=1200&q=80',
            'linen-florist'       => 'https://images.unsplash.com/photo-1487530811176-3780de880c2d?auto=format&fit=crop&w=1200&q=80',
            'midnight-tattoo'     => 'https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=1200&q=80',
            'azure-plumber'       => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1200&q=80',
            'emerald-insurance'   => 'https://images.unsplash.com/photo-1450101499163-c8848c66ca85?auto=format&fit=crop&w=1200&q=80',
            'indigo-immigration'  => 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=1200&q=80',
            'warm-cloud-kitchen'  => 'https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1200&q=80',
            'stone-coworking'     => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
            'ice-eyecare'         => 'https://images.unsplash.com/photo-1576091160550-2173dba999ef?auto=format&fit=crop&w=1200&q=80',
            'burgundy-pest'       => 'https://images.unsplash.com/photo-1501183638710-841dd1904471?auto=format&fit=crop&w=1200&q=80',
        ];
    }

    public static function imageFor(string $niche, string $key = ''): string
    {
        $unique = self::uniqueImages();
        if ($key !== '' && isset($unique[$key])) {
            return $unique[$key];
        }
        return 'https://images.unsplash.com/photo-1551076805-e1869033e561?auto=format&fit=crop&w=1200&q=80';
    }

    public static function categories(): array
    {
        return [
            'Healthcare & Clinics',
            'Food & Hospitality',
            'Beauty & Wellness',
            'Professional Services',
            'Real Estate & Home',
            'Fitness & Sports',
            'Automotive & Tech',
            'Education & Kids',
            'Events & Creative',
            'Retail & Lifestyle',
        ];
    }

    public static function inferCategory(string $niche): string
    {
        $n = strtolower($niche);
        if (preg_match('/clinic|dental|ayurveda|pharmacy|pediatric|diagnostic|physio|pet|eye|hospital/', $n)) return 'Healthcare & Clinics';
        if (preg_match('/restaurant|cafe|bakery|hotel|catering|kitchen|food/', $n)) return 'Food & Hospitality';
        if (preg_match('/salon|bridal|spa|massage|tattoo/', $n)) return 'Beauty & Wellness';
        if (preg_match('/law|agency|software|finance|account|tax|insurance|visa|immigration|coworking/', $n)) return 'Professional Services';
        if (preg_match('/real estate|interior|architecture|solar|movers|landscape|plumb|pest|home/', $n)) return 'Real Estate & Home';
        if (preg_match('/gym|fitness|yoga|dance/', $n)) return 'Fitness & Sports';
        if (preg_match('/car|auto|tech|repair|electronic/', $n)) return 'Automotive & Tech';
        if (preg_match('/school|preschool|coaching|music|education/', $n)) return 'Education & Kids';
        if (preg_match('/event|photo|florist|creative/', $n)) return 'Events & Creative';
        return 'Retail & Lifestyle';
    }

    public static function layouts(): array
    {
        return [
            'centered-hero',
            'split-left',
            'split-right',
            'editorial-serif',
            'bento-grid',
            'minimal-framed',
            'bold-banner',
            'glass-obsidian',
            'diagonal-accent',
            'magazine-columns',
        ];
    }

    public static function fonts(): array
    {
        return [
            'Outfit', 'DM Sans', 'Plus Jakarta Sans', 'Space Grotesk',
            'Playfair Display', 'Cormorant Garamond', 'Poppins', 'Manrope',
            'Lora', 'Fraunces', 'Inter',
        ];
    }

    /**
     * Built-in seed definitions for the 50 unique single-page website templates.
     */
    public static function defaults(): array
    {
        $layouts = self::layouts();

        // [key, name, niche, bg, card, text, muted, accent, secondary, font, radius, is_light]
        $defs = [
            ['obsidian-gold', 'Obsidian Gold', 'Luxury Agency', '#070709', '#12100d', '#f8f2e4', '#a89b7c', '#d4af37', '#9a7014', 'Outfit', '24px', false],
            ['warm-hospitality', 'Warm Hospitality', 'Fine Dining Restaurant', '#130b07', '#1f130c', '#fff4e6', '#c9a98d', '#f97316', '#b45309', 'Playfair Display', '20px', false],
            ['ivory-clinic', 'Ivory Wellness Clinic', 'Health & Wellness Clinic', '#faf8f4', '#ffffff', '#1c2420', '#5c6b64', '#2f6f5e', '#1e4b3f', 'Lora', '22px', true],
            ['azure-dental', 'Azure Dental Care', 'Dental Studio', '#f2f8fc', '#ffffff', '#0f2233', '#526c82', '#0284c7', '#0369a1', 'Plus Jakarta Sans', '18px', true],
            ['midnight-gym', 'Neon Iron Gym', 'Fitness & Gym', '#09090b', '#141418', '#fafafa', '#a1a1aa', '#ef4444', '#b91c1c', 'Space Grotesk', '12px', false],
            ['rose-salon', 'Velvet Rose Salon', 'Beauty Salon', '#fff5f7', '#ffffff', '#2d121a', '#7c5360', '#e11d48', '#9f1239', 'Cormorant Garamond', '28px', true],
            ['slate-legal', 'Slate Counsel Law', 'Law Firm', '#0f172a', '#17223a', '#f1f5f9', '#94a3b8', '#c8a96e', '#94743b', 'Lora', '10px', false],
            ['emerald-ayurveda', 'Emerald Ayurveda', 'Ayurveda Center', '#f0f7f3', '#ffffff', '#11261c', '#4b6b5c', '#059669', '#047857', 'Fraunces', '26px', true],
            ['sand-realty', 'Sandstone Realty', 'Real Estate', '#f7f4ee', '#ffffff', '#231f1a', '#6b6257', '#b45309', '#78350f', 'Manrope', '16px', true],
            ['indigo-saas', 'Indigo Cloud SaaS', 'Software Agency', '#070914', '#10142a', '#eef2ff', '#9aa5ce', '#6366f1', '#4338ca', 'Outfit', '20px', false],

            ['espresso-cafe', 'Espresso Roastery', 'Specialty Cafe', '#18110d', '#241a14', '#f7ede2', '#bfa895', '#d97706', '#92400e', 'Fraunces', '22px', false],
            ['mint-pharmacy', 'Mint Pharmacy', 'Pharmacy & Store', '#f3fbf9', '#ffffff', '#0e2924', '#4d736b', '#0d9488', '#0f766e', 'DM Sans', '16px', true],
            ['royal-jewels', 'Royal Jewels', 'Jewelry Boutique', '#0b0a12', '#151320', '#faf5e8', '#afa6be', '#e5b94c', '#a17a1a', 'Cormorant Garamond', '18px', false],
            ['crimson-auto', 'Crimson Detailing', 'Car Detailing', '#0c0c0e', '#17171c', '#f4f4f5', '#a1a1aa', '#dc2626', '#7f1d1d', 'Space Grotesk', '10px', false],
            ['cobalt-tech', 'Cobalt Electronics', 'Tech Repair', '#081120', '#0f1d35', '#e8f1ff', '#93a9cf', '#3b82f6', '#1d4ed8', 'Plus Jakarta Sans', '14px', false],
            ['blush-bridal', 'Blush Bridal Studio', 'Bridal Makeup', '#fdf6f8', '#ffffff', '#2f1521', '#7d5668', '#db2777', '#9d174d', 'Playfair Display', '28px', true],
            ['sage-yoga', 'Sage Lotus Yoga', 'Yoga & Meditation', '#f4f6f2', '#ffffff', '#1e261b', '#5d6b57', '#4d7c0f', '#365314', 'Lora', '30px', true],
            ['terracotta-interior', 'Terracotta Interiors', 'Interior Design', '#faf3ee', '#ffffff', '#2b1810', '#7a594a', '#c2410c', '#9a3412', 'Outfit', '14px', true],
            ['graphite-architect', 'Graphite Architecture', 'Architecture Studio', '#121212', '#1e1e1e', '#f5f5f5', '#a3a3a3', '#d4d4d8', '#71717a', 'Manrope', '4px', false],
            ['ocean-travel', 'Oceanic Travel', 'Travel Agency', '#eef9fc', '#ffffff', '#0b2530', '#486d7d', '#0891b2', '#0e7490', 'Poppins', '22px', true],

            ['amber-bakery', 'Golden Crumb Bakery', 'Artisan Bakery', '#fffaf0', '#ffffff', '#2d1c0c', '#7c5f43', '#d97706', '#b45309', 'Fraunces', '26px', true],
            ['violet-events', 'Violet Gala Events', 'Event Planner', '#10091c', '#1b102e', '#f5f0ff', '#ab9cc7', '#a855f7', '#7e22ce', 'Outfit', '24px', false],
            ['steel-solar', 'SolarEdge Energy', 'Solar & Power', '#f2f7f5', '#ffffff', '#12241f', '#4e6961', '#16a34a', '#15803d', 'Space Grotesk', '14px', true],
            ['sky-pediatrics', 'BrightKids Clinic', 'Pediatric Clinic', '#f3f9ff', '#ffffff', '#11263d', '#547394', '#2563eb', '#0ea5e9', 'Poppins', '28px', true],
            ['charcoal-photo', 'Charcoal Lens Studio', 'Photography', '#0d0d0f', '#18181b', '#fafafa', '#9ca3af', '#eab308', '#a16207', 'Playfair Display', '8px', false],
            ['peach-preschool', 'SunnyDay Preschool', 'Preschool & Care', '#fff8f2', '#ffffff', '#2e1d10', '#7c5f48', '#f97316', '#ec4899', 'Poppins', '30px', true],
            ['navy-finance', 'Harbor Wealth', 'Accounting & Tax', '#0a1426', '#12213d', '#f1f5f9', '#94a3b8', '#38bdf8', '#0284c7', 'Manrope', '12px', false],
            ['olive-organic', 'Olive Harvest Mart', 'Organic Grocery', '#f4f6f0', '#ffffff', '#1d2614', '#5c6b4e', '#65a30d', '#3f6212', 'Lora', '20px', true],
            ['plum-boutique', 'Plum Silk Boutique', 'Fashion Store', '#160c14', '#241421', '#fdf2f8', '#c49cb8', '#ec4899', '#be185d', 'Cormorant Garamond', '22px', false],
            ['cyan-diagnostic', 'Nova Diagnostics', 'Diagnostic Lab', '#f1fafc', '#ffffff', '#0c2329', '#4a6b75', '#06b6d4', '#0e7490', 'Plus Jakarta Sans', '16px', true],

            ['bronze-hotel', 'Bronze Grand Hotel', 'Boutique Hotel', '#120e0a', '#1d1711', '#f9f1e6', '#b8a690', '#c9934c', '#8f6224', 'Playfair Display', '16px', false],
            ['coral-catering', 'Coral Feast Catering', 'Catering Service', '#fff5f2', '#ffffff', '#2c140e', '#7c564c', '#ea580c', '#dc2626', 'DM Sans', '24px', true],
            ['teal-physio', 'ActiveMotion Physio', 'Physiotherapy', '#f2fbfb', '#ffffff', '#0f2929', '#4f7373', '#0d9488', '#14b8a6', 'Manrope', '18px', true],
            ['slate-movers', 'SwiftMove Logistics', 'Movers & Packers', '#11161f', '#1a2230', '#eef2f7', '#94a3b8', '#f59e0b', '#d97706', 'Space Grotesk', '12px', false],
            ['lavender-spa', 'CalmAura Day Spa', 'Spa & Massage', '#f6f3fa', '#ffffff', '#21182e', '#6d5e80', '#7c3aed', '#5b21b6', 'Cormorant Garamond', '28px', true],
            ['forest-landscape', 'GreenCraft Outdoors', 'Landscaping', '#0e1712', '#17241d', '#edf5ef', '#93b09c', '#22c55e', '#15803d', 'Outfit', '18px', false],
            ['ruby-dance', 'Rhythm Dance Academy', 'Dance Studio', '#17090d', '#241016', '#fff1f2', '#c496a0', '#f43f5e', '#be123c', 'Poppins', '22px', false],
            ['ivory-optical', 'ClearView Optical', 'Optical Store', '#fafaf8', '#ffffff', '#18181b', '#5b5b66', '#4f46e5', '#3730a3', 'DM Sans', '16px', true],
            ['cobalt-coaching', 'Apex Career Coaching', 'Coaching Institute', '#f2f5fc', '#ffffff', '#101a33', '#526080', '#1d4ed8', '#1e40af', 'Plus Jakarta Sans', '16px', true],
            ['amber-pets', 'HappyPaws Vet Clinic', 'Pet Clinic', '#fff9f2', '#ffffff', '#2c1c0f', '#7a6049', '#f59e0b', '#ea580c', 'Poppins', '26px', true],

            ['carbon-music', 'SoundWave Music School', 'Music School', '#0a0a0d', '#15151b', '#f4f4f8', '#9ea0b0', '#06b6d4', '#3b82f6', 'Space Grotesk', '18px', false],
            ['linen-florist', 'Petal & Stem Florist', 'Florist Shop', '#fbf9f6', '#ffffff', '#26201a', '#6e6459', '#be123c', '#881337', 'Fraunces', '26px', true],
            ['midnight-tattoo', 'InkForge Tattoo Studio', 'Tattoo Studio', '#080808', '#141414', '#f5f5f5', '#999999', '#a3e635', '#65a30d', 'Outfit', '6px', false],
            ['azure-plumber', 'BluePipe Plumbing', 'Home Services', '#f2f7fc', '#ffffff', '#0f2238', '#4f6985', '#0284c7', '#0369a1', 'DM Sans', '14px', true],
            ['emerald-insurance', 'TrustShield Insurance', 'Insurance Advisor', '#f2f9f6', '#ffffff', '#11261e', '#4d6b5f', '#047857', '#065f46', 'Manrope', '14px', true],
            ['indigo-immigration', 'GlobalPath Visa', 'Immigration Consultant', '#0b0e1f', '#141936', '#eef2ff', '#9aa6d1', '#818cf8', '#4f46e5', 'Plus Jakarta Sans', '18px', false],
            ['warm-cloud-kitchen', 'SpiceBox Kitchen', 'Cloud Kitchen', '#19100a', '#261810', '#fff4ea', '#c7a990', '#fb923c', '#ea580c', 'Poppins', '22px', false],
            ['stone-coworking', 'DeskHive Coworking', 'Coworking Space', '#f5f5f2', '#ffffff', '#1d1d1a', '#64645d', '#0f172a', '#d97706', 'Outfit', '16px', true],
            ['ice-eyecare', 'OptiLife Eye Care', 'Eye Hospital', '#f2f9fc', '#ffffff', '#0c2230', '#4f6d80', '#0ea5e9', '#0284c7', 'Manrope', '20px', true],
            ['burgundy-pest', 'ShieldGuard Pest Care', 'Pest Control', '#160b0f', '#231319', '#fdf2f4', '#bf99a3', '#fb7185', '#be123c', 'DM Sans', '14px', false],
        ];

        $result = [];
        foreach ($defs as $i => $d) {
            [$key, $name, $niche, $bg, $card, $text, $muted, $accent, $secondary, $font, $radius, $isLight] = $d;
            $result[$key] = [
                'key' => $key,
                'name' => $name,
                'category' => self::inferCategory($niche),
                'niche' => $niche,
                'layout' => $layouts[$i % count($layouts)],
                'bg' => $bg,
                'card' => $card,
                'text' => $text,
                'muted' => $muted,
                'accent' => $accent,
                'secondary' => $secondary,
                'font' => $font,
                'radius' => $radius,
                'is_light' => $isLight,
                'image' => self::imageFor($niche, $key),
            ];
        }

        return $result;
    }

    /**
     * Exact 10 flagship 5–6 page templates shown in the Templates Gallery.
     */
    public static function flagshipKeys(): array
    {
        return [
            'obsidian-gold',
            'ivory-clinic',
            'azure-dental',
            'warm-hospitality',
            'midnight-gym',
            'rose-salon',
            'sand-realty',
            'indigo-saas',
            'bronze-hotel',
            'slate-legal',
        ];
    }

    public static function pagesFor(string $key): array
    {
        if ($key === 'slate-legal') {
            return ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'testimonials' => 'Testimonials', 'contact' => 'Contact'];
        }
        return ['home' => 'Home', 'about' => 'About', 'services' => 'Services', 'gallery' => 'Gallery', 'testimonials' => 'Testimonials', 'contact' => 'Contact'];
    }

    /**
     * Returns 3 unique gallery images tailored to each template (reusing verified Unsplash photos).
     */
    public static function galleryImagesFor(string $key): array
    {
        $hero = self::imageFor('', $key);
        $pool = array_values(array_filter(array_values(self::uniqueImages()), fn($u) => $u !== $hero));
        $hash = abs(crc32($key));
        $count = count($pool);
        return [
            $hero,
            $pool[$hash % $count],
            $pool[($hash + 7) % $count],
            $pool[($hash + 13) % $count],
        ];
    }

    /**
     * Returns all editable templates from the database (falling back to defaults before migration).
     */
    public static function all(): array
    {
        $all = self::defaults();
        try {
            $rows = Database::fetchAll('SELECT * FROM website_templates ORDER BY id ASC');
            if (!empty($rows)) {
                $out = [];
                foreach ($rows as $r) {
                    $k = $r['template_key'];
                    $out[$k] = [
                        'id' => (int) $r['id'],
                        'key' => $k,
                        'name' => $r['name'],
                        'category' => $r['category'] ?: 'Retail & Lifestyle',
                        'niche' => $r['niche'] ?: 'Local Business',
                        'layout' => $r['layout'] ?: 'centered-hero',
                        'bg' => $r['bg_color'] ?: '#070709',
                        'card' => $r['card_color'] ?: '#12100d',
                        'text' => $r['text_color'] ?: '#f8f2e4',
                        'muted' => $r['muted_color'] ?: '#a89b7c',
                        'accent' => $r['accent_color'] ?: '#d4af37',
                        'secondary' => $r['secondary_color'] ?: '#9a7014',
                        'font' => $r['font_family'] ?: 'Outfit',
                        'radius' => $r['radius'] ?: '20px',
                        'is_light' => (int) ($r['is_light'] ?? 0) === 1,
                        'image' => self::imageFor((string) ($r['niche'] ?? ''), (string) $k),
                        'pages' => self::pagesFor((string) $k),
                    ];
                }
                return $out;
            }
        } catch (\Throwable $e) {
            // Table not migrated yet
        }
        return array_intersect_key($all, array_flip(self::flagshipKeys()));
    }

    public static function get(string $key): array
    {
        $all = self::all();
        if (isset($all[$key])) {
            return $all[$key];
        }
        // Keep legacy existing user websites rendering seamlessly even when template isn't in the 10-template gallery
        $defaults = self::defaults();
        if (isset($defaults[$key])) {
            $d = $defaults[$key];
            $d['pages'] = self::pagesFor($key);
            return $d;
        }
        $aliases = [
            'dark-tech' => 'indigo-saas',
            'clean-pro' => 'ivory-clinic',
            'gradient-modern' => 'obsidian-gold',
        ];
        if (isset($aliases[$key]) && isset($all[$aliases[$key]])) {
            return $all[$aliases[$key]];
        }
        return reset($all);
    }

    public static function keys(): array
    {
        return array_keys(self::all());
    }
}
