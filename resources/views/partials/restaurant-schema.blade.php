
@php
    use App\Models\Setting;
    use App\Models\OpeningHour;

    $settings = Setting::first();

    $dayMapping = [
        'Monday' => 'https://schema.org/Monday',
        'Tuesday' => 'https://schema.org/Tuesday',
        'Wednesday' => 'https://schema.org/Wednesday',
        'Thursday' => 'https://schema.org/Thursday',
        'Friday' => 'https://schema.org/Friday',
        'Saturday' => 'https://schema.org/Saturday',
        'Sunday' => 'https://schema.org/Sunday',
    ];

    // Regular weekly opening hours
    $regularHours = OpeningHour::where('is_special', false)
        ->where('is_closed', false)
        ->whereNotNull('opening_time')
        ->whereNotNull('closing_time')
        ->get();

    $openingSpecifications = $regularHours
        ->filter(fn ($hour) => isset($dayMapping[$hour->day_of_week]))
        ->map(fn ($hour) => [
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => $dayMapping[$hour->day_of_week],
            'opens' => substr($hour->opening_time, 0, 5),
            'closes' => substr($hour->closing_time, 0, 5),
        ])
        ->values()
        ->all();

    // Special opening hours and holiday closures
    $specialHours = OpeningHour::where('is_special', true)
        ->whereNotNull('special_date')
        ->get();

    $specialSpecifications = $specialHours
        ->map(function ($hour) {
            $date = $hour->special_date->format('Y-m-d');

            return [
                '@type' => 'OpeningHoursSpecification',
                'validFrom' => $date,
                'validThrough' => $date,
                'opens' => $hour->is_closed
                    ? '00:00'
                    : substr($hour->opening_time, 0, 5),
                'closes' => $hour->is_closed
                    ? '00:00'
                    : substr($hour->closing_time, 0, 5),
            ];
        })
        ->values()
        ->all();

    $restaurantSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Restaurant',

        'name' => $settings?->restaurant_name,

        'description' => $settings?->seo_description
            ?: $settings?->hero_description,

        'url' => $settings?->website_url,

        'image' => $settings?->hero_image
            ? asset('storage/' . $settings->hero_image)
            : null,

        'logo' => $settings?->logo
            ? asset('storage/' . $settings->logo)
            : null,

        'telephone' => $settings?->phone,
        'email' => $settings?->email,

        'address' => $settings?->address ? [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings->address,
        ] : null,

        'sameAs' => array_values(array_filter([
            $settings?->facebook_url,
            $settings?->instagram_url,
        ])),

        'openingHoursSpecification' => $openingSpecifications,

        'specialOpeningHoursSpecification' => $specialSpecifications,
    ];

    $restaurantSchema = array_filter(
        $restaurantSchema,
        fn ($value) => $value !== null && $value !== []
    );
@endphp

<script type="application/ld+json">
{!! json_encode(
    $restaurantSchema,
    JSON_UNESCAPED_SLASHES |
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_AMP |
    JSON_HEX_QUOT
) !!}
</script>
