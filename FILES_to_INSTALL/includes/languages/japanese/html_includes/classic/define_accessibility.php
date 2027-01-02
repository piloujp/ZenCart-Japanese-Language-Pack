<?php
// The customer service number is set in the admin under Configuration > My Store. If it is blank, only the contact form is offered.
$accessibility_phone = trim((string)zen_config('STORE_TELEPHONE_CUSTSERVICE', ''));
?>
<p>私たちは、どなたにも快適にお買い物いただけるよう、当サイトのアクセシビリティ向上に取り組んでいます。</p>

<h2>お手伝いが必要ですか？</h2>
<p>当サイトの利用にあたり、使いにくいと感じる箇所がございましたら、お問い合わせください。製品情報、ご注文、アカウント、返品に関するご質問・ご相談を承ります。</p>
<ul>
<?php if ($accessibility_phone !== '') { ?>
    <li>電話： <?= zen_output_string_protected($accessibility_phone) ?></li>
<?php } ?>
    <li><a href="<?= zen_href_link(FILENAME_CONTACT_US, '', 'SSL') ?>">メッセージをお送りください</a></li>
</ul>

<h2>アクセシビリティの問題を報告する</h2>
<p>どのページをご覧になっていたか、何をしようとしていたか、そしてスクリーンリーダーなどの支援技術を利用していた場合はその旨を教えてください。</p>
