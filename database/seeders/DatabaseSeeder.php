<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Телевизори', 'description' => 'Smart TV, OLED, QLED и 4K модели.'],
            ['name' => 'Лаптопи', 'description' => 'Бизнес, гейминг и ултрабуци.'],
            ['name' => 'Смартфони', 'description' => 'Най-новите телефони и аксесоари.'],
            ['name' => 'Аудио', 'description' => 'Слушалки, колони и саундбар системи.'],
            ['name' => 'Домакинска техника', 'description' => 'Уреди за умен и удобен дом.'],
        ])->mapWithKeys(function ($cat) {
            $model = Category::updateOrCreate(['slug' => Str::slug($cat['name'])], $cat + ['slug' => Str::slug($cat['name'])]);
            return [$cat['name'] => $model];
        });

        $products = [
            ['Телевизори','NeoVision 55" 4K QLED Smart TV','NeoVision','Ярка картина, HDR10+ и 120Hz панел.','4K QLED телевизор с Google TV, Wi‑Fi 6, три HDMI 2.1 порта и тънък метален дизайн.',1299,1499,'📺',12,true],
            ['Телевизори','Panora OLED 65 Pro','Panora','Премиум OLED с кинематографичен контраст.','OLED дисплей, Dolby Vision, Dolby Atmos и Game Mode Pro за конзоли.',2499,2799,'🖥️',7,true],
            ['Лаптопи','AstraBook Air 14','Astra','Лек лаптоп за работа и университет.','14-инчов IPS дисплей, 16GB RAM, 512GB SSD и батерия до 14 часа.',1599,1799,'💻',16,true],
            ['Лаптопи','GameForge RTX 15','GameForge','Геймърски лаптоп с мощна видеокарта.','Intel i7, RTX графика, 144Hz екран, RGB клавиатура и подобрено охлаждане.',2399,2599,'🎮',9,false],
            ['Смартфони','Orion X12 5G 256GB','Orion','Флагмански смартфон с 5G и отлична камера.','AMOLED 120Hz, 50MP камера, бързо зареждане и IP68 защита.',1199,1299,'📱',20,true],
            ['Смартфони','PixelWave Lite','PixelWave','Достъпен смартфон с голяма батерия.','6.7 инча дисплей, 128GB памет, 5000mAh батерия и чист Android.',499,599,'📱',35,false],
            ['Аудио','SoundMax ANC Pro','SoundMax','Безжични слушалки с активно шумопотискане.','До 40 часа батерия, USB‑C зареждане, multipoint връзка и мек калъф.',299,349,'🎧',28,true],
            ['Аудио','CinemaBar 3.1','CinemaBar','Саундбар за домашно кино.','3.1 канален саундбар с безжичен субуфер, HDMI ARC и Bluetooth.',699,799,'🔊',11,false],
            ['Домакинска техника','CleanBot S7 Robot Vacuum','CleanBot','Робот прахосмукачка с мокро почистване.','LiDAR навигация, приложение, зони за почистване и автоматично връщане към докинг станция.',649,749,'🤖',18,true],
            ['Домакинска техника','BrewMaster Compact','BrewMaster','Компактна автоматична кафемашина.','15 bar налягане, мелачка, капучинатор и лесно почистване.',549,649,'☕',14,false],
        ];

        foreach ($products as [$category, $name, $brand, $short, $desc, $price, $old, $image, $stock, $featured]) {
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'category_id' => $categories[$category]->id,
                'name' => $name,
                'slug' => Str::slug($name),
                'brand' => $brand,
                'short_description' => $short,
                'description' => $desc,
                'price' => $price,
                'old_price' => $old,
                'image' => $image,
                'stock' => $stock,
                'is_featured' => $featured,
            ]);
        }
    }
}
