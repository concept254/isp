<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Brand;
use App\Models\NewsCategory;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * One-time, idempotent import of the Mozambique (isptech.africa) shop content.
 * Run with: php artisan db:seed --class=MozambiqueSeeder
 * Safe to repeat: it only creates or updates the rows it owns (matched by slug / city / key)
 * and never touches slides, existing products, pages or settings you have edited.
 *
 * IMPORTANT: prices are the MT prices shown on isptech.africa; stock counts marked "Only N left"
 * are copied, "In stock" items get a placeholder of 5, sold-out items 0. Confirm with the client.
 */
class MozambiqueSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->branch();
        $this->brand();
        $this->products();
        $this->news();
        $this->pages();
    }

    private function settings(): void
    {
        // Indicative only; edit under Settings in the admin.
        Setting::firstOrCreate(['key' => 'mzn_per_zar'], ['value' => '3.5']);
    }

    private function branch(): void
    {
        $b = Branch::firstOrNew(['city' => 'Maputo']);
        if (! $b->exists) {
            $b->name = 'ISP Technologies Maputo';
            $b->type = 'Shop';
            $b->country = 'Mozambique';
            $b->sort = 10;
            $b->is_active = true;
        }
        $b->address = 'Av. Samora Machel Nr 160, Baixa, Maputo';
        $b->phone = '+258 85 648 6105';
        $b->email = 'info@isptech.africa';
        $b->whatsapp = '258856486105';
        $b->map_query = 'Av. Samora Machel 160, Baixa, Maputo, Mozambique';
        $b->save();
    }

    private function brand(): void
    {
        Brand::updateOrCreate(['slug' => 'quantum'], [
            'name' => 'Quantum',
            'tagline' => 'Built here, to work here',
            'story' => '<p>Quantum is the ISP Technologies house brand: practical equipment that is assembled and tested in Maputo and sold with local warranty and support.</p>'
                .'<p>Because it is prepared close to where it is used, every Quantum item is checked by our own team before it reaches you, and if something needs attention you deal with the people who built it.</p>'
                .'<p>Browse the current Quantum range below, or WhatsApp us to ask about quantities and special requirements for your office, school or business.</p>',
            'is_own' => true, 'is_active' => true, 'sort' => 1,
            'meta_title' => 'Quantum | The ISP Technologies house brand',
            'meta_description' => 'Quantum is the ISP Technologies house brand: equipment prepared and tested in Maputo, with local warranty and support.',
        ]);
    }

    private function products(): void
    {
        $cats = [
            ['Components', 'fa-solid fa-microchip', 'chip', 'Internal components and upgrade parts.', 20],
            ['Toners & Cartridges', 'fa-solid fa-fill-drip', 'printer', 'Compatible toners and cartridges for popular office printers.', 21],
            ['Office Equipment', 'fa-solid fa-briefcase', 'box', 'Lockers, laminators, binders and other office essentials.', 22],
        ];
        foreach ($cats as [$n, $icon, $art, $d, $s]) {
            ProductCategory::updateOrCreate(['slug' => Str::slug($n)], ['name' => $n, 'icon' => $icon, 'art_kind' => $art, 'description' => $d, 'sort' => $s]);
        }
        $ids = ProductCategory::pluck('id', 'slug');

        // [category slug, name, brand, condition, original MT, special MT, stock, short, specs, active]
        $n = 'New'; $s = 'Semi-new';
        $rows = [
            ['office-equipment', 'Quantum Locker, 5 Compartments (Model W053)', 'Quantum', $n, 13000, 11000, 5, 'Five-compartment storage locker for offices, schools and shops.', ['Model' => 'W053', 'Compartments' => '5'], true, true],
            ['office-equipment', 'Quantum Shoulder & Neck Massager', 'Quantum', $n, 10500, 9500, 1, 'Shoulder and neck massager from the Quantum range.', [], true, false],
            ['office-equipment', 'Quantum Massage Pad', 'Quantum', $n, 16000, 14999, 1, 'Massage pad from the Quantum range.', [], false, false],
            ['printers', 'Epson EcoTank L3250 Wi-Fi Printer, Scanner & Copier', 'Epson', $n, 17000, 15000, 2, 'Wi-Fi ink-tank multifunction printer that prints, scans and copies.', ['Functions' => 'Print, scan, copy', 'Connectivity' => 'Wi-Fi'], true, true],
            ['printers', 'Samsung Xpress M2825DW Laser Printer', 'Samsung', $s, 9000, 8500, 5, 'Compact wireless laser printer for the office.', [], true, false],
            ['printers', 'HP Color LaserJet CM4540 Multifunction Printer', 'HP', $s, 89000, 79999, 5, 'High-volume colour laser multifunction with a touchscreen.', ['Speed' => '40 to 45 ppm', 'Duty cycle' => 'Up to 175,000 pages per month', 'Control' => 'Touchscreen'], false, false],
            ['printers', 'Brother MFC-8510DN Mono Laser Multifunction', 'Brother', $s, 21000, 17999, 2, 'Print, copy, scan and fax with automatic duplex and network connection.', ['Functions' => 'Print, copy, scan, fax', 'Duplex' => 'Automatic', 'Connectivity' => 'Ethernet', 'Document feeder' => '35 sheets'], false, false],
            ['desktops-workstations', 'Dell Desktop (Semi-new)', 'Dell', $s, 16000, 15000, 2, 'Semi-new Dell desktop for office use.', ['Processor' => 'Intel Core i5, 6th generation', 'Memory' => '4GB', 'Storage' => '500GB'], true, true],
            ['desktops-workstations', 'HP ProDesk 600 G3 Desktop', 'HP', $s, 22000, 20000, 5, 'Business desktop with a fast SSD.', ['Processor' => 'Intel Core i5, 6th generation', 'Memory' => '8GB', 'Storage' => '512GB SSD'], true, false],
            ['desktops-workstations', 'Mecer Mini PC', 'Mecer', $n, 1800, 1500, 5, 'Compact desktop for office, education and home. (Price to be confirmed.)', [], false, false, false],
            ['laptops', 'Dell Latitude E6230 Laptop', 'Dell', $s, 16000, 14500, 5, 'Semi-new business laptop.', ['Processor' => 'Intel Core i7', 'Memory' => '4GB', 'Storage' => '500GB HDD', 'Software' => 'Windows 11'], false, false],
            ['laptops', 'Dell Latitude E6320 Laptop', 'Dell', $s, 14500, 13500, 5, 'Semi-new business laptop.', ['Processor' => 'Intel Core i5', 'Memory' => '4GB', 'Storage' => '500GB', 'Software' => 'Windows 10'], false, false],
            ['laptops', 'Huawei MateBook 14 Notebook', 'Huawei', $s, 31900, 27500, 0, 'Slim 14" notebook with an SSD.', ['Processor' => 'Intel Core i5, 11th generation', 'Memory' => '16GB', 'Storage' => '512GB SSD', 'Software' => 'Windows 10 Pro'], false, false],
            ['office-equipment', 'Office Combo: Printer, Laminator, Binder & Laptop', null, null, 45000, 39500, 5, 'Complete office starter bundle.', ['Printer' => 'Canon 1133IF', 'Binder' => 'Included', 'Laptop' => 'Dell, Intel Core i7', 'Laminator' => 'YT320'], false, false],
            ['office-equipment', 'Barcode Scanner, Thermal Printer, Cash Safe & Cash Drawer Bundle', null, null, 23000, 22500, 5, 'Point-of-sale starter bundle for shops.', ['Includes' => 'Barcode scanner, thermal printer, safe and cash drawer'], false, false],
            ['accessories', 'USB-C to HDMI 6-in-1 Adapter', null, $n, 1100, 1000, 5, 'USB-C hub with six connections.', ['Connections' => '6'], false, false],
            ['accessories', 'Video Capture Card for HD TV', null, $n, 1100, 1000, 5, 'Captures video from external devices to a PC.', [], false, false],
            ['accessories', 'VGA Audio Adapter', null, $n, 1100, 1000, 5, 'Audio pass-through for HDMI screens.', [], false, false],
        ];
        // toners: [name, brand, original, special]
        $toners = [
            ['Toner TK-1140 (compatible)', null, 2000, 1900], ['Toner TK-130 (compatible)', null, 2000, 1900],
            ['Toner CE505X (compatible)', null, 2500, 2300], ['Toner 505X', null, 2500, 2200],
            ['Toner Canon T03 (compatible)', 'Canon', 7500, 5500], ['Toner Canon EXV50 (compatible)', 'Canon', 7500, 5999],
            ['Toner 83A (compatible)', null, 1799, 1499], ['Toner 79A (compatible)', null, 1799, 1499],
            ['Toner CF411A (compatible)', 'HP', 1499, 999], ['Toner 226A / 052A (compatible)', null, 1499, 999],
            ['Toner CF400A (compatible)', 'HP', 1499, 999],
        ];
        foreach ($toners as [$name, $brand, $p, $sp]) {
            $rows[] = ['toners-cartridges', $name, $brand, $n, $p, $sp, 5, 'Compatible toner cartridge.', [], false, false];
        }

        foreach ($rows as $r) {
            [$cat, $name, $brand, $cond, $price, $sale, $stock, $short, $specs, $feat, $special] = $r;
            $active = $r[11] ?? true;
            Product::updateOrCreate(['slug' => Str::slug($name)], [
                'product_category_id' => $ids[$cat] ?? null,
                'name' => $name, 'brand' => $brand, 'condition' => $cond ?: 'New',
                'region' => 'mz', 'currency' => 'MZN',
                'price' => $price, 'sale_price' => $sale, 'stock_qty' => $stock,
                'short' => $short, 'description' => '<p>'.e($short).'</p><p>Delivery available nationwide in Mozambique. Contact our Maputo shop on WhatsApp for availability and setup.</p>',
                'specs' => $specs ?: null,
                'is_featured' => $feat, 'is_special' => $special, 'is_active' => $active,
            ]);
        }
    }

    private function news(): void
    {
        foreach ([['Buying guides', 'fa-solid fa-cart-shopping'], ['Maintenance & Support', 'fa-solid fa-screwdriver-wrench']] as $i => [$name, $icon]) {
            NewsCategory::updateOrCreate(['slug' => Str::slug($name)], ['name' => $name, 'icon' => $icon, 'sort' => 20 + $i]);
        }
    }

    private function pages(): void
    {
        // Drafts: unpublished until the client approves the wording.
        Page::updateOrCreate(['slug' => 'terms-mozambique'], [
            'title' => 'Terms & Conditions (Mozambique)', 'is_published' => false, 'show_in_footer' => false, 'sort' => 40,
            'intro' => 'Terms that apply to orders placed with our Maputo shop.',
            'content' => '<h2>Ordering and payment</h2><p>Orders must be paid in full before dispatch. Cash on delivery is not available. If you choose bank transfer, we hold the stock for 48 hours while we wait for your payment.</p>'
                .'<h2>Returns and refunds</h2><p>You may request a return within 7 business days. Approved refunds are paid within 15 business days.</p>'
                .'<h2>Contact</h2><p>info@isptech.africa or WhatsApp +258 85 648 6105.</p>',
        ]);
        Page::updateOrCreate(['slug' => 'returns-warranty-mozambique'], [
            'title' => 'Returns & Warranty (Mozambique)', 'is_published' => false, 'show_in_footer' => false, 'sort' => 41,
            'intro' => 'How returns and warranty work for items bought from our Maputo shop.',
            'content' => '<h2>Warranty</h2><p>Eligible products carry a 3-month warranty.</p>'
                .'<h2>Dead on arrival</h2><p>Report an item that is dead on arrival within 48 hours.</p>'
                .'<h2>Faults and wrong items</h2><p>Report faults or a wrong item within 7 days.</p>'
                .'<h2>How to claim</h2><p>Email info@isptech.africa with your order reference.</p>',
        ]);
    }
}
