<?php
namespace Database\Seeders;

use App\Models\{Role, User, Category, SubSection, Country, Denomination};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder {
    public function run(): void {

        $roles = [
            ['name'=>'admin',  'label_ar'=>'مدير'],
            ['name'=>'seller', 'label_ar'=>'بائع'],
            ['name'=>'user',   'label_ar'=>'مستخدم'],
        ];
        foreach ($roles as $r) Role::updateOrCreate(['name'=>$r['name']], $r);

        $admin = User::updateOrCreate(
            ['country_code'=>'+20','phone'=>'1000000000'],
            ['name'=>'مدير فلس','password'=>Hash::make('password')]
        );
        $admin->roles()->syncWithoutDetaching([Role::where('name','admin')->value('id')]);

        $seller = User::updateOrCreate(
            ['country_code'=>'+20','phone'=>'1000000001'],
            ['name'=>'بائع تجريبي','password'=>Hash::make('password'),'shop_name'=>'متجر النوادر']
        );
        $seller->roles()->syncWithoutDetaching([Role::where('name','seller')->value('id')]);

        $categories = [
            ['name_ar'=>'عملات ورقية',   'slug'=>'paper',    'icon'=>'📜'],
            ['name_ar'=>'عملات معدنية',  'slug'=>'coins',    'icon'=>'🪙'],
            ['name_ar'=>'أنتيك',         'slug'=>'antiques', 'icon'=>'🏺'],
            ['name_ar'=>'مصبوغات فضية',  'slug'=>'silver',   'icon'=>'⚪'],
            ['name_ar'=>'عملات ذهبية',   'slug'=>'gold',     'icon'=>'🥇'],
        ];
        foreach ($categories as $i => $c) {
            $cat = Category::updateOrCreate(['slug'=>$c['slug']], $c + ['sort'=>$i,'is_active'=>true]);
            foreach ([
                ['ar'=>'قسم البيع',      'slug'=>'sale',    'type'=>'sale'],
                ['ar'=>'قسم العرض',      'slug'=>'display', 'type'=>'display'],
                ['ar'=>'قسم المعلومات',  'slug'=>'info',    'type'=>'info'],
            ] as $j => $s) {
                SubSection::updateOrCreate(
                    ['category_id'=>$cat->id,'slug'=>$s['slug']],
                    ['name_ar'=>$s['ar'],'type'=>$s['type'],'sort'=>$j,'is_active'=>true]
                );
            }
        }

        $countries = [
            ['name_ar'=>'مصر','slug'=>'egypt','iso2'=>'EG'],
            ['name_ar'=>'السعودية','slug'=>'ksa','iso2'=>'SA'],
            ['name_ar'=>'الإمارات','slug'=>'uae','iso2'=>'AE'],
            ['name_ar'=>'العراق','slug'=>'iraq','iso2'=>'IQ'],
            ['name_ar'=>'الأردن','slug'=>'jordan','iso2'=>'JO'],
        ];
        foreach ($countries as $c) Country::updateOrCreate(['slug'=>$c['slug']], $c);

        $paper = Category::where('slug','paper')->first();
        $egypt = Country::where('slug','egypt')->first();
        foreach (['5 جنيه','10 جنيه','20 جنيه','50 جنيه','100 جنيه','200 جنيه'] as $d) {
            Denomination::updateOrCreate(
                ['country_id'=>$egypt->id,'category_id'=>$paper->id,'slug'=>Str::slug($d)],
                ['name_ar'=>$d,'currency_code'=>'EGP']
            );
        }

        $this->call(DemoSeeder::class);
    }
}
