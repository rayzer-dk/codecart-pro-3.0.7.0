<?php
declare(strict_types=1);
require_once __DIR__ . '/../upload/system/library/codecart/src/AttributeManager.php';
require_once __DIR__ . '/../upload/system/library/codecart/src/ProductVariantMatrix.php';
require_once __DIR__ . '/../upload/system/library/codecart/src/CampaignAttribution.php';
use CodeCart\Core\AttributeManager;
use CodeCart\Core\ProductVariantMatrix;
use CodeCart\Core\CampaignAttribution;
function checkCommercial($actual, $expected): void {
    if ($actual !== $expected) {
        throw new RuntimeException(var_export([$actual, $expected], true));
    }
}
foreach (['100 мм'=>'100', '10 cm'=>'100', '0,1 m'=>'100', '0.005 cm'=>'0.05', '0 mm'=>'0', '1/2 inch'=>null, '10-20 mm'=>null] as $input => $expected) {
    checkCommercial(AttributeManager::lengthMillimeters($input), $expected);
}
$members = [['product_id'=>1,'values'=>[5=>'100 mm']], ['product_id'=>2,'values'=>[5=>'200 mm']]];
checkCommercial(ProductVariantMatrix::validate([5], $members), [5]);
$members[1]['values'][5] = '100 MM';
try {
    ProductVariantMatrix::validate([5], $members);
    throw new RuntimeException('Duplicate accepted');
} catch (InvalidArgumentException $expected) {}
$first = CampaignAttribution::capture(['utm_source'=>'google','utm_campaign'=>'spring'], [], true, 100);
$next = CampaignAttribution::capture(['utm_source'=>'facebook','utm_term'=>['invalid']], $first, true, 200);
checkCommercial($next['first']['values']['utm_source'], 'google');
checkCommercial($next['last']['values'], ['utm_source'=>'facebook']);
checkCommercial(CampaignAttribution::capture([], $next, false, 201), []);
checkCommercial(CampaignAttribution::capture([], $next, true, 3000000), []);
checkCommercial(CampaignAttribution::capture(['utm_source'=>'<script>'], [], true, 100), []);
echo "Commercial foundation tests passed\n";
