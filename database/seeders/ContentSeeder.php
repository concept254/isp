<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Client;
use App\Models\Faq;
use App\Models\GalleryItem;
use App\Models\Setting;
use App\Models\Slide;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        // ---- Settings (only fills keys that are not yet stored) ----
        foreach (\App\Support\Site::defaults() as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }

        // ---- Hero slides ----
        Slide::where('type', 'home')->delete();
        $slides = [
            ['IT Asset Management', 'Forward Thinking IT Asset Management', 'End-to-end management of your retired and surplus technology: secure collection, data erasure, decommissioning, remarketing and reporting, handled by one accountable partner.', 'fa-solid fa-layer-group', 'art:chip', 'Explore Services', '/services', 'Get a Free Quote', '/contact'],
            ['Secure Data Erasure', 'Wipe it right. Prove it every time.', 'Certified hard drive erasure with Blancco software to the NIST 800-88 standard, with a per-device erasure report to support your POPIA obligations.', 'fa-solid fa-shield-halved', 'art:shield', 'HDD Data Erasure', '/services/hdd-data-erasure', 'Request Erasure', '/contact?subject=Data+erasure'],
            ['IT Remarketing', 'Turn retired IT into returns', 'We remarket ex-lease and retired equipment to local and international buyers and remit the proceeds, offsetting your collection and processing costs.', 'fa-solid fa-arrows-rotate', 'art:recycle', 'How Remarketing Works', '/services/it-remarketing', 'Sell Your IT Assets', '/contact?subject=Remarketing'],
            ['Tech Store', 'Quality refurbished technology', 'Laptops, desktops, monitors, servers, networking and storage: tested, data-wiped and ready for business. Shop online or request a price on any item.', 'fa-solid fa-store', 'art:laptop', 'Shop Products', '/products', 'View Specials', '/specials'],
            ['Collections & Logistics', 'Nationwide collection, usually within 48 hours', 'A dedicated logistics team collects from your site anywhere in South Africa, with drop-off facilities in Maputo, Mozambique and a partner network beyond.', 'fa-solid fa-truck-fast', 'art:truck', 'Secure Logistics', '/services/secure-logistics-collections', 'Book a Collection', '/contact?subject=Collection'],
            ['IT Decommissioning', 'Every asset diagnosed, graded and reported', 'Automated diagnostics capture specification, physical condition and test results for each asset, delivered in a clear report through our online portal.', 'fa-solid fa-screwdriver-wrench', 'art:server', 'IT Decommissioning', '/services/it-decommissioning', 'Talk to an Expert', '/contact'],
            ['Skills Development', 'ICT skills that move careers forward', 'Our Skills Development Program equips learners and workforces with practical, job-ready ICT skills, with training that fits your organisation.', 'fa-solid fa-graduation-cap', 'art:cap', 'Skills Programme', '/services/skills-development-program', 'Enquire Now', '/contact?subject=Skills+Development'],
            ['Support & Asset Tracking', 'Track every asset with ARMS', 'The Asset Recovery Management System gives you a web-based window into the status of every asset, plus a support desk for registered clients.', 'fa-solid fa-location-crosshairs', 'art:chart', 'Asset Tracking', '/services/asset-tracking-arms', 'Client Support', '/support'],
        ];
        foreach ($slides as $i => $s) {
            Slide::create([
                'type' => 'home', 'badge' => $s[0], 'title' => $s[1], 'subtitle' => $s[2], 'icon' => $s[3], 'image' => $s[4],
                'cta1_label' => $s[5], 'cta1_url' => $s[6], 'cta2_label' => $s[7], 'cta2_url' => $s[8], 'sort' => $i + 1,
            ]);
        }

        // ---- Team (departments; replace with named staff in admin) ----
        TeamMember::query()->delete();
        $team = [
            ['Executive Management', 'Strategy & Client Partnerships', 'Sets the direction of the business and works directly with enterprise and public-sector clients on large-scale asset programmes.', 'fa-solid fa-chess-king'],
            ['Operations & Project Management', 'Dedicated Project Managers', 'Every client has a dedicated project manager who plans the collection, tracks each asset through processing and reports on the outcome.', 'fa-solid fa-diagram-project'],
            ['Logistics & Collections', 'Logistics Manager and Drivers', 'Coordinates nationwide collections, secure transit, and drop-offs at our Johannesburg facility and Maputo, Mozambique.', 'fa-solid fa-truck-fast'],
            ['Data Security & Erasure', 'Certified Erasure Technicians', 'Run Blancco erasure to NIST 800-88 and issue the per-device erasure reports that clients rely on for compliance.', 'fa-solid fa-user-shield'],
            ['Technical & Refurbishment', 'Diagnostics and Repair Engineers', 'Test, grade, repair and upgrade equipment so that as much as possible is reused instead of recycled.', 'fa-solid fa-microchip'],
            ['Sales & Remarketing', 'Remarketing and Store Team', 'Find the best home for every asset locally and internationally, and look after our online tech store customers.', 'fa-solid fa-handshake'],
            ['Client Support', 'Support Desk', 'Responds to tickets, quotes and portal queries from registered clients, with priority handling for account holders.', 'fa-solid fa-headset'],
            ['Training & Development', 'Skills Development Facilitators', 'Deliver our ICT Skills Development Program to learners and corporate teams.', 'fa-solid fa-chalkboard-user'],
        ];
        foreach ($team as $i => $t) {
            TeamMember::create(['name' => $t[0], 'role' => $t[1], 'bio' => $t[2], 'icon' => $t[3], 'sort' => $i + 1]);
        }

        // ---- Clients ----
        Client::query()->delete();
        foreach (['Liberty', 'City of Cape Town', 'JD Group', 'ewasa', 'City of Johannesburg'] as $i => $name) {
            Client::create(['name' => $name, 'sort' => $i + 1]);
        }

        // ---- Branches ----
        Branch::query()->delete();
        $branches = [
            ['Johannesburg Head Office & Processing Facility', 'Head Office', 'South Africa', 'Johannesburg', '25 Hulbert Rd, New Centre, Selby, Johannesburg, 2001', '+27 83 507 9750', 'ted@isptech.co.za', '27835079750', '25 Hulbert Rd, Selby, Johannesburg, South Africa', 'Our main processing facility handling the bulk of the 50,000+ assets we process each year. Walk-in drop-offs by appointment.', true],
            ['Maputo Drop-off Facility', 'Drop-off Facility', 'Mozambique', 'Maputo', 'Maputo, Mozambique (address confirmed on booking)', '+27 83 507 9750', 'ted@isptech.co.za', '27835079750', 'Maputo, Mozambique', 'Dedicated drop-off facility serving Mozambican organisations, with onward processing through our South African facility.', false],
            ['Cape Town Collections', 'Collection Point', 'South Africa', 'Cape Town', 'Collections from your site, Western Cape', '+27 83 507 9750', 'ted@isptech.co.za', '27835079750', 'Cape Town, South Africa', 'Nationwide collection service covering the Western Cape, including City of Cape Town clients.', false],
            ['Durban Collections', 'Collection Point', 'South Africa', 'Durban', 'Collections from your site, KwaZulu-Natal', '+27 83 507 9750', 'ted@isptech.co.za', '27835079750', 'Durban, South Africa', 'Collections and returns across KwaZulu-Natal through our logistics partners.', false],
            ['International Partner Network', 'Partner Network', 'Other Countries', 'Regional & International', 'Contact us to arrange cross-border collections', '+27 83 507 9750', 'ted@isptech.co.za', '27835079750', 'Africa', 'International requests are handled case by case through our partner network. Contact us with your location and volumes.', false],
        ];
        foreach ($branches as $i => $b) {
            Branch::create(['name' => $b[0], 'type' => $b[1], 'country' => $b[2], 'city' => $b[3], 'address' => $b[4], 'phone' => $b[5], 'email' => $b[6], 'whatsapp' => $b[7], 'map_query' => $b[8], 'notes' => $b[9], 'is_hq' => $b[10], 'sort' => $i + 1]);
        }

        // ---- FAQs ----
        Faq::query()->delete();
        $faqs = [
            ['General', 'What does ISP Technologies SA do?', 'We provide IT asset management and disposal services: secure collection, data erasure, decommissioning, asset valuation, remarketing and reporting. We also run an online store of quality refurbished technology and offer an ICT Skills Development Program.', true],
            ['General', 'Who do you work with?', 'Corporates, financial services, retailers, municipalities and other public-sector bodies. Our clients include Liberty, City of Cape Town, JD Group, City of Johannesburg and ewasa.', true],
            ['General', 'Where are you based and where do you operate?', 'Our head office and processing facility is at 25 Hulbert Rd, Selby, Johannesburg. We collect nationwide across South Africa, run a drop-off facility in Maputo, Mozambique, and handle international requests through our partner network.', false],
            ['Data Security', 'How do you erase data from hard drives?', 'We use Blancco erasure software, which overwrites drives to the NIST 800-88 standard. Each device receives an erasure report listing its serial number and the result, so you have an audit trail.', true],
            ['Data Security', 'Will I receive proof that my data was erased?', 'Yes. A tamper-evident erasure report is produced per drive and made available through our online portal. Drives that fail erasure are flagged and physically destroyed.', true],
            ['Data Security', 'Does this help with POPIA compliance?', 'POPIA requires responsible parties to destroy or de-identify personal information when it is no longer needed and to secure it. Verified erasure with a documented chain of custody is a practical way to evidence that obligation. We recommend confirming your specific requirements with your information officer.', false],
            ['Collections & Logistics', 'How quickly can you collect my equipment?', 'Collections are usually completed within 48 hours of your request, once we have confirmed the quote and the pickup details.', true],
            ['Collections & Logistics', 'Do I need to pack the equipment?', 'It is not required, but boxing or palletising before collection reduces the cost. If you prefer, our team can advise on packing before arrival.', false],
            ['Collections & Logistics', 'How is collection priced?', 'We price per job, not per asset, and the collection cost is offset against the value of the assets we receive for remarketing, so many clients find the logistics largely self-funding.', false],
            ['Remarketing & Valuations', 'What happens to the assets after collection?', 'Each asset is diagnosed and graded, then data-erased. Suitable equipment is remarketed locally or internationally. Parts that cannot be sold as a unit are harvested for reuse, and what remains goes to a certified recycler. Less than 1.5% of the assets we process end up as e-waste.', true],
            ['Remarketing & Valuations', 'Is there a charge for decommissioning and reporting?', 'Decommissioning and reporting are provided at no extra charge for all assets we receive. Reports are available through our online portal.', false],
            ['Remarketing & Valuations', 'Can you value assets for liquidations or buy-backs?', 'Yes. We provide independent IT asset valuations for liquidations, asset buy-backs and residual-risk exposure assessments.', false],
            ['Shop & Orders', 'Can I buy online if there is no payment gateway?', 'Yes. Add items to your cart and check out. Your order is sent to our team and a copy to your email, and we reply with an invoice and banking details. Online card payment is planned for the future.', true],
            ['Shop & Orders', 'What does "Request price" mean on a product?', 'Some items, such as servers and licences, are priced per configuration or volume. Click Request price (or message us on WhatsApp) and we will send a quote, usually within one business day.', false],
            ['Shop & Orders', 'Is your refurbished equipment tested?', 'Every device is diagnosed, tested and data-sanitised before it is offered for sale. Condition grades and warranty terms are confirmed on your quotation or invoice.', false],
            ['Support & Accounts', 'Why should I register an account?', 'Registered clients can log support tickets, follow replies, view order history and get priority handling. Registration is confirmed by email and then activated by our team.', true],
            ['Support & Accounts', 'I registered but cannot log in. Why?', 'Accounts need two things: you must click the verification link in your email, and our team must activate the account. We usually activate accounts within one business day. Contact us if you have been waiting longer.', false],
            ['Support & Accounts', 'How do I contact support?', 'Registered clients can open a ticket from their account. Everyone can call or WhatsApp +27 83 507 9750, email ted@isptech.co.za or use the contact form.', false],
        ];
        foreach ($faqs as $i => $f) {
            Faq::create(['category' => $f[0], 'question' => $f[1], 'answer' => $f[2], 'is_featured' => $f[3], 'sort' => $i + 1]);
        }

        // ---- Gallery ----
        GalleryItem::query()->delete();
        $gallery = [
            ['Receiving & Intake Bay', 'Every asset is received, counted and tagged against the collection manifest.', 'Operations', 'box'],
            ['Data Erasure Workstations', 'Blancco erasure running across racks of drives in parallel.', 'Data Security', 'drive'],
            ['Diagnostics & Grading', 'Automated diagnostics record specification and condition for each asset.', 'Operations', 'laptop'],
            ['Refurbished Laptop Stock', 'Business-grade laptops tested and ready for our tech store.', 'Products', 'laptop'],
            ['Secure Collections Fleet', 'Nationwide collections, usually within 48 hours of your request.', 'Logistics', 'truck'],
            ['Palletised Stock', 'Boxed and palletised equipment lowers collection costs.', 'Logistics', 'box'],
            ['Server Decommissioning', 'Enterprise servers removed, wiped and either remarketed or harvested.', 'Operations', 'server'],
            ['Network Equipment', 'Switches, routers and access points tested before resale.', 'Products', 'router'],
            ['Reporting & ARMS Portal', 'Asset status and reports delivered through the web-based ARMS portal.', 'Data Security', 'chart'],
            ['Responsible Recycling', 'What cannot be reused goes to a certified e-waste recycler.', 'Sustainability', 'recycle'],
            ['Skills Development Classroom', 'Practical, job-ready ICT training for learners and teams.', 'Training', 'cap'],
            ['Secure Storage Cage', 'Assets held in controlled-access storage until processing.', 'Data Security', 'lock'],
        ];
        foreach ($gallery as $i => $g) {
            GalleryItem::create(['title' => $g[0], 'caption' => $g[1], 'category' => $g[2], 'icon' => $g[3], 'sort' => $i + 1]);
        }
    }
}
