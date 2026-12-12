<?php

declare(strict_types=1);

namespace AlFalaq\Locale\Internal;

/**
 * @internal Project-authored seed labels for en/ar/fa (MIT, no CLDR/ICU data).
 */
final class SeedLabels
{
    /**
     * Frozen domains: prayer, hijri_month, criterion, warning, status, method.
     *
     * @var array<string, array<string, array<int|string, string>>>
     */
    private const LABELS = [
        'en' => [
            'prayer' => [
                'imsak' => 'Imsak', 'fajr' => 'Fajr', 'sunrise' => 'Sunrise',
                'syuruk' => 'Syuruk', 'ishraq' => 'Ishraq', 'dhuha' => 'Dhuha',
                'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha',
            ],
            'hijri_month' => [
                '1' => 'Muharram', '2' => 'Safar', '3' => 'Rabiʿ al-awwal',
                '4' => 'Rabiʿ al-thani', '5' => 'Jumada al-ula', '6' => 'Jumada al-akhirah',
                '7' => 'Rajab', '8' => 'Shaʿban', '9' => 'Ramadan', '10' => 'Shawwal',
                '11' => 'Dhu al-Qaʿdah', '12' => 'Dhu al-Hijjah',
            ],
            'criterion' => [
                'yallop' => 'Yallop', 'odeh' => 'Odeh',
                'mabims1992' => 'MABIMS 1992', 'neomabims2021' => 'Neo-MABIMS 2021',
            ],
            'warning' => [
                'delta_t_extrapolated' => 'ΔT extrapolated',
                'polar_fallback_applied' => 'Polar fallback applied',
                'sunset_frame_maghrib_fallback' => 'Maghrib fallback applied to sunset frame',
                'moonset_indeterminate' => 'Moonset indeterminate',
                'crescent_criterion_is_not_observation' => 'Crescent criterion is not an observation',
                'generated_calendar_table' => 'Generated calendar table',
                'tabular_calendar_estimate' => 'Tabular calendar estimate',
                'unidentified_calculation_source' => 'Unidentified calculation source',
            ],
            'status' => [
                'complete' => 'Complete', 'extrapolated' => 'Extrapolated',
                'fallback_applied' => 'Fallback applied', 'indeterminate' => 'Indeterminate',
                'decision_required' => 'Decision required',
            ],
            'method' => [
                'none' => 'None', 'muslim_world_league' => 'Muslim World League',
                'egyptian' => 'Egyptian', 'karachi' => 'Karachi',
                'umm_al_qura' => 'Umm al-Qura', 'dubai' => 'Dubai',
                'moon_sighting_committee' => 'Moon Sighting Committee',
                'north_america' => 'North America', 'kuwait' => 'Kuwait',
                'qatar' => 'Qatar', 'singapore' => 'Singapore', 'turkey' => 'Turkey',
                'tehran' => 'Tehran', 'morocco' => 'Morocco', 'jakim' => 'JAKIM',
                'kemenag' => 'KEMENAG', 'muis' => 'MUIS', 'brunei' => 'Brunei',
                'uoif' => 'UOIF',
            ],
        ],
        'ar' => [
            'prayer' => [
                'imsak' => 'الإمساك', 'fajr' => 'الفجر', 'sunrise' => 'الشروق',
                'syuruk' => 'الشروق', 'ishraq' => 'الإشراق', 'dhuha' => 'الضحى',
                'dhuhr' => 'الظهر', 'asr' => 'العصر', 'maghrib' => 'المغرب', 'isha' => 'العشاء',
            ],
            'hijri_month' => [
                '1' => 'محرم', '2' => 'صفر', '3' => 'ربيع الأول', '4' => 'ربيع الثاني',
                '5' => 'جمادى الأولى', '6' => 'جمادى الآخرة', '7' => 'رجب', '8' => 'شعبان',
                '9' => 'رمضان', '10' => 'شوال', '11' => 'ذو القعدة', '12' => 'ذو الحجة',
            ],
            'criterion' => [
                'yallop' => 'يالوب', 'odeh' => 'أودة',
                'mabims1992' => 'مابيمس 1992', 'neomabims2021' => 'مابيمس الجديد 2021',
            ],
            'warning' => [
                'delta_t_extrapolated' => 'استقراء فارق الزمن',
                'polar_fallback_applied' => 'تطبيق بديل قطبي',
                'sunset_frame_maghrib_fallback' => 'بديل المغرب لإطار الغروب',
                'moonset_indeterminate' => 'غروب القمر غير محدد',
                'crescent_criterion_is_not_observation' => 'معيار الهلال ليس رصداً',
                'generated_calendar_table' => 'جدول تقويم مولّد',
                'tabular_calendar_estimate' => 'تقدير تقويم جدولي',
                'unidentified_calculation_source' => 'مصدر حسابي غير معرّف',
            ],
            'status' => [
                'complete' => 'مكتمل', 'extrapolated' => 'مستقرأ',
                'fallback_applied' => 'تم تطبيق بديل', 'indeterminate' => 'غير محدد',
                'decision_required' => 'يتطلب قراراً',
            ],
            'method' => [
                'none' => 'لا شيء', 'muslim_world_league' => 'رابطة العالم الإسلامي',
                'egyptian' => 'المصري', 'karachi' => 'كراتشي', 'umm_al_qura' => 'أم القرى',
                'dubai' => 'دبي', 'moon_sighting_committee' => 'لجنة تحري الهلال',
                'north_america' => 'أمريكا الشمالية', 'kuwait' => 'الكويت', 'qatar' => 'قطر',
                'singapore' => 'سنغافورة', 'turkey' => 'تركيا', 'tehran' => 'طهران',
                'morocco' => 'المغرب', 'jakim' => 'جاكيم', 'kemenag' => 'كيميناغ',
                'muis' => 'ميوس', 'brunei' => 'بروناي', 'uoif' => 'يويف',
            ],
        ],
        'fa' => [
            'prayer' => [
                'imsak' => 'امساک', 'fajr' => 'اذان صبح', 'sunrise' => 'طلوع آفتاب',
                'syuruk' => 'طلوع آفتاب', 'ishraq' => 'اشراق', 'dhuha' => 'ضحی',
                'dhuhr' => 'ظهر', 'asr' => 'عصر', 'maghrib' => 'مغرب', 'isha' => 'عشاء',
            ],
            'hijri_month' => [
                '1' => 'محرم', '2' => 'صفر', '3' => 'ربیع الاول', '4' => 'ربیع الثانی',
                '5' => 'جمادی الاولی', '6' => 'جمادی الثانیه', '7' => 'رجب', '8' => 'شعبان',
                '9' => 'رمضان', '10' => 'شوال', '11' => 'ذی القعده', '12' => 'ذی الحجه',
            ],
            'criterion' => [
                'yallop' => 'یالوپ', 'odeh' => 'اوده',
                'mabims1992' => 'مابیمس 1992', 'neomabims2021' => 'مابیمس جدید 2021',
            ],
            'warning' => [
                'delta_t_extrapolated' => 'برون‌یابی ΔT',
                'polar_fallback_applied' => 'جایگزینی قطبی',
                'sunset_frame_maghrib_fallback' => 'جایگزینی مغرب برای چارچوب غروب',
                'moonset_indeterminate' => 'غروب ماه نامشخص',
                'crescent_criterion_is_not_observation' => 'معیار هلال رصد نیست',
                'generated_calendar_table' => 'جدول تقویم تولیدشده',
                'tabular_calendar_estimate' => 'برآورد تقویم جدولی',
                'unidentified_calculation_source' => 'منبع محاسبه ناشناس',
            ],
            'status' => [
                'complete' => 'کامل', 'extrapolated' => 'برون‌یابی‌شده',
                'fallback_applied' => 'جایگزینی اعمال شد', 'indeterminate' => 'نامشخص',
                'decision_required' => 'نیاز به تصمیم',
            ],
            'method' => [
                'none' => 'هیچ', 'muslim_world_league' => 'اتحادیه جهان اسلام',
                'egyptian' => 'مصری', 'karachi' => 'کراچی', 'umm_al_qura' => 'ام القری',
                'dubai' => 'دبی', 'moon_sighting_committee' => 'کمیته رویت هلال',
                'north_america' => 'آمریکای شمالی', 'kuwait' => 'کویت', 'qatar' => 'قطر',
                'singapore' => 'سنگاپور', 'turkey' => 'ترکیه', 'tehran' => 'تهران',
                'morocco' => 'مراکش', 'jakim' => 'جاکیم', 'kemenag' => 'کمنیگ',
                'muis' => 'مویس', 'brunei' => 'برونئی', 'uoif' => 'یوئیف',
            ],
        ],
    ];

    /**
     * Labels for one language.
     *
     * @param string $language Lowercase language subtag.
     * @return array<string, array<int|string, string>> Domain-to-key labels, empty when unsupported.
     */
    public static function forLanguage(string $language): array
    {
        return self::LABELS[$language] ?? [];
    }
}
