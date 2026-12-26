<?php

/**
 * @copyright Copyright 2003-2026 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.zen-cart.com/license/2_0.txt GNU Public License V2.0
 * @version $Id: piloujp 2026 Oct 14 Modified in v3.3.0-dev $
*/

$tsReadmeUrl = 'index.php?cmd=turnstile_readme';
$tsShowReadme = true;
if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {
    $tsShowReadme = zen_is_superuser();
}
$tsGithubUrl = 'https://github.com/dbltoe/Cloudflare_Turnstile';
$tsForumUrl = 'https://www.zen-cart.com/threads/207429?page=1#post-1347614';

$tsSettingsUrl = '';
if (defined('IS_ADMIN_FLAG') && IS_ADMIN_FLAG === true && defined('TABLE_ADMIN_PAGES')
    && isset($GLOBALS['db']) && is_object($GLOBALS['db'])) {
    $tsPage = $GLOBALS['db']->Execute(
        "SELECT main_page, page_params FROM " . TABLE_ADMIN_PAGES
        . " WHERE page_key = 'configTurnstile' LIMIT 1"
    );
    if (!$tsPage->EOF && defined($tsPage->fields['main_page'])) {
        $tsSettingsUrl = 'index.php?cmd=' . constant($tsPage->fields['main_page'])
            . '&' . $tsPage->fields['page_params'];
    }
}

$tsGap = '4px';
$tsButtonStyle = ' style="margin:0 ' . $tsGap . ' 0 0;padding-left:8px;padding-right:8px"';
$tsButton = static function ($url, $label, $newTab) use ($tsButtonStyle) {
    return '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ($newTab ? ' target="_blank" rel="noopener noreferrer"' : '')
        . ' class="btn btn-primary" role="button"' . $tsButtonStyle . '>' . $label . '</a>';
};

$tsLinks =
    '<div style="margin:10px 0 0;padding:0 0 0 ' . $tsGap . '">'
    . ($tsShowReadme ? $tsButton($tsReadmeUrl, 'お読みください', true) : '')
    . ($tsSettingsUrl !== '' ? $tsButton($tsSettingsUrl, '設定', false) : '')
    // Renders nothing while $tsForumUrl is empty.
    . ($tsForumUrl !== '' ? $tsButton($tsForumUrl, 'フォーラム', true) : '')
    . $tsButton($tsGithubUrl, 'GitHub', true)
    . '</div>';

$define = [
    'ADMIN_PLUGIN_MANAGER_NAME_FOR_TURNSTILE' => 'Cloudflareの回転式ゲート',
    'ADMIN_PLUGIN_MANAGER_DESCRIPTION_FOR_TURNSTILE' => 'アカウント作成フォーム（「アカウント作成」ページ、ログインページ内の新規顧客用フォーム、「ワンページ・チェックアウト」の登録フォーム）および「お問い合わせ」フォームに、Cloudflareの無料ボット対策ツール「Turnstile」を追加します。認証が欠落している場合や認証に失敗した場合は、送信を拒否します。テンプレートファイルの変更は一切不要です。「一般設定　> Cloudflare Turnstile」の項目にサイトキー（Site Key）とシークレットキー（Secret Key）を入力するまでは、機能は有効になりません。'
    . $tsLinks,
// Turnstile - configuration
    'CFGTITLE_TURNSTILE_STATUS' => 'Cloudflare Turnstileを有効にしますか？',
    'CFGDESC_TURNSTILE_STATUS' => 'マスタースイッチ。<strong>true</strong>に設定すると、以下で選択したフォームに対してTurnstileチェックが有効になり、チェックがない場合やチェックに失敗した場合は送信が拒否されます。以下の両方のキーが入力されるまでは、何も動作しません。<strong>false</strong>に設定すると、アンインストールすることなく機能を無効にできます。',
    'CFGTITLE_TURNSTILE_SITE_KEY' => 'サイトキー：',
    'CFGDESC_TURNSTILE_SITE_KEY' => 'CloudflareダッシュボードのTurnstileから取得した<strong>サイトキー（Site Key）</strong>です。このサイトのドメインがホスト名に含まれているウィジェット用のものであり、公開情報としてページ上に表示されます。',
    'CFGTITLE_TURNSTILE_SECRET_KEY' => 'シークレットキー：',
    'CFGDESC_TURNSTILE_SECRET_KEY' => '同じウィジェットに対応する<strong>シークレットキー</strong>です。各送信内容を検証するために、サーバーからCloudflareに対してのみ送信されます。',
    'CFGTITLE_TURNSTILE_CREATE_ACCOUNT' => 'アカウント作成を保護する',
    'CFGDESC_TURNSTILE_CREATE_ACCOUNT' => 'アカウントを作成するすべてのフォーム（「アカウント作成」ページ、ログインページ内の新規顧客用フォーム、および「ワンページ・チェックアウト」の登録フォーム）をチェックします。',
    'CFGTITLE_TURNSTILE_CONTACT_US' => '「お問い合わせ」を保護する',
    'CFGDESC_TURNSTILE_CONTACT_US' => '「お問い合わせ」フォームからメールが送信される前に、その内容を確認します。',
    'CFGTITLE_TURNSTILE_ASK_A_QUESTION' => '「質問する」を保護する',
    'CFGDESC_TURNSTILE_ASK_A_QUESTION' => 'メールが送信される前に、商品ページの「質問する」フォームを確認してください。',
    'CFGTITLE_TURNSTILE_REVIEWS' => '「レビューを投稿する」を保護する',
    'CFGDESC_TURNSTILE_REVIEWS' => 'レビューが保存される前に、レビューフォームを確認してください。',
// Turnstile - configuration_group
    'CFG_GRP_TITLE_CLOUDFLARE_TURNSTILE' => '%%BOX_CONFIGURATION_TURNSTILE%%',
    'CFG_GRP_DESC_CLOUDFLARE_TURNSTILE' => '%%BOX_CONFIGURATION_TURNSTILE%%設定',
];

return $define;
