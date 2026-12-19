<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ShopSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            ['Laptops', 'fa-solid fa-laptop', 'laptop', 'Business-grade refurbished laptops from Dell, HP, Lenovo and Apple.'],
            ['Desktops & Workstations', 'fa-solid fa-desktop', 'desktop', 'Small form factor and tower PCs and workstations for office and lab use.'],
            ['Monitors', 'fa-solid fa-display', 'monitor', 'Full HD and 4K office monitors with IPS panels.'],
            ['Servers & Storage', 'fa-solid fa-server', 'server', 'Rack servers and storage systems, priced per configuration.'],
            ['Networking', 'fa-solid fa-network-wired', 'router', 'Switches, routers and wireless access points.'],
            ['Hard Drives & SSDs', 'fa-solid fa-hard-drive', 'drive', 'Internal SSDs, NVMe and hard drives.'],
            ['Accessories', 'fa-solid fa-keyboard', 'keyboard', 'Docking stations, keyboards, webcams and chargers.'],
            ['Mobile & Tablets', 'fa-solid fa-mobile-screen', 'phone', 'Refurbished smartphones and tablets.'],
            ['Printers', 'fa-solid fa-print', 'printer', 'Laser and ink-tank printers for office and home.'],
            ['Software & Licences', 'fa-solid fa-key', 'lock', 'Data erasure, operating system and security licences.'],
        ];
        $catIds = [];
        foreach ($cats as $i => $c) {
            $cat = ProductCategory::updateOrCreate(['slug' => Str::slug($c[0])], [
                'name' => $c[0], 'icon' => $c[1], 'art_kind' => $c[2], 'description' => $c[3], 'sort' => $i + 1,
            ]);
            $catIds[Str::slug($c[0])] = $cat->id;
        }

        // [category, name, brand, condition, price, sale, stock, short, specs, featured, special]
        $rows = [
            ['laptops', 'Dell Latitude 7490 14" Business Laptop', 'Dell', 'Refurbished', 5499, 4799, 14, 'Slim 14" Full HD business laptop with a 8th-gen Core i5, 8GB RAM and a fast SSD.', ['Processor' => 'Intel Core i5-8350U', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'Display' => '14" Full HD', 'OS' => 'Windows 11 Pro'], true, true],
            ['laptops', 'HP EliteBook 840 G5 14" Laptop', 'HP', 'Refurbished', 5999, null, 10, 'Metal-body EliteBook with a backlit keyboard, fingerprint reader and long battery life.', ['Processor' => 'Intel Core i5-8350U', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'Display' => '14" Full HD', 'OS' => 'Windows 11 Pro'], true, false],
            ['laptops', 'Lenovo ThinkPad T480 14" Laptop', 'Lenovo', 'Refurbished', 5799, null, 12, 'The classic ThinkPad: legendary keyboard, hot-swappable battery design and strong connectivity.', ['Processor' => 'Intel Core i5-8250U', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'Display' => '14" Full HD', 'OS' => 'Windows 11 Pro'], true, false],
            ['laptops', 'Lenovo ThinkPad X1 Carbon Gen 7', 'Lenovo', 'Refurbished', 8999, 8299, 6, 'Ultralight carbon-fibre ultrabook for mobile professionals.', ['Processor' => 'Intel Core i7-8565U', 'Memory' => '16GB LPDDR3', 'Storage' => '512GB NVMe SSD', 'Display' => '14" Full HD', 'OS' => 'Windows 11 Pro'], false, true],
            ['laptops', 'Dell Latitude 5400 14" Laptop', 'Dell', 'Refurbished', 6299, null, 9, 'Reliable everyday business laptop with HDMI, USB-C and an optional SIM slot.', ['Processor' => 'Intel Core i5-8365U', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'Display' => '14" Full HD', 'OS' => 'Windows 11 Pro'], false, false],
            ['laptops', 'HP ProBook 450 G6 15.6" Laptop', 'HP', 'Refurbished', 5199, null, 11, 'Full-size 15.6" laptop with a numeric keypad, ideal for data capture and admin work.', ['Processor' => 'Intel Core i5-8265U', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'Display' => '15.6" Full HD', 'OS' => 'Windows 11 Pro'], false, false],
            ['laptops', 'Apple MacBook Air 13" (2017)', 'Apple', 'Refurbished', 6499, null, 5, 'Lightweight macOS laptop with all-day battery for students and creatives.', ['Processor' => 'Intel Core i5 1.8GHz', 'Memory' => '8GB', 'Storage' => '128GB SSD', 'Display' => '13.3"', 'OS' => 'macOS'], false, false],
            ['laptops', 'Dell Latitude 3410 14" Laptop (Bulk Pack of 10)', 'Dell', 'Refurbished', null, null, 3, 'Classroom and branch roll-out pack. Request a quote with your configuration and delivery location.', ['Quantity' => '10 units', 'Processor' => 'Intel Core i5 10th Gen', 'Memory' => '8GB', 'Storage' => '256GB SSD'], false, false],

            ['desktops-workstations', 'HP EliteDesk 800 G3 SFF Desktop', 'HP', 'Refurbished', 3799, 3299, 20, 'Compact small-form-factor desktop for offices, tills and reception.', ['Processor' => 'Intel Core i5-7500', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'OS' => 'Windows 11 Pro'], true, true],
            ['desktops-workstations', 'Dell OptiPlex 7050 Mini Tower', 'Dell', 'Refurbished', 3999, null, 15, 'Expandable mini tower with room for extra drives and graphics.', ['Processor' => 'Intel Core i5-7500', 'Memory' => '8GB DDR4', 'Storage' => '256GB SSD', 'OS' => 'Windows 11 Pro'], false, false],
            ['desktops-workstations', 'Lenovo ThinkCentre M720q Tiny', 'Lenovo', 'Refurbished', 3999, null, 18, 'Ultra-compact PC that mounts behind a monitor. Quiet, efficient and VESA-ready.', ['Processor' => 'Intel Core i5-8400T', 'Memory' => '8GB DDR4', 'Storage' => '256GB NVMe SSD', 'OS' => 'Windows 11 Pro'], true, false],
            ['desktops-workstations', 'HP Z240 Tower Workstation', 'HP', 'Refurbished', 6999, null, 4, 'Workstation-class performance for CAD, design and virtualisation.', ['Processor' => 'Intel Xeon E3-1245 v5', 'Memory' => '16GB DDR4 ECC', 'Storage' => '512GB SSD', 'OS' => 'Windows 11 Pro'], false, false],

            ['monitors', 'Dell P2419H 24" Full HD IPS Monitor', 'Dell', 'Refurbished', 1599, 1399, 30, 'Thin-bezel IPS monitor with height, tilt, swivel and pivot adjustment.', ['Size' => '24"', 'Resolution' => '1920 x 1080', 'Panel' => 'IPS', 'Ports' => 'HDMI, DisplayPort, VGA, USB hub'], true, true],
            ['monitors', 'HP EliteDisplay E243 24" Monitor', 'HP', 'Refurbished', 1499, null, 25, 'Business-class IPS display with a fully adjustable stand.', ['Size' => '23.8"', 'Resolution' => '1920 x 1080', 'Panel' => 'IPS', 'Ports' => 'HDMI, DisplayPort, VGA'], false, false],
            ['monitors', 'Dell UltraSharp U2718Q 27" 4K Monitor', 'Dell', 'Refurbished', 3999, null, 7, 'Colour-accurate 4K IPS panel for design, finance and multitasking.', ['Size' => '27"', 'Resolution' => '3840 x 2160', 'Panel' => 'IPS', 'Ports' => 'HDMI, DisplayPort, USB hub'], false, false],
            ['monitors', 'Lenovo ThinkVision T24i 24" Monitor', 'Lenovo', 'Refurbished', 1399, null, 22, 'Reliable 24" office monitor with a small footprint.', ['Size' => '23.8"', 'Resolution' => '1920 x 1080', 'Panel' => 'IPS', 'Ports' => 'HDMI, DisplayPort, VGA'], false, false],

            ['servers-storage', 'Dell PowerEdge R630 1U Rack Server', 'Dell', 'Refurbished', null, null, 6, 'Dual-socket 1U server, configurable with CPU, RAM and drive bays to your needs.', ['Form factor' => '1U rack', 'Processors' => 'Up to 2 x Xeon E5-2600 v4', 'Memory' => 'Configurable up to 768GB', 'Storage' => '8 x 2.5" bays'], true, false],
            ['servers-storage', 'HPE ProLiant DL380 Gen9 2U Server', 'HP', 'Refurbished', 14999, null, 5, 'The workhorse 2U server for virtualisation and databases.', ['Form factor' => '2U rack', 'Processor' => '2 x Xeon E5-2650 v4', 'Memory' => '64GB DDR4', 'Storage' => '8 x 2.5" bays', 'RAID' => 'Smart Array'], true, false],
            ['servers-storage', 'Dell PowerEdge R730 2U Rack Server', 'Dell', 'Refurbished', null, null, 4, 'Expandable 2U server with GPU and high drive-count options.', ['Form factor' => '2U rack', 'Processors' => 'Up to 2 x Xeon E5-2600 v4', 'Memory' => 'Configurable', 'Storage' => 'Up to 16 x 2.5" bays'], false, false],
            ['servers-storage', 'Synology DiskStation DS920+ 4-Bay NAS', 'Synology', 'New', null, null, 3, 'Compact 4-bay NAS for backups, file sharing and surveillance. Diskless; price depends on drive selection.', ['Bays' => '4 x 3.5"/2.5"', 'Processor' => 'Intel Celeron J4125', 'Memory' => '4GB DDR4', 'Network' => '2 x 1GbE'], false, false],

            ['networking', 'Cisco Catalyst 2960-X 24-Port Gigabit Switch', 'Cisco', 'Refurbished', 3499, null, 12, 'Managed layer-2 gigabit switch with 4 x SFP uplinks.', ['Ports' => '24 x 1GbE + 4 x SFP', 'Layer' => 'Layer 2 managed', 'Mounting' => '1U rack'], true, false],
            ['networking', 'Ubiquiti UniFi U6 Lite Wi-Fi 6 Access Point', 'Ubiquiti', 'New', 2199, 1999, 20, 'Ceiling-mount Wi-Fi 6 access point managed by the UniFi controller.', ['Standard' => 'Wi-Fi 6 (802.11ax)', 'Speed' => 'Up to 1.5Gbps', 'Power' => 'PoE (802.3af)'], false, true],
            ['networking', 'TP-Link TL-SG1024D 24-Port Gigabit Switch', 'TP-Link', 'New', 1199, null, 16, 'Plug-and-play unmanaged gigabit switch for offices and labs.', ['Ports' => '24 x 1GbE', 'Type' => 'Unmanaged', 'Mounting' => 'Rackmount'], false, false],
            ['networking', 'MikroTik hAP ax2 Wi-Fi 6 Router', 'MikroTik', 'New', 2299, null, 10, 'Dual-band Wi-Fi 6 router with RouterOS for advanced configurations.', ['Standard' => 'Wi-Fi 6', 'Ports' => '5 x 1GbE', 'OS' => 'RouterOS v7'], false, false],
            ['networking', 'Cisco ISR 1921 Integrated Services Router', 'Cisco', 'Refurbished', null, null, 4, 'Branch-office router with dual gigabit WAN. Price on request by licence level.', ['Ports' => '2 x GbE', 'Type' => 'Branch router'], false, false],

            ['hard-drives-ssds', 'Samsung 870 EVO 500GB 2.5" SATA SSD', 'Samsung', 'New', 1099, 949, 40, 'The dependable SATA SSD upgrade that breathes new life into older laptops and desktops.', ['Capacity' => '500GB', 'Interface' => 'SATA III', 'Read speed' => 'Up to 560MB/s'], true, true],
            ['hard-drives-ssds', 'Crucial MX500 1TB 2.5" SATA SSD', 'Crucial', 'New', 1799, null, 28, 'Fast, efficient 1TB SATA SSD with hardware encryption support.', ['Capacity' => '1TB', 'Interface' => 'SATA III', 'Read speed' => 'Up to 560MB/s'], false, false],
            ['hard-drives-ssds', 'Kingston NV2 1TB M.2 NVMe SSD', 'Kingston', 'New', 1399, null, 26, 'PCIe 4.0 NVMe SSD for fast boot and load times.', ['Capacity' => '1TB', 'Interface' => 'M.2 PCIe 4.0 x4', 'Read speed' => 'Up to 3500MB/s'], false, false],
            ['hard-drives-ssds', 'WD Blue 1TB 3.5" SATA Hard Drive', 'Western Digital', 'New', 899, null, 35, 'Everyday desktop storage with 7200rpm class performance.', ['Capacity' => '1TB', 'Interface' => 'SATA III', 'Form factor' => '3.5"'], false, false],
            ['hard-drives-ssds', 'Seagate Barracuda 2TB 3.5" SATA Hard Drive', 'Seagate', 'New', 1199, null, 30, 'High-capacity desktop hard drive for archives and media.', ['Capacity' => '2TB', 'Interface' => 'SATA III', 'Form factor' => '3.5"'], false, false],

            ['accessories', 'Dell WD19 USB-C Docking Station', 'Dell', 'Refurbished', 2299, 1999, 15, 'One-cable docking for Latitude and other USB-C laptops: dual displays, Ethernet and USB.', ['Connection' => 'USB-C', 'Video' => 'HDMI + 2 x DisplayPort', 'Power' => '130W'], true, true],
            ['accessories', 'Lenovo ThinkPad USB-C Dock Gen 2', 'Lenovo', 'Refurbished', 1999, null, 9, 'Docking station with dual 4K video output and gigabit Ethernet.', ['Connection' => 'USB-C', 'Video' => 'HDMI + 2 x DisplayPort', 'Ethernet' => 'Gigabit'], false, false],
            ['accessories', 'Logitech MK270 Wireless Keyboard & Mouse Combo', 'Logitech', 'New', 499, null, 50, 'Reliable wireless desktop set with a long battery life.', ['Connection' => '2.4GHz USB receiver', 'Layout' => 'Full size'], false, false],
            ['accessories', 'Logitech C920 HD Pro Webcam', 'Logitech', 'New', 1299, null, 18, 'Full HD 1080p webcam with dual microphones for video meetings.', ['Resolution' => '1080p', 'Connection' => 'USB'], false, false],
            ['accessories', 'Universal 65W USB-C Laptop Charger', 'Generic', 'New', 399, null, 60, 'Compact USB-C charger for modern laptops and phones.', ['Output' => '65W', 'Connector' => 'USB-C'], false, false],

            ['mobile-tablets', 'Apple iPhone 11 128GB (Refurbished)', 'Apple', 'Refurbished', 6499, 5999, 8, 'Tested iPhone 11 with a fresh battery and a clean, data-free history.', ['Storage' => '128GB', 'Display' => '6.1" Liquid Retina', 'Camera' => 'Dual 12MP'], false, true],
            ['mobile-tablets', 'Apple iPad 9th Generation 64GB Wi-Fi', 'Apple', 'Refurbished', 5499, null, 6, 'Versatile 10.2" iPad for classrooms, field work and point-of-sale.', ['Storage' => '64GB', 'Display' => '10.2" Retina', 'Connectivity' => 'Wi-Fi'], false, false],
            ['mobile-tablets', 'Samsung Galaxy Tab A8 10.5" 32GB', 'Samsung', 'New', 3299, null, 10, 'Affordable Android tablet for training rooms and everyday use.', ['Storage' => '32GB', 'Display' => '10.5"', 'Connectivity' => 'Wi-Fi'], false, false],
            ['mobile-tablets', 'Samsung Galaxy S21 128GB (Refurbished)', 'Samsung', 'Refurbished', 5999, null, 5, 'Flagship Android phone, tested and graded.', ['Storage' => '128GB', 'Display' => '6.2" AMOLED 120Hz', 'Camera' => 'Triple 64MP'], false, false],

            ['printers', 'HP LaserJet Pro M404dn Mono Laser Printer', 'HP', 'New', 3999, 3599, 8, 'Fast duplex mono laser printer with Ethernet for small and medium offices.', ['Type' => 'Mono laser', 'Speed' => '38ppm', 'Connectivity' => 'Ethernet, USB'], false, true],
            ['printers', 'Brother HL-L2350DW Wireless Mono Laser Printer', 'Brother', 'New', 2299, null, 12, 'Compact wireless mono laser with automatic duplex printing.', ['Type' => 'Mono laser', 'Speed' => '30ppm', 'Connectivity' => 'Wi-Fi, USB'], false, false],
            ['printers', 'Epson EcoTank L3250 Wi-Fi Ink Tank Printer', 'Epson', 'New', 3799, null, 9, 'All-in-one printer with refillable ink tanks for very low running costs.', ['Type' => 'Colour ink tank', 'Functions' => 'Print, scan, copy', 'Connectivity' => 'Wi-Fi, USB'], false, false],
            ['printers', 'HP LaserJet Enterprise M507dn', 'HP', 'Refurbished', null, null, 3, 'Workgroup-class mono laser for heavy volumes. Price on request.', ['Type' => 'Mono laser', 'Speed' => '43ppm', 'Connectivity' => 'Ethernet, USB'], false, false],

            ['software-licences', 'Blancco Drive Eraser Licence', 'Blancco', 'Licence', null, null, 99, 'Certified drive erasure software licence. Pricing depends on the number of erasures or seats.', ['Standard' => 'NIST 800-88', 'Reports' => 'Tamper-proof erasure certificates'], true, false],
            ['software-licences', 'Windows 11 Pro Licence', 'Microsoft', 'Licence', null, null, 99, 'Genuine Windows 11 Pro licences for new and refurbished fleets. Volume pricing on request.', ['Edition' => 'Pro', 'Delivery' => 'Digital'], false, false],
            ['software-licences', 'ESET Endpoint Protection Licence', 'ESET', 'Licence', null, null, 99, 'Business endpoint security licences. Price per seat, per year, quoted on request.', ['Type' => 'Endpoint security', 'Term' => '1 year'], false, false],
        ];

        foreach ($rows as $n => $r) {
            [$cat, $name, $brand, $cond, $price, $sale, $stock, $short, $specs, $feat, $special] = $r;
            $slug = Str::slug($name);
            Product::updateOrCreate(['slug' => $slug], [
                'product_category_id' => $catIds[$cat],
                'name' => $name,
                'sku' => 'ISP-'.str_pad((string) ($n + 1), 4, '0', STR_PAD_LEFT),
                'brand' => $brand,
                'condition' => $cond,
                'price' => $price,
                'sale_price' => $sale,
                'stock_qty' => $stock,
                'short' => $short,
                'description' => '<p>'.$short.'</p><p>'.($cond === 'Refurbished'
                    ? 'This unit has been diagnosed, tested and data-sanitised by ISP Technologies SA before sale. Condition grade, warranty and any included accessories are confirmed on your quotation or invoice.'
                    : ($cond === 'Licence'
                        ? 'Licences are supplied digitally. Contact us with your quantity and we will send a tailored quote.'
                        : 'Supplied new with the manufacturer’s warranty. Contact us for volume pricing and delivery options.')).'</p>',
                'specs' => $specs,
                'is_featured' => $feat,
                'is_special' => $special,
                'meta_title' => $name.' | ISP Technologies SA',
                'meta_description' => $short,
            ]);
        }
    }
}
