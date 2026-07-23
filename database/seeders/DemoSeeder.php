<?php
namespace Database\Seeders;

use App\Models\{Role, User, Category, SubSection, Country, Denomination, Coin, CoinImage, Banner};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $seller = User::firstWhere(['country_code' => '+20', 'phone' => '1000000001'])
            ?? User::create([
                'country_code' => '+20', 'phone' => '1000000001',
                'name' => 'بائع تجريبي', 'password' => Hash::make('password'),
                'shop_name' => 'متجر النوادر',
            ]);
        $seller->roles()->syncWithoutDetaching([Role::where('name', 'seller')->value('id')]);

        $this->seedBanners();

        // Extra denominations per (country, category)
        $plan = [
            ['egypt', 'paper', 'EGP', ['5 جنيه', '10 جنيه', '20 جنيه', '50 جنيه', '100 جنيه', '200 جنيه']],
            ['ksa',   'paper', 'SAR', ['1 ريال', '5 ريال', '10 ريال', '50 ريال', '100 ريال']],
            ['uae',   'paper', 'AED', ['5 درهم', '10 درهم', '50 درهم']],
            ['iraq',  'paper', 'IQD', ['250 دينار', '1000 دينار', '5000 دينار']],
            ['egypt', 'coins', 'EGP', ['25 قرش', '50 قرش', '1 جنيه']],
            ['egypt', 'gold',  'EGP', ['جنيه ذهب', 'نصف جنيه ذهب']],
            ['ksa',   'gold',  'SAR', ['جنيه سعودي ذهب']],
        ];

        $rulers = ['محمد نجيب', 'جمال عبد الناصر', 'أنور السادات', 'الملك فيصل', 'الملك عبد العزيز', 'زايد بن سلطان'];
        $printers = ['De La Rue, London', 'دار طباعة النقد', 'Bundesdruckerei', 'Royal Mint'];
        $grades = ['UNC', 'AU', 'XF', 'VF', 'F'];

        foreach ($plan as [$countrySlug, $catSlug, $currency, $denoms]) {
            $country = Country::firstWhere('slug', $countrySlug);
            $category = Category::firstWhere('slug', $catSlug);
            if (!$country || !$category) continue;

            $subs = SubSection::where('category_id', $category->id)->get()->keyBy('type');

            foreach ($denoms as $dIndex => $denomName) {
                $denom = Denomination::updateOrCreate(
                    ['country_id' => $country->id, 'category_id' => $category->id, 'name_ar' => $denomName],
                    ['slug' => $countrySlug . '-' . $catSlug . '-' . ($dIndex + 1), 'currency_code' => $currency, 'face_value' => (float) (preg_replace('/[^0-9.]/', '', $denomName) ?: 0)]
                );

                // one coin per subsection type (sale / display / info)
                foreach (['sale', 'display', 'info'] as $type) {
                    $sub = $subs->get($type);
                    if (!$sub) continue;

                    $slug = 'demo-' . $category->id . '-' . $sub->id . '-' . $denom->id;
                    $forSale = $type === 'sale';
                    $year = 1960 + (($dIndex + $category->id) % 55);

                    $coin = Coin::updateOrCreate(
                        ['slug' => $slug],
                        [
                            'seller_id'      => $seller->id,
                            'category_id'    => $category->id,
                            'sub_section_id' => $sub->id,
                            'country_id'     => $country->id,
                            'denomination_id'=> $denom->id,
                            'title_ar'       => $denomName . ' - ' . $country->name_ar . ' (' . $year . ')',
                            'description'    => 'قطعة نادرة من فئة ' . $denomName . ' الصادرة عن ' . $country->name_ar . '. حالة ممتازة ومناسبة للاقتناء والعرض ضمن المجموعات المتخصصة.',
                            'issue'          => 'الإصدار ' . (($dIndex % 3) + 1),
                            'ruler'          => $rulers[array_rand($rulers)],
                            'year_issued'    => $year,
                            'year_withdrawn' => $year + 12,
                            'face_value'     => $denom->face_value,
                            'currency_code'  => $currency,
                            'serial_number'  => strtoupper(Str::random(2)) . random_int(100000, 999999),
                            'printer'        => $printers[array_rand($printers)],
                            'material'       => $catSlug === 'gold' ? 'ذهب عيار 21' : ($catSlug === 'coins' ? 'نيكل' : 'ورق قطني'),
                            'grade'          => $grades[array_rand($grades)],
                            'weight_g'       => $catSlug === 'paper' ? null : round(random_int(50, 300) / 10, 2),
                            'dimensions'     => $catSlug === 'paper' ? '160 × 70 مم' : 'قطر 24 مم',
                            'for_sale'       => $forSale,
                            'price'          => $forSale ? (float) random_int(150, 6000) : null,
                            'stock'          => $forSale ? random_int(1, 8) : 1,
                            'video_url'      => $dIndex === 0 ? 'https://www.youtube.com/embed/dQw4w9WgXcQ' : null,
                            'status'         => 'published',
                        ]
                    );

                    // Prefer real photo pool when available; fall back to decorative SVG.
                    if ($coin->images()->count() === 0) {
                        $poolDir = storage_path('app/public/coins/_pool');
                        $pool = is_dir($poolDir)
                            ? collect(glob($poolDir . DIRECTORY_SEPARATOR . 'img-*.{jpg,png,webp}', GLOB_BRACE) ?: [])->values()
                            : collect();

                        if ($pool->count() >= 1) {
                            foreach (['الوجه', 'الظهر'] as $i => $side) {
                                $src = $pool[($coin->id + $i) % $pool->count()];
                                $ext = pathinfo($src, PATHINFO_EXTENSION) ?: 'jpg';
                                $rel = 'coins/' . $slug . '-' . ($i === 0 ? 'obverse' : 'reverse') . '.' . $ext;
                                @copy($src, storage_path('app/public/' . $rel));
                                CoinImage::create(['coin_id' => $coin->id, 'path' => $rel, 'caption' => $side, 'sort' => $i]);
                            }
                        } else {
                            foreach (['الوجه', 'الظهر'] as $i => $side) {
                                $path = 'coins/' . $slug . '-' . $i . '.svg';
                                Storage::disk('public')->put($path, $this->noteSvg($denomName, $country->name_ar, $currency, $catSlug, $side, $year));
                                CoinImage::create(['coin_id' => $coin->id, 'path' => $path, 'caption' => $side, 'sort' => $i]);
                            }
                        }
                    }
                }
            }
        }
    }

    private function seedBanners(): void
    {
        $banners = [
            ['t' => 'مزاد القطع النادرة', 's' => 'اكتشف أندر العملات الورقية والمعدنية من مختلف العصور', 'c1' => '#0E3A2A', 'c2' => '#154C38'],
            ['t' => 'العملات الذهبية', 's' => 'مجموعة مختارة من العملات الذهبية الأصلية الموثقة', 'c1' => '#1a1206', 'c2' => '#3a2c10'],
            ['t' => 'انضم كبائع اليوم', 's' => 'اعرض مقتنياتك لآلاف الهواة والمجمّعين حول العالم', 'c1' => '#0B1F17', 'c2' => '#0E3A2A'],
        ];
        foreach ($banners as $i => $b) {
            $path = 'banners/demo-' . $i . '.svg';
            Storage::disk('public')->put($path, $this->bannerSvg($b['t'], $b['s'], $b['c1'], $b['c2']));
            Banner::updateOrCreate(
                ['media_url' => $path],
                ['title' => $b['t'], 'subtitle' => $b['s'], 'media_type' => 'image', 'sort' => $i, 'is_active' => true]
            );
        }
    }

    private function bannerSvg(string $title, string $subtitle, string $c1, string $c2): string
    {
        // Decorative background only. Titles are rendered by the Blade overlay (proper RTL).
        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1600 620" width="1600" height="620">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="$c1"/><stop offset="1" stop-color="$c2"/>
    </linearGradient>
    <pattern id="dots" width="34" height="34" patternUnits="userSpaceOnUse">
      <circle cx="2" cy="2" r="2" fill="#C9A44C" opacity="0.10"/>
    </pattern>
  </defs>
  <rect width="1600" height="620" fill="url(#g)"/>
  <rect width="1600" height="620" fill="url(#dots)"/>
  <circle cx="1240" cy="310" r="250" fill="none" stroke="#C9A44C" stroke-width="2" opacity="0.30"/>
  <circle cx="1240" cy="310" r="190" fill="none" stroke="#C9A44C" stroke-width="1.5" opacity="0.22"/>
  <circle cx="1240" cy="310" r="130" fill="none" stroke="#C9A44C" stroke-width="1" opacity="0.16"/>
  <text x="1240" y="360" text-anchor="middle" fill="#C9A44C" opacity="0.18" font-family="Georgia,serif" font-style="italic" font-size="200" font-weight="700">fils</text>
</svg>
SVG;
    }

    private function noteSvg(string $denom, string $country, string $currency, string $cat, string $side, int $year): string
    {
        $denom = htmlspecialchars($denom, ENT_QUOTES);
        $country = htmlspecialchars($country, ENT_QUOTES);
        $isGold = $cat === 'gold';
        $isCoin = $cat === 'coins' || $isGold;
        $paper = $isGold ? '#2a1e08' : ($isCoin ? '#173d2c' : '#f2efe2');
        $ink = $isCoin ? '#E5C87A' : '#0E3A2A';
        $accent = '#C9A44C';

        if ($isCoin) {
            return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" width="800" height="600">
  <rect width="800" height="600" fill="#0E3A2A"/>
  <circle cx="400" cy="300" r="250" fill="$paper" stroke="$accent" stroke-width="10"/>
  <circle cx="400" cy="300" r="215" fill="none" stroke="$accent" stroke-width="3" opacity="0.6"/>
  <text x="400" y="250" text-anchor="middle" fill="$ink" font-family="'Segoe UI',Tahoma,Arial,sans-serif" font-size="46" font-weight="800" direction="rtl">$country</text>
  <text x="400" y="330" text-anchor="middle" fill="$accent" font-family="'Segoe UI',Tahoma,Arial,sans-serif" font-size="60" font-weight="800" direction="rtl">$denom</text>
  <text x="400" y="390" text-anchor="middle" fill="$ink" font-family="Georgia,serif" font-size="34">$year</text>
  <text x="400" y="440" text-anchor="middle" fill="$ink" font-family="Georgia,serif" font-size="24" opacity="0.7">$side · $currency</text>
</svg>
SVG;
        }

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 380" width="800" height="380">
  <defs>
    <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#f6f3e6"/><stop offset="1" stop-color="#e7e0c8"/>
    </linearGradient>
  </defs>
  <rect width="800" height="380" fill="url(#bg)"/>
  <rect x="16" y="16" width="768" height="348" fill="none" stroke="$accent" stroke-width="3"/>
  <rect x="30" y="30" width="740" height="320" fill="none" stroke="$accent" stroke-width="1" opacity="0.5"/>
  <circle cx="150" cy="190" r="90" fill="none" stroke="#0E3A2A" stroke-width="2" opacity="0.35"/>
  <text x="150" y="205" text-anchor="middle" fill="#0E3A2A" font-family="Georgia,serif" font-style="italic" font-size="60" font-weight="700">fils</text>
  <text x="760" y="120" text-anchor="end" fill="#0E3A2A" font-family="'Segoe UI',Tahoma,Arial,sans-serif" font-size="40" font-weight="800" direction="rtl">$country</text>
  <text x="760" y="215" text-anchor="end" fill="$accent" font-family="'Segoe UI',Tahoma,Arial,sans-serif" font-size="66" font-weight="800" direction="rtl">$denom</text>
  <text x="760" y="270" text-anchor="end" fill="#0E3A2A" font-family="Georgia,serif" font-size="26" opacity="0.75">$year · $side</text>
  <text x="40" y="330" fill="#0E3A2A" font-family="Georgia,serif" font-size="22" opacity="0.6">$currency</text>
</svg>
SVG;
    }
}
