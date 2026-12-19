<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'title' => 'IT Remarketing', 'icon' => 'fa-solid fa-arrows-rotate', 'featured' => true,
                'short' => 'Recover value from retired and ex-lease IT assets by remarketing them to local and international buyers.',
                'body' => '<p>Retired technology still has value. Our remarketing service finds the best home for your retired and ex-lease equipment, selling to local and international customers and returning the proceeds to you.</p><p>Collection and processing costs are priced per job and offset against the value of the assets we receive, so the programme often funds itself. Equipment that cannot be sold as a unit is stripped for reusable parts before anything is recycled, so very little ends up as e-waste.</p><p>Every asset is diagnosed, graded and data-erased before sale, and you receive a report showing what we received and what each item achieved.</p>',
                'features' => ['Local and international buyer network', 'Returns remitted for assets received', 'Costs offset against asset value', 'Parts harvesting for non-saleable units', 'Full reporting per asset', 'Less than 1.5% of assets become e-waste'],
                'process' => [['Request', 'Tell us what you have and where it is.'], ['Quote & collect', 'We quote per job and collect, usually within 48 hours.'], ['Erase & grade', 'Data is erased and each asset diagnosed and graded.'], ['Remarket', 'Assets are sold locally or internationally.'], ['Report & remit', 'You receive reporting and the proceeds.']],
            ],
            [
                'title' => 'HDD Data Erasure', 'icon' => 'fa-solid fa-shield-halved', 'featured' => true,
                'short' => 'Certified hard drive erasure using Blancco software to the NIST 800-88 standard, with per-device reports.',
                'body' => '<p>Data left on retired drives is one of the biggest hidden risks in IT disposal. We erase drives using Blancco software, the industry-recognised tool, following the NIST 800-88 guidelines for media sanitisation.</p><p>Each drive receives a tamper-evident erasure report that records the device serial number, the method used and the result. Reports are accessible through our online portal and provide an audit trail you can show to regulators, auditors and your information officer.</p><p>Drives that cannot be erased successfully are flagged and physically destroyed, so no device leaves our facility with recoverable data.</p>',
                'features' => ['Blancco erasure software', 'NIST 800-88 standard', 'Per-device erasure certificate', 'Audit trail and chain of custody', 'Physical destruction of failed drives', 'Supports POPIA obligations'],
                'process' => [['Collect', 'Secure collection with a signed manifest.'], ['Log', 'Each drive is scanned and logged by serial number.'], ['Erase', 'Blancco overwrites every drive to NIST 800-88.'], ['Verify', 'Results are verified and failures destroyed.'], ['Certify', 'Reports are issued through the portal.']],
            ],
            [
                'title' => 'IT Decommissioning', 'icon' => 'fa-solid fa-screwdriver-wrench', 'featured' => true,
                'short' => 'Automated diagnostics and reporting on specification, physical condition and test results for every asset.',
                'body' => '<p>Decommissioning is more than switching equipment off. We use automated diagnostic software to capture each asset’s specification, physical condition and test results, so you know exactly what you are retiring and what it is worth.</p><p>Decommissioning and reporting are provided at no additional charge for all assets we receive, and the reports are available through our online portal.</p><p>From a single office refresh to a full data-centre exit, our project managers plan the work, coordinate access and keep you informed at every step.</p>',
                'features' => ['Automated hardware diagnostics', 'Specification and condition reporting', 'Free reporting on all assets received', 'Data-centre and office clear-outs', 'Dedicated project manager', 'Online portal access'],
                'process' => [['Scope', 'We agree volumes, locations and access.'], ['Plan', 'A project manager schedules the work.'], ['Decommission', 'Equipment is powered down, tagged and removed.'], ['Diagnose', 'Each asset is tested and graded.'], ['Report', 'Reports are published to the portal.']],
            ],
            [
                'title' => 'IT Asset Valuations', 'icon' => 'fa-solid fa-scale-balanced', 'featured' => true,
                'short' => 'Independent valuations for liquidations, asset buy-backs and residual risk exposure.',
                'body' => '<p>Accurate valuations matter when you are liquidating a business, structuring a buy-back, or assessing the residual value risk on leased equipment. We value IT assets using current market data from our remarketing activity, not theoretical depreciation tables.</p><p>You receive a clear, itemised valuation that you can use in negotiations, financial reporting or insurance discussions.</p>',
                'features' => ['Liquidation valuations', 'Asset buy-back valuations', 'Residual risk exposure assessment', 'Based on live remarketing results', 'Itemised, defensible reports'],
                'process' => [['Brief', 'Share the asset list or schedule an inspection.'], ['Inspect', 'We verify condition and specification.'], ['Value', 'Market data is applied per asset class.'], ['Deliver', 'You receive an itemised valuation report.']],
            ],
            [
                'title' => 'Asset Tracking (ARMS)', 'slug' => 'asset-tracking-arms', 'icon' => 'fa-solid fa-location-crosshairs', 'featured' => true,
                'short' => 'The Asset Recovery Management System (ARMS), a web portal to follow every asset from collection to outcome.',
                'body' => '<p>ARMS, our Asset Recovery Management System, is a web-based portal that lets you see the status of your assets at every stage: collected, received, erased, diagnosed, remarketed or recycled.</p><p>Reports, erasure results and diagnostic data are all in one place, so audit and finance teams get the information they need without chasing emails.</p><p>Performance is also measured monthly with internal and external reports so you can see how the programme is performing over time.</p>',
                'features' => ['Live asset status', 'Downloadable erasure and diagnostic reports', 'Monthly performance reporting', 'Audit-ready records', 'Secure client login'],
                'process' => [['Onboard', 'Your account is created on the portal.'], ['Track', 'Assets appear as they are collected and received.'], ['Review', 'Download reports whenever you need them.']],
            ],
            [
                'title' => 'Skills Development Program', 'icon' => 'fa-solid fa-graduation-cap', 'featured' => true,
                'short' => 'Practical ICT skills development for learners and workforces, built on years of training experience.',
                'body' => '<p>Technology is only as valuable as the people who can use and maintain it. Our Skills Development Program delivers practical, job-ready ICT training for learners, interns and corporate teams.</p><p>Programmes can be tailored to your sector and delivered on your premises or ours, and can support skills-development and learnership objectives.</p>',
                'features' => ['Practical, hands-on ICT training', 'Programmes tailored to your needs', 'On-site or at our facility', 'Supports skills-development goals', 'Experienced facilitators'],
                'process' => [['Assess', 'We identify skills gaps and goals.'], ['Design', 'A curriculum is tailored to your people.'], ['Deliver', 'Facilitators run the training.'], ['Measure', 'Progress and outcomes are reported.']],
            ],
            [
                'title' => 'Secure Logistics & Collections', 'icon' => 'fa-solid fa-truck-fast', 'featured' => false,
                'short' => 'Nationwide collections, usually within 48 hours, with drop-off facilities in Johannesburg and Maputo.',
                'body' => '<p>Our dedicated logistics manager and drivers collect equipment from your sites across South Africa, usually within 48 hours of a confirmed request. You receive a quote beforehand, priced per job rather than per asset.</p><p>If you prefer to deliver, you can drop off at our Johannesburg facility or at our dedicated facility in Maputo, Mozambique. Returns through our partner network and international requests can be arranged on enquiry.</p><p>Boxing or palletising your equipment before collection reduces cost, and packaging is reused wherever possible.</p>',
                'features' => ['Collections usually within 48 hours', 'Quote before collection', 'Priced per job, not per asset', 'Drop-off in Johannesburg and Maputo', 'Partner network for wider coverage', 'Signed manifests and chain of custody'],
                'process' => [['Request', 'Tell us where the equipment is.'], ['Quote', 'Receive a per-job quote.'], ['Collect', 'Our team collects, usually within 48 hours.'], ['Receive', 'Assets are counted against the manifest.']],
            ],
            [
                'title' => 'E-Waste Recycling', 'icon' => 'fa-solid fa-leaf', 'featured' => false,
                'short' => 'Responsible recycling of what cannot be reused, through a certified third-party recycler.',
                'body' => '<p>We reuse and remarket first. Only equipment that cannot be sold or harvested for parts goes to recycling, and it is handled by a certified third-party recycler.</p><p>Less than 1.5% of the assets we process end up as e-waste, helping you meet your sustainability and responsible-disposal commitments. Packaging is reused wherever possible.</p>',
                'features' => ['Reuse first, recycle last', 'Certified third-party recycler', 'Less than 1.5% to e-waste', 'Supports sustainability reporting', 'Packaging reuse'],
                'process' => [['Triage', 'Assets graded for resale or parts.'], ['Harvest', 'Reusable parts removed.'], ['Recycle', 'Remainder sent to a certified recycler.']],
            ],
            [
                'title' => 'Refurbished Technology Supply', 'icon' => 'fa-solid fa-laptop', 'featured' => false,
                'short' => 'Quality refurbished laptops, desktops, servers, networking and storage, available through our online store.',
                'body' => '<p>The same process that retires your assets also gives other businesses affordable, reliable technology. Our store offers business-grade laptops, desktops, monitors, servers, networking and storage that have been diagnosed, tested and data-sanitised.</p><p>For larger requirements, such as classroom roll-outs, office fit-outs or branch upgrades, request a bulk quote and we will configure the right fleet for your budget.</p>',
                'features' => ['Business-grade brands', 'Diagnosed, tested and data-sanitised', 'Bulk and project quotes', 'Order online or via WhatsApp', 'Specials on selected stock'],
                'process' => [['Browse', 'Explore the store or request a quote.'], ['Order', 'Check out online or message us.'], ['Invoice', 'We confirm stock and send your invoice.'], ['Deliver', 'Delivery or collection is arranged.']],
            ],
        ];

        foreach ($services as $i => $s) {
            $slug = $s['slug'] ?? Str::slug($s['title']);
            Service::updateOrCreate(['slug' => $slug], [
                'title' => $s['title'],
                'icon' => $s['icon'],
                'short' => $s['short'],
                'body' => $s['body'],
                'features' => $s['features'],
                'process' => array_map(fn ($p) => ['title' => $p[0], 'text' => $p[1]], $s['process']),
                'whatsapp_text' => "Hi ISP Technologies, I'd like to enquire about your {$s['title']} service.",
                'meta_title' => $s['title'].' | ISP Technologies SA',
                'meta_description' => $s['short'],
                'sort' => $i + 1,
                'is_featured' => $s['featured'],
                'is_active' => true,
            ]);
        }
    }
}
