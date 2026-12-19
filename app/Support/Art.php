<?php

namespace App\Support;

/**
 * Generates futuristic on-brand SVG artwork (used wherever no photo is uploaded).
 * Palette comes from the ISP logo: graphite + gold with signal arcs.
 */
class Art
{
    public const KINDS = [
        'laptop', 'desktop', 'monitor', 'server', 'drive', 'phone', 'router', 'printer', 'shield',
        'recycle', 'chip', 'truck', 'doc', 'cloud', 'keyboard', 'tools', 'cap', 'chart', 'globe', 'lock', 'box',
    ];

    public static function svg(string $kind, int $seed = 1): string
    {
        if (! in_array($kind, self::KINDS, true)) {
            $kind = 'chip';
        }
        mt_srand($seed * 7919 + strlen($kind));
        $hue = mt_rand(0, 3);
        $bgA = ['#0b0f14', '#10151c', '#0d1218', '#12100a'][$hue];
        $bgB = ['#1b222c', '#1d2530', '#16222b', '#2a2108'][$hue];
        $ox = mt_rand(-40, 40);

        // background nodes
        $nodes = '';
        for ($i = 0; $i < 14; $i++) {
            $x = mt_rand(20, 780);
            $y = mt_rand(20, 580);
            $r = mt_rand(2, 5);
            $o = mt_rand(15, 45) / 100;
            $nodes .= "<circle cx='$x' cy='$y' r='$r' fill='#f5b301' opacity='$o'/>";
            if ($i % 2 === 0) {
                $x2 = $x + mt_rand(-120, 120);
                $nodes .= "<path d='M$x $y H$x2 V".($y + mt_rand(-80, 80))."' stroke='#f5b301' stroke-opacity='.12' fill='none'/>";
            }
        }

        $arcs = '';
        foreach ([80, 130, 180, 235] as $i => $rad) {
            $w = 3 + $i * 1.4;
            $arcs .= "<path d='M".(560 + $ox)." ".(70)." A$rad $rad 0 0 1 ".(560 + $ox + $rad)." ".(70 + $rad)."' stroke='url(#g)' stroke-width='$w' stroke-linecap='round' fill='none' opacity='".(0.55 - $i * 0.1)."'/>";
        }

        $shape = self::shape($kind);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 600" preserveAspectRatio="xMidYMid slice">
<defs>
<linearGradient id="bg" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="$bgA"/><stop offset="1" stop-color="$bgB"/></linearGradient>
<linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#ffe27a"/><stop offset=".55" stop-color="#f5b301"/><stop offset="1" stop-color="#c98a00"/></linearGradient>
<radialGradient id="glow" cx=".5" cy=".5" r=".5"><stop offset="0" stop-color="#f5b301" stop-opacity=".28"/><stop offset="1" stop-color="#f5b301" stop-opacity="0"/></radialGradient>
<pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse"><path d="M40 0H0V40" fill="none" stroke="#ffffff" stroke-opacity=".05"/></pattern>
</defs>
<rect width="800" height="600" fill="url(#bg)"/>
<rect width="800" height="600" fill="url(#grid)"/>
<circle cx="400" cy="310" r="260" fill="url(#glow)"/>
$nodes
$arcs
<g transform="translate(400 310)" fill="none" stroke="url(#g)" stroke-width="7" stroke-linecap="round" stroke-linejoin="round">
$shape
</g>
</svg>
SVG;
    }

    private static function shape(string $kind): string
    {
        $fill = "fill='#ffffff' fill-opacity='.05'";

        return match ($kind) {
            'laptop' => "<rect x='-150' y='-110' width='300' height='190' rx='14' $fill/><rect x='-130' y='-92' width='260' height='154' rx='6' stroke-opacity='.55'/><path d='M-200 100H200L170 80H-170Z' $fill/><path d='M-40 20h80M-80 -20l30 20-30 20' stroke-width='5'/>",
            'desktop' => "<rect x='-170' y='-150' width='340' height='220' rx='14' $fill/><rect x='-150' y='-130' width='300' height='180' rx='6' stroke-opacity='.5'/><path d='M-40 70L-60 130H60L40 70M-90 130H90'/><circle cx='0' cy='-40' r='34' stroke-width='5'/>",
            'monitor' => "<rect x='-190' y='-130' width='380' height='230' rx='14' $fill/><path d='M-150 40l60-60 50 40 70-90 90 100' stroke-width='5'/><path d='M-50 100L-70 150H70L50 100'/>",
            'server' => "<rect x='-150' y='-150' width='300' height='80' rx='10' $fill/><rect x='-150' y='-40' width='300' height='80' rx='10' $fill/><rect x='-150' y='70' width='300' height='80' rx='10' $fill/><path d='M-120 -110h60M-120 0h60M-120 110h60' stroke-width='5'/><circle cx='110' cy='-110' r='8'/><circle cx='110' cy='0' r='8'/><circle cx='110' cy='110' r='8'/>",
            'drive' => "<rect x='-170' y='-120' width='340' height='240' rx='20' $fill/><circle cx='-20' cy='0' r='85'/><circle cx='-20' cy='0' r='22'/><path d='M60 -90l50 70' stroke-width='9'/><circle cx='130' cy='95' r='10'/>",
            'phone' => "<rect x='-90' y='-160' width='180' height='320' rx='28' $fill/><path d='M-30 -135h60'/><circle cx='0' cy='125' r='12'/><path d='M-50 -60h100M-50 -10h100M-50 40h60' stroke-opacity='.5' stroke-width='5'/>",
            'router' => "<rect x='-170' y='10' width='340' height='100' rx='16' $fill/><path d='M-120 10L-150 -110M120 10L150 -110M0 10V-120'/><path d='M-110 60h20M-60 60h20' stroke-width='9'/><path d='M-60 -70a85 85 0 0 1 120 0M-95 -100a135 135 0 0 1 190 0' stroke-opacity='.7'/>",
            'printer' => "<rect x='-170' y='-30' width='340' height='140' rx='16' $fill/><path d='M-110 -30V-130H110V-30M-110 110V50H110V110'/><path d='M-60 -80h120M-60 -50h70' stroke-width='5'/><circle cx='125' cy='10' r='8'/>",
            'shield' => "<path d='M0 -165L150 -110V10C150 90 80 140 0 170C-80 140 -150 90 -150 10V-110Z' $fill/><path d='M-55 5l42 42 75-85' stroke-width='12'/>",
            'recycle' => "<path d='M-90 60L-40 -30L-10 20M-40 -30L30 -30L75 -100' stroke-width='9'/><path d='M100 40L55 120L-35 120M55 120L90 70' stroke-width='9'/><path d='M-130 -20L-155 40H-90L-60 90' stroke-width='9'/><circle cx='0' cy='0' r='190' stroke-opacity='.2' stroke-width='3'/>",
            'chip' => "<rect x='-100' y='-100' width='200' height='200' rx='18' $fill/><rect x='-50' y='-50' width='100' height='100' rx='8'/><path d='M-60 -100V-160M0 -100V-160M60 -100V-160M-60 100V160M0 100V160M60 100V160M-100 -60H-160M-100 0H-160M-100 60H-160M100 -60H160M100 0H160M100 60H160'/>",
            'truck' => "<rect x='-190' y='-100' width='230' height='160' rx='10' $fill/><path d='M40 -50H120L180 10V60H40Z' $fill/><circle cx='-110' cy='75' r='30' fill='#0b0f14'/><circle cx='100' cy='75' r='30' fill='#0b0f14'/><path d='M-150 -60h110M-150 -20h70' stroke-opacity='.5' stroke-width='5'/>",
            'doc' => "<path d='M-110 -160H40L110 -90V160H-110Z' $fill/><path d='M40 -160V-90H110'/><path d='M-70 -30h140M-70 20h140M-70 70h90' stroke-width='5'/><path d='M-60 -100h50' stroke-width='5'/>",
            'cloud' => "<path d='M-120 80a60 60 0 0 1-5-120a85 85 0 0 1 160-30a70 70 0 0 1 75 150Z' $fill/><path d='M0 30V-30M-30 0l30-30 30 30' stroke-width='6'/>",
            'keyboard' => "<rect x='-200' y='-80' width='400' height='170' rx='18' $fill/><path d='M-160 -40h20M-110 -40h20M-60 -40h20M-10 -40h20M40 -40h20M90 -40h20M-160 5h20M-110 5h20M-60 5h20M-10 5h20M40 5h20M90 5h60M-120 50h240' stroke-width='9'/>",
            'tools' => "<path d='M-120 130L20 -10M-150 100l-10 40 40-10' stroke-width='9'/><path d='M60 -150a60 60 0 0 0-60 80l-30 30 40 40 30-30a60 60 0 0 0 80-60l-40 20-30-30Z' $fill/>",
            'cap' => "<path d='M-190 -30L0 -110L190 -30L0 50Z' $fill/><path d='M-110 10V100C-60 150 60 150 110 100V10'/><path d='M190 -30V80'/><circle cx='190' cy='95' r='10'/>",
            'chart' => "<path d='M-170 140H170M-170 140V-140'/><rect x='-130' y='20' width='50' height='120' $fill/><rect x='-50' y='-40' width='50' height='180' $fill/><rect x='30' y='-100' width='50' height='240' $fill/><path d='M-140 -30l80-50 70 30 100-80' stroke-width='5' stroke-opacity='.7'/>",
            'globe' => "<circle cx='0' cy='0' r='150' $fill/><ellipse cx='0' cy='0' rx='62' ry='150'/><path d='M-150 0H150M-130 -70H130M-130 70H130' stroke-width='4' stroke-opacity='.6'/>",
            'lock' => "<rect x='-110' y='-30' width='220' height='170' rx='20' $fill/><path d='M-65 -30V-80a65 65 0 0 1 130 0V-30'/><circle cx='0' cy='50' r='16'/><path d='M0 66V100' stroke-width='9'/>",
            default => "<path d='M0 -160L140 -80V80L0 160L-140 80V-80Z' $fill/><path d='M-140 -80L0 0L140 -80M0 0V160'/>",
        };
    }
}
