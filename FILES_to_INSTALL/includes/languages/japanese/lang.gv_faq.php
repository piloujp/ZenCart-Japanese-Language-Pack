<?php
$define = [
    'NAVBAR_TITLE' => TEXT_GV_NAME . 'についてよくある質問と答え',
    'HEADING_TITLE' => TEXT_GV_NAME . 'についてよくある質問と答え',
    'TEXT_INFORMATION' => '<a id="Top"></a>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=1') . '">' . TEXT_GV_NAMES . 'を購入するには</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=2') . '">' . TEXT_GV_NAMES . 'を贈るには</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=3') . '">' . TEXT_GV_NAMES . 'をショッピングに使うには</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=4') . '">' . TEXT_GV_NAMES . 'を使うには [贈られた方向け]</a><br>
  <a href="' . zen_href_link(FILENAME_GV_FAQ, 'faq_item=5') . '">問題が起きたときは</a><br>
',
    'SUB_HEADING_TITLE_1' => TEXT_GV_NAMES . 'を購入するには',
    'SUB_HEADING_TEXT_1' => TEXT_GV_NAMES . 'は、当店の他の商品と同様にご購入いただけます。お支払いには、当店で利用可能な通常の決済方法をご利用いただけます。
    ご購入が完了すると、その金額がお客様の「' . TEXT_GV_NAME . '残高」に加算されます。「' . TEXT_GV_NAME . '」残高がある場合、「マイアカウント」ページに残高が表示されます。同ページには、メールを通じて他の方へ「' . TEXT_GV_NAME . '」を送付できるページへのリンクも掲載されています。
    また、チェックアウト（購入手続き）の際には、支払い方法の選択肢の一つとして「' . TEXT_GV_NAME . '」残高が表示されます。',
    'SUB_HEADING_TITLE_2' => TEXT_GV_NAMES . 'を贈るには',
    'SUB_HEADING_TEXT_2' => '残高がある場合は、' . TEXT_GV_NAME . ' を送信できます。<br>
    「' . TEXT_GV_NAME . '」を送信する際は、以下の項目を指定する必要があります。<br>
    <ul>
    <li>' . TEXT_GV_NAME . 'の送付先となる方のお名前</li>
    <li>「' . TEXT_GV_NAME . '」の送信先となる方のメールアドレス</li>
    <li>送金したい金額</li>
    <li>メールに表示される、任意の短いメッセージ</li>
    </ul>
    メールが実際に送信される前であれば、何度でも自由に内容を変更することができます。',
    'SUB_HEADING_TITLE_3' => TEXT_GV_NAMES . 'をショッピングに使うには',
    'SUB_HEADING_TEXT_3' => 'お客様の' . TEXT_GV_NAME . 'アカウントに残高がある場合、当ショップでのお買い物にお使いいたけます。<br />お支払い方法を選択する際に' . TEXT_GV_NAME . 'の記入欄が表示されますので、' . TEXT_GV_NAME . 'アカウントの残高からお使いになる金額を入力して下さい。アカウントの残高がご注文金額に足りない場合は、他のお支払い方法も選択していただく必要がありますのでご注意ください。<br>
ご注文の総額よりも' . TEXT_GV_NAME . 'アカウントの残高が多い場合には、アカウントに差引残高が表示されます。',
    'SUB_HEADING_TITLE_4' => TEXT_GV_NAMES . 'を使うには [贈られた方向け]',
    'SUB_HEADING_TEXT_4' => 'メールで' . TEXT_GV_NAME . 'を受け取られた場合には、メール内に' . TEXT_GV_NAME . 'の送信者情報が記載されているでしょう。また、メール内には' . TEXT_GV_NAME . '' . TEXT_GV_REDEEM . 'が記載されているはずです。後の参照用にメールを印刷しておくとよいでしょう。<br>
' . TEXT_GV_NAME . 'を引き換えるには2つの方法があります。<br><br>
 1. とりあえず引き換えるだけでしたら、メールに記載されているリンクをクリックすると当店の' . TEXT_GV_NAME . '引き換えページに飛びます。ログインするか、当ショップのご利用が初めての場合は当ショップのアカウントをお作りいただいた後で、' . TEXT_GV_NAME . 'を有効にしてお客様用の' . TEXT_GV_NAME . 'アカウントをご用意させていただきます。<br>
 2. ショッピングご精算の手続き中、お支払い方法を選択するページ内に' . TEXT_GV_REDEEM . 'を入力する欄があります。ここに' . TEXT_GV_REDEEM . 'を入力して引き換えボタンを押して下さい。コードが有効になると、' . TEXT_GV_NAME . 'アカウントに入金が行われます。残高の範囲内でご自由にお使いいただけます。',
    'SUB_HEADING_TITLE_5' => '問題が起きたときは',
    'SUB_HEADING_TEXT_5' => '' . TEXT_GV_NAME . 'システムをご利用中に何か問題がございましたら、'. STORE_OWNER_EMAIL_ADDRESS . 'までメールでご連絡ください。 <br>
その際には、迅速な問題解決のためにできるだけ詳しく(「どの画面で」「どんな操作をした」など)状況をお知らせいただくよう願いいたします。 ',
    'SUB_HEADING_TITLE_0' => '',
    'SUB_HEADING_TEXT_0' => '上の質問の中からお選びください',
    'TEXT_GV_REDEEM_INFO' => TEXT_GV_NAME . 'の引き換えコード入力：',
    'TEXT_GV_REDEEM_ID' => '引き換えコード：',
];

return $define;
