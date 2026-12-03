<?php

namespace App\Services;

/**
 * Placeholder listings grounded in the Saudi luxury market: real cities,
 * neighborhoods and coordinates, with areas and SAR prices in a believable range.
 * Rent prices are annual, as Saudi leases are quoted.
 */
class SaudiPropertyCatalog
{
    /** Folder on the public disk that holds catalog photos. */
    public const IMAGE_DIRECTORY = 'property-images/catalog';

    /**
     * Where the committed source photos live, copied to the public disk on sync.
     */
    public static function sourceImagePath(string $file): string
    {
        return database_path('seeders/property-images/'.$file);
    }

    private static function image(string $slug): string
    {
        return self::IMAGE_DIRECTORY.'/'.$slug.'.webp';
    }

    /**
     * @return list<array{
     *     title: string,
     *     title_ar: string,
     *     slug: string,
     *     property_type: string,
     *     property_category: string,
     *     property_description: string,
     *     description: string,
     *     description_ar: string,
     *     property_area: int,
     *     property_location: string,
     *     property_location_ar: string,
     *     images: list<string>,
     *     price: int,
     *     advertising_license_number: string,
     *     featured: bool,
     * }>
     */
    public static function entries(): array
    {
        return [
            [
                'title' => 'Najdi Courtyard Villa in Hittin',
                'title_ar' => 'فيلا نجدية بفناء داخلي في حطين',
                'slug' => 'najdi-courtyard-villa-hittin',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'villa',
                'property_area' => 875,
                'price' => 11_500_000,
                'property_location' => 'https://maps.google.com/?q=24.7652,46.6084',
                'property_location_ar' => 'الرياض، حي حطين',
                'images' => [self::image('najdi-courtyard-villa-hittin')],
                'advertising_license_number' => '7100418235',
                'featured' => true,
                'description' => '<h2>A modern take on Najdi living</h2><p>Set on a corner plot of 875 m² in Hittin, one of north Riyadh\'s most sought-after districts, this villa pairs clean lines with a shaded central courtyard inspired by traditional Najdi homes.</p><ul><li>6 bedrooms, each with its own bathroom</li><li>Separate majlis for men and women with a private guest entrance</li><li>Courtyard pool and landscaped garden with mature palms</li><li>Driver and maid quarters, garage for three cars</li></ul><p>Minutes from King Fahd Road and the Northern Ring Road, with quick access to Boulevard City.</p>',
                'description_ar' => '<h2>رؤية عصرية للبيت النجدي</h2><p>على أرض زاوية بمساحة 875 م² في حي حطين، أحد أرقى أحياء شمال الرياض، تجمع هذه الفيلا بين الخطوط الحديثة وفناء داخلي مظلل مستوحى من البيوت النجدية التقليدية.</p><ul><li>6 غرف نوم لكل منها دورة مياه خاصة</li><li>مجلس رجال ومجلس نساء مع مدخل مستقل للضيوف</li><li>مسبح في الفناء وحديقة منسقة بنخيل مكتمل النمو</li><li>غرفة سائق وغرفة خادمة ومواقف لثلاث سيارات</li></ul><p>على بعد دقائق من طريق الملك فهد والدائري الشمالي، مع وصول سريع إلى بوليفارد سيتي.</p>',
            ],
            [
                'title' => 'Contemporary Family Villa in Al Malqa',
                'title_ar' => 'فيلا عائلية عصرية في الملقا',
                'slug' => 'contemporary-family-villa-al-malqa',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'villa',
                'property_area' => 620,
                'price' => 8_900_000,
                'property_location' => 'https://maps.google.com/?q=24.8123,46.6147',
                'property_location_ar' => 'الرياض، حي الملقا',
                'images' => [self::image('contemporary-family-villa-al-malqa')],
                'advertising_license_number' => '7100527461',
                'featured' => true,
                'description' => '<h2>Quiet street, central location</h2><p>A newly built villa on a 620 m² plot in Al Malqa, close to King Salman Road and the international schools of north Riyadh.</p><ul><li>5 bedrooms including a master suite with dressing room</li><li>Double-height living room with floor-to-ceiling glazing</li><li>Rooftop terrace with outdoor kitchen</li><li>Smart home system and central air conditioning</li></ul><p>Delivered with a 10-year structural warranty and ready to move in.</p>',
                'description_ar' => '<h2>شارع هادئ وموقع مركزي</h2><p>فيلا حديثة البناء على أرض مساحتها 620 م² في حي الملقا، قريبة من طريق الملك سلمان والمدارس العالمية في شمال الرياض.</p><ul><li>5 غرف نوم منها جناح رئيسي مع غرفة ملابس</li><li>صالة معيشة بارتفاع مزدوج وواجهات زجاجية كاملة</li><li>سطح مجهز بمطبخ خارجي</li><li>نظام منزل ذكي وتكييف مركزي</li></ul><p>تسلم مع ضمان إنشائي لمدة 10 سنوات وجاهزة للسكن.</p>',
            ],
            [
                'title' => 'Garden Apartment in Al Nakheel',
                'title_ar' => 'شقة بحديقة في حي النخيل',
                'slug' => 'garden-apartment-al-nakheel',
                'property_type' => 'rent',
                'property_category' => 'residential',
                'property_description' => 'apartment',
                'property_area' => 230,
                'price' => 240_000,
                'property_location' => 'https://maps.google.com/?q=24.7478,46.6421',
                'property_location_ar' => 'الرياض، حي النخيل',
                'images' => [self::image('garden-apartment-al-nakheel')],
                'advertising_license_number' => '7100634092',
                'featured' => false,
                'description' => '<h2>Furnished living near King Saud University</h2><p>A 230 m² ground-floor apartment with a private garden in a gated compound in Al Nakheel. Annual rent of SAR 240,000, payable in two installments.</p><ul><li>3 bedrooms and a maid\'s room</li><li>Fully furnished with fitted kitchen appliances</li><li>Shared pool, gym and children\'s play area</li><li>Two covered parking spaces</li></ul><p>Close to Riyadh Park and the King Abdullah Financial District.</p>',
                'description_ar' => '<h2>سكن مفروش بالقرب من جامعة الملك سعود</h2><p>شقة أرضية بمساحة 230 م² مع حديقة خاصة داخل مجمع سكني مسور في حي النخيل. الإيجار السنوي 240,000 ريال على دفعتين.</p><ul><li>3 غرف نوم وغرفة خادمة</li><li>مفروشة بالكامل مع أجهزة مطبخ مدمجة</li><li>مسبح مشترك وصالة رياضية وملعب أطفال</li><li>موقفان مظللان</li></ul><p>قريبة من الرياض بارك ومركز الملك عبدالله المالي.</p>',
            ],
            [
                'title' => 'Wadi Hanifah Estate in Diriyah',
                'title_ar' => 'قصر على وادي حنيفة في الدرعية',
                'slug' => 'wadi-hanifah-estate-diriyah',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'villa',
                'property_area' => 2000,
                'price' => 24_500_000,
                'property_location' => 'https://maps.google.com/?q=24.7341,46.5752',
                'property_location_ar' => 'الدرعية، على ضفاف وادي حنيفة',
                'images' => [self::image('wadi-hanifah-estate-diriyah')],
                'advertising_license_number' => '7100742318',
                'featured' => true,
                'description' => '<h2>Heritage setting, private grounds</h2><p>A 2,000 m² estate overlooking the palm groves of Wadi Hanifah, a short drive from At-Turaif and Al Bujairi. The facade uses mud-plaster tones and triangular openings drawn from Salmani architecture.</p><ul><li>7 bedrooms and a separate guest villa</li><li>Grand majlis opening onto a palm garden</li><li>Infinity pool facing the wadi</li><li>Stables with space for four horses</li></ul><blockquote>A rare freehold home in one of the Kingdom\'s most historic districts.</blockquote>',
                'description_ar' => '<h2>إرث عريق وأرض خاصة</h2><p>قصر على مساحة 2,000 م² يطل على مزارع النخيل في وادي حنيفة، على مسافة قصيرة من حي الطريف والبجيري. تعتمد الواجهة ألوان اللياسة الطينية والفتحات المثلثة المستوحاة من الطراز السلماني.</p><ul><li>7 غرف نوم وفيلا ضيافة مستقلة</li><li>مجلس كبير يفتح على حديقة نخيل</li><li>مسبح لا متناهي الحافة يطل على الوادي</li><li>إسطبل يتسع لأربعة خيول</li></ul><blockquote>منزل نادر بملكية حرة في أحد أعرق أحياء المملكة.</blockquote>',
            ],
            [
                'title' => 'High-Floor Residence in KAFD',
                'title_ar' => 'شقة في طابق مرتفع بمركز الملك عبدالله المالي',
                'slug' => 'high-floor-residence-kafd',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'apartment',
                'property_area' => 190,
                'price' => 4_350_000,
                'property_location' => 'https://maps.google.com/?q=24.7629,46.6402',
                'property_location_ar' => 'الرياض، مركز الملك عبدالله المالي',
                'images' => [self::image('high-floor-residence-kafd')],
                'advertising_license_number' => '7100851674',
                'featured' => true,
                'description' => '<h2>City views from the financial district</h2><p>A 190 m² residence on the 28th floor of a serviced tower in King Abdullah Financial District, with views across north Riyadh.</p><ul><li>2 bedrooms plus a study</li><li>Concierge, valet parking and 24-hour security</li><li>Residents\' lounge, spa and lap pool</li><li>Direct walkway to the KAFD metro station</li></ul><p>Suited to owners who want a city base or a strong rental asset.</p>',
                'description_ar' => '<h2>إطلالة على المدينة من قلب الحي المالي</h2><p>شقة بمساحة 190 م² في الطابق 28 من برج بخدمات فندقية في مركز الملك عبدالله المالي، مع إطلالة على شمال الرياض.</p><ul><li>غرفتا نوم ومكتب</li><li>خدمة كونسيرج وصف سيارات وأمن على مدار الساعة</li><li>صالة للسكان وسبا ومسبح</li><li>ممر مباشر إلى محطة مترو المركز المالي</li></ul><p>مناسبة لمن يريد سكناً في المدينة أو أصلاً تأجيرياً قوياً.</p>',
            ],
            [
                'title' => 'Office Building on King Fahd Road, Al Olaya',
                'title_ar' => 'مبنى مكاتب على طريق الملك فهد في العليا',
                'slug' => 'office-building-king-fahd-road-al-olaya',
                'property_type' => 'investment',
                'property_category' => 'commercial',
                'property_description' => 'building',
                'property_area' => 3200,
                'price' => 46_000_000,
                'property_location' => 'https://maps.google.com/?q=24.6948,46.6853',
                'property_location_ar' => 'الرياض، حي العليا، طريق الملك فهد',
                'images' => [self::image('office-building-king-fahd-road-al-olaya')],
                'advertising_license_number' => '7100963527',
                'featured' => false,
                'description' => '<h2>Fully leased commercial asset</h2><p>A seven-floor office building with 3,200 m² of built-up area on Riyadh\'s main business corridor, between Kingdom Centre and Al Faisaliah.</p><ol><li>100% occupancy with corporate tenants</li><li>Gross annual income of about SAR 3.4 million</li><li>Ground-floor retail facing King Fahd Road</li><li>Two basement parking levels</li></ol><p>Financial statements and lease schedule are available to qualified buyers.</p>',
                'description_ar' => '<h2>أصل تجاري مؤجر بالكامل</h2><p>مبنى مكاتب من سبعة طوابق بمسطح بناء 3,200 م² على المحور التجاري الرئيسي في الرياض، بين برج المملكة وبرج الفيصلية.</p><ol><li>نسبة إشغال 100% مع مستأجرين من الشركات</li><li>دخل سنوي إجمالي يقارب 3.4 مليون ريال</li><li>محلات تجارية في الدور الأرضي على طريق الملك فهد</li><li>قبوان لمواقف السيارات</li></ol><p>القوائم المالية وجدول العقود متاحة للمشترين المؤهلين.</p>',
            ],
            [
                'title' => 'Seafront Villa in Al Shati, Jeddah',
                'title_ar' => 'فيلا على البحر في حي الشاطئ بجدة',
                'slug' => 'seafront-villa-al-shati-jeddah',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'villa',
                'property_area' => 1150,
                'price' => 16_800_000,
                'property_location' => 'https://maps.google.com/?q=21.5904,39.1081',
                'property_location_ar' => 'جدة، حي الشاطئ',
                'images' => [self::image('seafront-villa-al-shati-jeddah')],
                'advertising_license_number' => '7101074869',
                'featured' => true,
                'description' => '<h2>Living on the Jeddah Corniche</h2><p>A 1,150 m² villa in Al Shati, steps from the Corniche and close to the King Fahd Fountain, with open views of the Red Sea.</p><ul><li>6 bedrooms with sea-facing terraces</li><li>Outdoor pool deck with shaded seating</li><li>Indoor and outdoor majlis</li><li>Ten minutes from Red Sea Mall and the Jeddah Yacht Club</li></ul>',
                'description_ar' => '<h2>السكن على كورنيش جدة</h2><p>فيلا بمساحة 1,150 م² في حي الشاطئ، على بعد خطوات من الكورنيش وقريبة من نافورة الملك فهد، بإطلالة مفتوحة على البحر الأحمر.</p><ul><li>6 غرف نوم بشرفات تطل على البحر</li><li>منطقة مسبح خارجية بجلسات مظللة</li><li>مجلس داخلي ومجلس خارجي</li><li>عشر دقائق من رد سي مول ونادي جدة لليخوت</li></ul>',
            ],
            [
                'title' => 'Beachfront Apartment in Obhur Al Shamaliyah',
                'title_ar' => 'شقة على الشاطئ في أبحر الشمالية',
                'slug' => 'beachfront-apartment-obhur-al-shamaliyah',
                'property_type' => 'sell',
                'property_category' => 'residential',
                'property_description' => 'apartment',
                'property_area' => 210,
                'price' => 3_200_000,
                'property_location' => 'https://maps.google.com/?q=21.7302,39.0948',
                'property_location_ar' => 'جدة، أبحر الشمالية',
                'images' => [self::image('beachfront-apartment-obhur-al-shamaliyah')],
                'advertising_license_number' => '7101185203',
                'featured' => false,
                'description' => '<h2>Weekend home on the Obhur creek</h2><p>A 210 m² apartment in a low-rise beachfront building in Obhur Al Shamaliyah, with a private beach and marina access.</p><ul><li>3 bedrooms and a wide sea-view balcony</li><li>Private beach, pool and kids\' splash area</li><li>Boat mooring available on request</li><li>About 20 minutes from King Abdulaziz International Airport</li></ul>',
                'description_ar' => '<h2>بيت عطلة على شرم أبحر</h2><p>شقة بمساحة 210 م² في مبنى منخفض الارتفاع على الشاطئ في أبحر الشمالية، مع شاطئ خاص ووصول إلى المرسى.</p><ul><li>3 غرف نوم وشرفة واسعة تطل على البحر</li><li>شاطئ خاص ومسبح ومنطقة ألعاب مائية للأطفال</li><li>مرسى للقوارب عند الطلب</li><li>نحو 20 دقيقة من مطار الملك عبدالعزيز الدولي</li></ul>',
            ],
            [
                'title' => 'Hospitality Plot near the Old Town, AlUla',
                'title_ar' => 'أرض ضيافة قرب البلدة القديمة في العلا',
                'slug' => 'hospitality-plot-old-town-alula',
                'property_type' => 'investment',
                'property_category' => 'commercial',
                'property_description' => 'land',
                'property_area' => 15000,
                'price' => 21_000_000,
                'property_location' => 'https://maps.google.com/?q=26.6118,37.9213',
                'property_location_ar' => 'العلا، حي الجديدة',
                'images' => [self::image('hospitality-plot-old-town-alula')],
                'advertising_license_number' => '7101296548',
                'featured' => true,
                'description' => '<h2>Boutique hotel opportunity</h2><p>A 15,000 m² plot near AlUla Old Town and the Al Jadidah arts district, zoned for hospitality use and framed by sandstone cliffs.</p><ol><li>Suited to a 40 to 60 key eco-lodge or boutique resort</li><li>Paved road access and utilities at the boundary</li><li>Short drive to Hegra and Maraya</li><li>Visitor numbers growing year on year under the AlUla development plan</li></ol><p><em>Development terms are subject to Royal Commission for AlUla guidelines.</em></p>',
                'description_ar' => '<h2>فرصة لفندق بوتيك</h2><p>أرض بمساحة 15,000 م² قرب البلدة القديمة وحي الجديدة للفنون في العلا، مخصصة للاستخدام الفندقي وتحيط بها الجبال الرملية.</p><ol><li>مناسبة لنُزل بيئي أو منتجع بوتيك من 40 إلى 60 غرفة</li><li>طريق معبد والخدمات متوفرة عند حدود الأرض</li><li>مسافة قصيرة إلى الحجر ومرايا</li><li>أعداد الزوار في نمو سنوي ضمن خطة تطوير العلا</li></ol><p><em>شروط التطوير تخضع لأنظمة الهيئة الملكية لمحافظة العلا.</em></p>',
            ],
            [
                'title' => 'Coastal Land on the Red Sea, Umluj',
                'title_ar' => 'أرض ساحلية على البحر الأحمر في أملج',
                'slug' => 'coastal-land-red-sea-umluj',
                'property_type' => 'investment',
                'property_category' => 'residential',
                'property_description' => 'land',
                'property_area' => 6500,
                'price' => 7_150_000,
                'property_location' => 'https://maps.google.com/?q=25.0412,37.2685',
                'property_location_ar' => 'أملج، ساحل البحر الأحمر',
                'images' => [self::image('coastal-land-red-sea-umluj')],
                'advertising_license_number' => '7101307912',
                'featured' => false,
                'description' => '<h2>Direct frontage on clear water</h2><p>A 6,500 m² residential plot with about 80 meters of beach frontage in Umluj, the gateway town to the Red Sea destination.</p><ul><li>Approved concept for a private villa compound</li><li>Calm, shallow water and coral reefs offshore</li><li>Around 25 minutes from Red Sea International Airport</li></ul><p>A long-term hold in one of the fastest-growing stretches of the Saudi coast.</p>',
                'description_ar' => '<h2>واجهة مباشرة على مياه صافية</h2><p>أرض سكنية بمساحة 6,500 م² وواجهة بحرية بطول نحو 80 متراً في أملج، بوابة وجهة البحر الأحمر.</p><ul><li>تصور معتمد لمجمع فلل خاص</li><li>مياه هادئة وضحلة وشعاب مرجانية قريبة</li><li>نحو 25 دقيقة من مطار البحر الأحمر الدولي</li></ul><p>استثمار طويل الأمد في واحد من أسرع امتدادات الساحل السعودي نمواً.</p>',
            ],
        ];
    }
}
