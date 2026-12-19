<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PagesSeeder extends Seeder
{
    public function run(): void
    {
        $pages = [
            ['privacy-policy', 'Privacy Policy', 'How ISP Technologies SA collects, uses and protects your personal information.',
                '<p>ISP Technologies SA ("we", "us") respects your privacy and processes personal information in line with the Protection of Personal Information Act (POPIA).</p><h2>Information we collect</h2><p>We collect information you give us when you register an account, place an order, submit an enquiry or support ticket, or subscribe to our newsletter: your name, contact details, company and the details of your request. We also record basic, anonymous site usage data to improve the website.</p><h2>How we use it</h2><p>We use your information to respond to enquiries, process orders and quotations, provide support, send service notifications and, where you have subscribed, send our newsletter. You can unsubscribe at any time.</p><h2>Sharing</h2><p>We do not sell personal information. We share it only with service providers who help us operate our business (for example, email delivery and logistics), and where the law requires.</p><h2>Security and retention</h2><p>We take reasonable measures to secure your information and keep it only as long as necessary for the purposes described above or as required by law.</p><h2>Your rights</h2><p>You may request access to, correction of, or deletion of your personal information by contacting us at the details on our contact page.</p>', true],
            ['terms-and-conditions', 'Terms & Conditions', 'The terms that apply when you use our website and place orders.',
                '<p>By using this website and placing orders with ISP Technologies SA you agree to these terms.</p><h2>Orders and quotations</h2><p>Orders placed online are requests for supply. A binding agreement is formed when we confirm stock and issue an invoice or quotation. Prices shown are in South African Rand and may change without notice until an invoice is issued. Items marked "Request price" are quoted individually.</p><h2>Payment</h2><p>Payment is by EFT or as otherwise agreed on the invoice. Goods remain our property until payment is received in full.</p><h2>Refurbished goods</h2><p>Refurbished items are described by condition grade. Warranty terms are stated on the invoice or quotation.</p><h2>Services</h2><p>Services are provided under the agreed quotation or service agreement. Data erasure certificates and reports are issued for assets received and processed.</p><h2>Liability</h2><p>To the extent permitted by law, our liability is limited to the value of the goods or services supplied.</p>', true],
            ['delivery-and-returns', 'Delivery & Returns', 'How orders are delivered and how returns are handled.',
                '<h2>Delivery</h2><p>Once your order is confirmed and paid, we arrange delivery by courier or you may collect from our Johannesburg facility by appointment. Delivery costs and timelines are confirmed on your invoice.</p><h2>Returns</h2><p>If an item arrives faulty or not as described, contact us within 7 days of receipt with your order reference. We will repair, replace or refund in line with the warranty terms on your invoice and your rights under the Consumer Protection Act.</p>', true],
            ['popia-statement', 'POPIA & Data Security Statement', 'How we protect your information and the data on assets you entrust to us.',
                '<p>Data security is central to everything we do. This statement explains the safeguards we apply to personal information and to data held on client assets.</p><h2>Client assets</h2><p>Storage media received from clients is logged by serial number, held in controlled-access areas and erased using Blancco software to the NIST 800-88 standard. A report is issued for every device, and drives that fail erasure are destroyed.</p><h2>Website data</h2><p>Information submitted via this website is used only for the purposes described in our Privacy Policy.</p><h2>Information officer</h2><p>Questions about how we handle personal information can be sent to ted@isptech.co.za.</p>', true],
        ];
        foreach ($pages as $i => $p) {
            Page::updateOrCreate(['slug' => $p[0]], [
                'title' => $p[1], 'intro' => $p[2], 'content' => $p[3], 'meta_title' => $p[1].' | ISP Technologies SA',
                'meta_description' => $p[2], 'show_in_footer' => $p[4], 'is_published' => true, 'sort' => $i + 1,
            ]);
        }
    }
}
