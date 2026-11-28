<?php
// Barcode Helper & Sticker Renderer
require_once __DIR__ . '/barcode_helper.php';

function renderAssetSticker($asset, $options = []) {
    $code = htmlspecialchars($asset['asset_code'] ?? 'SDI-IT-001');
    $barcode = htmlspecialchars($asset['barcode_id'] ?? '101322601');
    $name = htmlspecialchars($asset['name'] ?? '');
    $customId = $options['id'] ?? 'sticker-' . preg_replace('/[^a-zA-Z0-9_-]/', '', $code);
    
    // SVG Barcode in Navy color (#0d2e5c) to match brand perfectly
    $barcodeSvg = Code128SVG::generateSVG($barcode, 1.35, 26, '#0d2e5c');
    
    ob_start();
    ?>
    <div class="sdi-sticker" id="<?= $customId ?>">
        <!-- Header -->
        <div class="sdi-sticker-header">
            <div class="sdi-logo-wrap">
                <span class="sdi-logo-icon">--&lt;/&gt;</span>
                <div class="sdi-logo-text">
                    <span class="sdi-brand-main">SKILLANCE</span>
                    <span class="sdi-brand-sub">DIGITAL INDONESIA</span>
                </div>
            </div>
        </div>
        
        <!-- Divider -->
        <div class="sdi-sticker-divider"></div>

        <!-- Middle Body (2 Columns) -->
        <div class="sdi-sticker-body">
            <!-- Left: Barcode Column -->
            <div class="sdi-col-barcode">
                <div class="sdi-asset-id-caption">Asset ID</div>
                <div class="sdi-barcode-graphic">
                    <?= $barcodeSvg ?>
                </div>
                <div class="sdi-barcode-digits"><?= $barcode ?></div>
            </div>
            
            <!-- Right: Code & Ownership Column -->
            <div class="sdi-col-details">
                <div class="sdi-asset-code-val"><?= $code ?></div>
                <div class="sdi-details-divider"></div>
                <div class="sdi-ownership-note">
                    <div>Property of SDI</div>
                    <div>Not For Resale</div>
                </div>
            </div>
        </div>
        
        <!-- Bottom Banner -->
        <div class="sdi-sticker-footer">
            Asset ID <?= $barcode ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
