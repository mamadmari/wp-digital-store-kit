<?php
/**
 * StoreKit - demo page content (brand neutral).
 *
 * @package StoreKit
 */

if (!defined('ABSPATH')) { exit; }

return array(
    'pages' => array(
        'home' => array(
            'title' => 'خانه',
            'content' => <<<'SKHTML'
<div class="sk-home">
<section class="sk-hero"><div class="sk-wrap sk-hero-grid">
<div class="sk-hero-copy">
<span class="sk-chip" style="margin-bottom:18px">⏱ تحویل ۳ ساعت تا ۲ روز کاری</span>
<h1>اکانت و اشتراک <em>اورجینال</em>، بدون دردسر</h1>
<p>{{brand}} فروشگاه تخصصی اکانت و اشتراک سرویس‌های جهانی و بازی است؛ از چت‌جی‌پی‌تی و نتفلیکس تا پلی‌استیشن و استیم. سفارش شما بین ۳ ساعت تا ۲ روز کاری تحویل داده می‌شود، با گارانتی تعویض و پشتیبانی در ساعات اداری.</p>
<div class="sk-hero-actions"><a class="ct-button" href="/shop/">مشاهده محصولات</a><a class="ct-button sk-btn-ghost" href="#why">چرا {{brand}}؟</a></div>
<div class="sk-hero-trust"><span class="sk-chip">🔒 پرداخت امن</span><span class="sk-chip">🎁 [storekit_pcount] محصول</span><span class="sk-chip">🎧 پشتیبانی اداری</span></div>
</div>
<div class="sk-hero-art"><div class="sk-hero-stack">
<div class="sk-mini"><i>AI</i><div><b>ChatGPT Plus</b><small>از ۸ میلیون</small></div></div>
<div class="sk-mini"><i>N</i><div><b>Netflix</b><small>پروفایل اختصاصی</small></div></div>
<div class="sk-mini"><i>PS</i><div><b>PS Plus</b><small>اشتراک بازی</small></div></div>
<div class="sk-mini"><i>W</i><div><b>کیف پول</b><small>شارژ آسان</small></div></div>
</div></div>
</div></section>
<div class="sk-wrap"><div class="sk-strip">
<div class="sk-card"><i>⏱</i><div><b>تحویل ۳ ساعت تا ۲ روز</b><span>در ساعات کاری</span></div></div>
<div class="sk-card"><i>🛡️</i><div><b>گارانتی تعویض</b><span>در تمام دوره اشتراک</span></div></div>
<div class="sk-card"><i>🎧</i><div><b>پشتیبانی اداری</b><span>۹ تا ۱۷، همه روزهای کاری</span></div></div>
<div class="sk-card"><i>💳</i><div><b>کیف پول و پرداخت</b><span>شارژ و خرید آسان</span></div></div>
</div></div>
<section class="sk-section" id="categories"><div class="sk-wrap">
<div class="sk-center" style="margin-bottom:26px"><span class="sk-eyebrow">دسته‌بندی‌ها</span><h2 class="sk-title">از کجا شروع می‌کنید؟</h2><p class="sk-sub">همه دسته‌ها با تحویل مشخص، قیمت شفاف و گارانتی تعویض ارائه می‌شوند.</p></div>
<div class="sk-cats"><a class="sk-cat" href="https://{{domain}}/product-category/gift-card/"><i>🎁</i><b>گیفت کارت</b><span>استیم، پلی‌استیشن، ایکس‌باکس، اپل، گوگل پلی</span></a><a class="sk-cat" href="https://{{domain}}/product-category/game-currency/"><i>💎</i><b>جم و ارز بازی</b><span>پابجی UC، فری فایر، کلش، گنشین</span></a><a class="sk-cat" href="https://{{domain}}/product-category/game-accounts/"><i>🕹️</i><b>اکانت بازی</b><span>پابجی، کلش، والورانت، CS2</span></a><a class="sk-cat" href="https://{{domain}}/product-category/game-key/"><i>🔑</i><b>کرکی بازی</b><span>استیم کی، بازی‌های روز دنیا</span></a><a class="sk-cat" href="https://{{domain}}/product-category/streaming/"><i>🎬</i><b>استریم ویدیو</b><span>نتفلیکس، دیزنی، پریو، HBO</span></a><a class="sk-cat" href="https://{{domain}}/product-category/ai/"><i>🤖</i><b>هوش مصنوعی</b><span>چت‌جی‌پی‌تی، جمنای، کلود</span></a><a class="sk-cat" href="https://{{domain}}/product-category/gaming/"><i>🎮</i><b>گیمینگ</b><span>گیم‌پس، استیم، بتل‌نت</span></a><a class="sk-cat" href="https://{{domain}}/product-category/design/"><i>🖌️</i><b>طراحی و ادیت</b><span>کانوا، ادوبی، فیگما</span></a><a class="sk-cat sk-cat-all" href="https://{{domain}}/shop/" style="background:linear-gradient(135deg,#101a2e,#1a2440);color:#fff;border-color:#2a3a58"><i style="color:#fff">🛍️</i><b style="color:#fff">همه محصولات</b><span style="color:#aeb8d0">201 محصول در ۱۰ دسته</span></a>
</div>
</div></section>
<section class="sk-section sk-section--tight" style="background:#0f1a2e;border-top:1px solid var(--sk-border);border-bottom:1px solid var(--sk-border)"><div class="sk-wrap">
<div class="sk-center" style="margin-bottom:22px"><span class="sk-eyebrow">پیشنهاد ویژه</span><h2 class="sk-title">انتخاب مشتریان {{brand}}</h2><p class="sk-sub">محبوب‌ترین اکانت‌ها و اشتراک‌ها با گارانتی تعویض.</p></div>
[products limit="8" columns="4" visibility="featured"]
<div class="sk-center" style="margin-top:26px"><a class="ct-button" href="/shop/">مشاهده همه محصولات</a></div>
</div></section>

<section class="sk-section" id="why"><div class="sk-wrap">
<div class="sk-center" style="margin-bottom:26px"><span class="sk-eyebrow">چرا {{brand}}</span><h2 class="sk-title">خرید اشتراک، بدون ریسک و بدون وی‌پی‌ان</h2><p class="sk-sub">مراحل تهیه، پرداخت ارزی و فعال‌سازی را به‌جای شما انجام می‌دهیم تا فقط از سرویس لذت ببرید.</p></div>
<div class="sk-grid sk-grid-4">
<div class="sk-feature"><i>🔐</i><b>اکانت اورجینال</b><p>همه اکانت‌ها از منابع رسمی تهیه و پیش از تحویل تست می‌شوند.</p></div>
<div class="sk-feature"><i>⏱</i><b>تحویل شفاف</b><p>زمان تحویل حداقل ۳ ساعت و حداکثر ۲ روز کاری است و در حساب کاربری قابل پیگیری است.</p></div>
<div class="sk-feature"><i>🛡️</i><b>گارانتی تعویض</b><p>اگر در طول دوره اشتراک اکانت از کار بیفتد، رایگان تعویض یا تمدید می‌شود.</p></div>
<div class="sk-feature"><i>🎧</i><b>پشتیبانی اداری</b><p>در ساعات اداری (۹ تا ۱۷) تیم پشتیبانی از طریق تیکت و ایمیل پاسخ‌گوی شماست.</p></div>
</div>
</div></section>
<section class="sk-section sk-section--tight"><div class="sk-wrap">
<div class="sk-center" style="margin-bottom:26px"><span class="sk-eyebrow">فرآیند خرید</span><h2 class="sk-title">سه قدم تا فعال شدن اشتراک</h2></div>
<div class="sk-steps">
<div class="sk-step"><b>محصول و مدت را انتخاب کنید</b><p>گزینه مدت اشتراک را انتخاب و به سبد خرید اضافه کنید.</p></div>
<div class="sk-step"><b>پرداخت را انجام دهید</b><p>کارت به کارت یا درگاه بانکی؛ امکان شارژ کیف پول هم وجود دارد.</p></div>
<div class="sk-step"><b>اکانت را تحویل بگیرید</b><p>اطلاعات اکانت یا کد فعال‌سازی در «حساب کاربری ← سفارش‌ها» قرار می‌گیرد و مشخصات محصولات خریداری‌شده هم به ایمیل شما ارسال می‌شود.</p></div>
</div>
</div></section>
<section class="sk-section sk-section--tight"><div class="sk-wrap">
<div class="sk-band">
<div>
<span class="sk-chip" style="margin-bottom:14px">🎁 کیف پول {{brand}}</span>
<h2>کیف پول را شارژ کنید، سریع‌تر خرید کنید</h2>
<p>با شارژ کیف پول، پرداخت سفارش‌ها یک‌کلیکی انجام می‌شود و تاریخچه تراکنش‌ها در حساب کاربری می‌ماند.</p>
</div>
<div class="sk-hero-actions"><a class="ct-button sk-btn-gold" href="/my-account/my-wallet/">شارژ کیف پول</a><a class="ct-button sk-btn-ghost" href="/my-account/">ورود / ثبت‌نام</a></div>
</div>
</div></section>
<section class="sk-section" id="faq"><div class="sk-wrap" style="max-width:900px">
<div class="sk-center" style="margin-bottom:24px"><span class="sk-eyebrow">سوالات متداول</span><h2 class="sk-title">هر چیزی که باید بدانید</h2></div>
<div class="sk-faq">
<details open><summary>اکانت‌ها اورجینال هستند؟</summary><p>بله. همه اشتراک‌ها از منابع معتبر و رسمی تهیه می‌شوند و پیش از تحویل تست می‌شوند. در طول دوره گارانتی، در صورت بروز مشکل تعویض می‌شوند.</p></details>
<details><summary>زمان تحویل چقدر است؟</summary><p>حداقل ۳ ساعت و حداکثر ۲ روز کاری پس از تایید پرداخت. وضعیت سفارش در بخش «حساب کاربری ← سفارش‌ها» قابل پیگیری است.</p></details>
<details><summary>پشتیبانی چه ساعتی پاسخ می‌دهد؟</summary><p>در ساعات اداری (۹ صبح تا ۱۷) و از طریق تیکت حساب کاربری یا ایمیل. خارج از این بازه پیام شما ثبت می‌شود و در اولین فرصت پاسخ داده می‌شود.</p></details>
<details><summary>تفاوت اکانت اختصاصی و اشتراکی چیست؟</summary><p>در اکانت اختصاصی ایمیل و رمز مال شماست و امکان تغییر رمز دارید؛ در اکانت اشتراکی یک پروفایل شخصی داخل اکانت مشترک در اختیار شماست و رمز توسط پشتیبانی مدیریت می‌شود.</p></details>
<details><summary>روش‌های پرداخت کدام‌اند؟</summary><p>کارت به کارت و درگاه بانکی. می‌توانید کیف پول خود را شارژ کنید و خریدهای بعدی را سریع‌تر انجام دهید.</p></details>
<details><summary>اگر اکانت از کار بیفتد چه می‌شود؟</summary><p>در طول گارانتی، اکانت رایگان تعویض یا تمدید می‌شود؛ کافی است از بخش پشتیبانی تیکت بزنید.</p></details>
</div>
</div></section>
</div>

SKHTML
        ),
        'about' => array(
            'title' => 'درباره ما و تماس',
            'content' => <<<'SKHTML'
<div class='sk-page-hero'><div class='sk-wrap'><span class='sk-chip' style='margin-bottom:14px'>SAM GIFT</span><h1>درباره ما و راه‌های تماس</h1><p>{{brand}} فروشگاه تخصصی اکانت و اشتراک سرویس‌های جهانی است؛ با هدف ساده‌کردن دسترسی به ابزارهای حرفه‌ای دنیا و پشتیبانی فارسی.</p></div></div><div class='sk-wrap'><div class='sk-prose'><h2>ما چه می‌کنیم؟</h2><p>تهیه اکانت و اشتراک سرویس‌های خارجی برای کاربران ایرانی همیشه دردسر داشته است؛ از پرداخت ارزی و محدودیت جغرافیایی تا ریسک خرید از فروشندگان ناشناس. ما این مسیر را ساده، شفاف و امن کرده‌ایم.</p><p>اکنون بیش از ۶۰ محصول در شش دسته‌بندی ارائه می‌شود: هوش مصنوعی، استریم ویدیو، موسیقی، گیمینگ، طراحی و ادیت، بهره‌وری و ابزار. همه سفارش‌ها با زمان تحویل مشخص (حداقل ۳ ساعت و حداکثر ۲ روز کاری)، گارانتی تعویض و پشتیبانی در ساعات اداری ارائه می‌شوند.</p><h2>اصول ما</h2><ul><li><b>اورجینال بودن:</b> هیچ اکانت کرک یا اشتراک آزمایشی فروخته نمی‌شود.</li><li><b>شفافیت قیمت:</b> قیمت هر محصول و هر مدت پیش از خرید مشخص است.</li><li><b>پشتیبانی واقعی:</b> تا پایان دوره اشتراک پاسخگوی شما هستیم.</li><li><b>حریم خصوصی:</b> اطلاعات شما فقط برای انجام سفارش و پشتیبانی استفاده می‌شود.</li></ul><h2>مشخصات صاحب کسب‌وکار</h2><p>نام: {{owner}}<br>آدرس: {{address}}<br>تلفن: <a href='tel:{{phone}}'>{{phone}}</a><br>ایمیل: <a href='mailto:{{email}}'>{{email}}</a></p><h2>راه‌های ارتباط با ما</h2><table><tbody><tr><th>ایمیل پشتیبانی</th><td><a href='mailto:{{email}}'>{{email}}</a></td></tr><tr><th>تلفن</th><td><a href='tel:{{phone}}'>{{phone}}</a></td></tr><tr><th>تیکت پشتیبانی</th><td><a href='/my-account/'>حساب کاربری</a> ← پشتیبانی</td></tr><tr><th>ساعات پاسخ‌گویی</th><td>ساعات اداری، ۹ تا ۱۷ (همه روزهای کاری)</td></tr></tbody></table><p style='color:#5b6478;font-size:14px'>سفارش‌ها به‌صورت خودکار ثبت می‌شوند و پیگیری آن‌ها از بخش حساب کاربری انجام می‌شود.</p><h2>فرم تماس</h2><p>فرم زیر را پر کنید؛ پیام شما به‌همراه ایمیل و شماره تماس ثبت می‌شود و در ساعات اداری پاسخ می‌دهیم.</p><p class="sk-contact-line">پیام: <a href="mailto:{{email}}">{{email}}</a> | تلفن: <span dir="ltr">{{phone}}</span></p><div class='sk-legal'><b>اطلاعات رسمی و اعتماد</b><div class='sk-legal-grid'><div>نام کسب‌وکار: {{brand}}</div><div>صاحب کسب‌وکار: {{owner}}</div><div>تلفن: {{phone}}</div><div>ایمیل: {{email}}</div></div><p style='margin:10px 0 0'>آدرس: {{address}}</p></div></div></div>
SKHTML
        ),
        'faq' => array(
            'title' => 'سوالات متداول',
            'content' => <<<'SKHTML'
<div class='sk-page-hero'><div class='sk-wrap'><span class='sk-chip' style='margin-bottom:14px'>راهنمای خرید</span><h1>سوالات متداول</h1><p>پاسخ پرتکرارترین سوالات درباره خرید اکانت، تحویل، پرداخت، کیف پول و گارانتی.</p></div></div><div class='sk-wrap' style='max-width:900px'><div class='sk-faq' style='margin-bottom:24px'><details open><summary>اکانت‌های {{brand}} اورجینال هستند؟</summary><p>بله. تمام اشتراک‌ها از منابع معتبر تهیه و پیش از تحویل تست می‌شوند. هیچ اکانت کرک یا اشتراک آزمایشی فروخته نمی‌شود.</p></details><details><summary>سفارش چه زمانی تحویل داده می‌شود؟</summary><p>حداقل ۳ ساعت و حداکثر ۲ روز کاری پس از تایید پرداخت. در ساعات اداری سریع‌تر و در تعطیلات ممکن است تا پایان روز کاری بعد طول بکشد.</p></details><details><summary>چطور می‌توانم بین ۱ تا ۱۲ ماه انتخاب کنم؟</summary><p>در صفحه هر محصول، فیلد «مدت اشتراک» را باز کنید و گزینه مورد نظر (۱، ۳، ۶ یا ۱۲ ماه) را انتخاب کنید؛ قیمت به‌صورت خودکار به‌روزرسانی می‌شود.</p></details><details><summary>رمز حساب کاربری را چه کسی انتخاب می‌کند؟</summary><p>خود شما. در فرم ثبت‌نام رمز دلخواه تعیین می‌کنید. در صورت فراموشی رمز، از صفحه «حساب کاربری ← رمز عبور را فراموش کرده‌اید» لینک بازیابی به ایمیل شما ارسال می‌شود.</p></details><details><summary>کیف پول چگونه کار می‌کند؟</summary><p>از بخش «حساب کاربری ← کیف پول» مبلغ دلخواه را شارژ می‌کنید و خریدهای بعدی را با موجودی کیف پول انجام می‌دهید. تاریخچه همه تراکنش‌ها در همان صفحه ذخیره می‌شود.</p></details><details><summary>روش‌های پرداخت چیست؟</summary><p>کارت به کارت و انتقال بانکی. پس از ثبت سفارش، اطلاعات پرداخت در صفحه سفارش و ایمیل شما ارسال می‌شود و پس از تایید رسید، سفارش پردازش می‌شود.</p></details><details><summary>پشتیبانی چه ساعتی پاسخ می‌دهد؟</summary><p>در ساعات اداری (۹ تا ۱۷). از طریق تیکت حساب کاربری، ایمیل {{email}} یا تلفن {{phone}} پیام بگذارید.</p></details><details><summary>گارانتی چگونه کار می‌کند؟</summary><p>اگر در طول دوره اشتراک اکانت از کار بیفتد یا محدودیتی غیر از استفاده نادرست ایجاد شود، اکانت رایگان تعویض یا تمدید می‌شود.</p></details><details><summary>امکان بازگشت وجه وجود دارد؟</summary><p>تا پیش از تحویل، بازگشت وجه کامل انجام می‌شود. پس از تحویل، چون محصول دیجیتال است، بازگشت فقط در صورتی انجام می‌شود که تعویض یا رفع مشکل ممکن نباشد. جزئیات در صفحه <a href='/refund-policy/'>شرایط بازگشت وجه</a> آمده است.</p></details><details><summary>خرید عمده یا سازمانی دارید؟</summary><p>بله. برای خرید تعداد بالا یا پلن‌های تیمی از صفحه <a href='/about/'>درباره ما و تماس</a> پیام بدهید.</p></details></div><div class='sk-prose'><h2>پاسخ خود را پیدا نکردید؟</h2><p>از <a href='/about/'>صفحه تماس</a> یا بخش تیکت حساب کاربری با ما در ارتباط باشید.</p></div></div>
SKHTML
        ),
        'terms' => array(
            'title' => 'قوانین و مقررات',
            'content' => <<<'SKHTML'
<div class='sk-page-hero'><div class='sk-wrap'><span class='sk-chip' style='margin-bottom:14px'>قوانین خرید</span><h1>قوانین و مقررات</h1><p>با ثبت سفارش در {{brand}}، شرایط زیر را می‌پذیرید.</p></div></div><div class='sk-wrap'><div class='sk-prose'><h2>۱. موضوع خدمات</h2><p>{{brand}} ارائه‌دهنده اکانت و اشتراک دیجیتال سرویس‌های شخص ثالث است و نماینده رسمی این سرویس‌ها نیست.</p><h2>۲. ثبت سفارش و قیمت</h2><p>قیمت همه محصولات به تومان و به‌صورت شفاف در صفحه محصول درج می‌شود. برای محصولات چندمدتی، قیمت هر مدت در همان صفحه نمایش داده می‌شود و مبلغ نهایی همان مبلغی است که در لحظه پرداخت می‌بینید.</p><h2>۳. پرداخت و کیف پول</h2><p>پرداخت از طریق کارت به کارت، انتقال بانکی یا موجودی کیف پول انجام می‌شود. شارژ کیف پول فقط برای خرید در همین فروشگاه قابل استفاده است و قابل برداشت نقدی نیست. سفارش‌ها پس از تایید پرداخت پردازش می‌شوند.</p><h2>۴. زمان تحویل</h2><p>تحویل محصولات دیجیتال از طریق حساب کاربری و ایمیل ثبت‌شده انجام می‌شود. زمان تحویل حداقل ۳ ساعت و حداکثر ۲ روز کاری پس از تایید پرداخت است. مسئولیت صحت ایمیل و شماره تماس با خریدار است.</p><h2>۵. حساب کاربری و رمز عبور</h2><p>انتخاب رمز عبور در زمان ثبت‌نام بر عهده مشتری است. در صورت فراموشی رمز، لینک بازیابی به ایمیل ثبت‌شده ارسال می‌شود؛ بنابراین وارد کردن ایمیل صحیح الزامی است.</p><h2>۶. استفاده مجاز</h2><ul><li>اکانت‌های اشتراکی نباید در اختیار افراد خارج از سفارش قرار گیرند.</li><li>تغییر رمز در اکانت‌های اشتراکی ممنوع است و موجب ابطال گارانتی می‌شود.</li><li>فروش مجدد یا اشتراک‌گذاری عمومی اکانت‌ها بدون توافق کتبی مجاز نیست.</li></ul><h2>۷. گارانتی</h2><p>همه محصولات در طول دوره اشتراک گارانتی تعویض دارند. گارانتی در موارد تغییر رمز توسط خریدار، استفاده هم‌زمان بیش از حد مجاز یا نقض قوانین سرویس اصلی اعمال نمی‌شود.</p><h2>۸. پشتیبانی</h2><p>پشتیبانی در ساعات اداری (۹ تا ۱۷) از طریق تیکت حساب کاربری، ایمیل {{email}} و تلفن {{phone}} ارائه می‌شود.</p><h2>۹. تغییر شرایط</h2><p>این قوانین ممکن است به‌روزرسانی شود؛ نسخه معتبر همیشه همین صفحه است.</p></div></div>
SKHTML
        ),
        'refund-policy' => array(
            'title' => 'شرایط بازگشت وجه',
            'content' => <<<'SKHTML'
<div class='sk-page-hero'><div class='sk-wrap'><span class='sk-chip' style='margin-bottom:14px'>سیاست بازگشت</span><h1>شرایط بازگشت وجه</h1><p>شفاف و بدون ابهام: چه زمانی سفارش قابل بازگشت است و چه زمانی نه.</p></div></div><div class='sk-wrap'><div class='sk-prose'><h2>قبل از تحویل محصول</h2><p>اگر سفارش شما هنوز تحویل داده نشده باشد، در هر مرحله می‌توانید انصراف دهید و کل مبلغ پرداختی (یا بازگشت آن به کیف پول) انجام می‌شود. زمان تسویه معمولاً ۲۴ تا ۷۲ ساعت کاری است.</p><h2>بعد از تحویل محصول</h2><p>محصولات این فروشگاه دیجیتال هستند و با تحویل، دسترسی واگذار می‌شود؛ بنابراین اصل بر عدم بازگشت وجه است. در موارد زیر سفارش بررسی و در صورت تایید، تعویض یا بازگشت وجه انجام می‌شود:</p><ul><li>اطلاعات تحویل‌شده از ابتدا نامعتبر یا غیرقابل استفاده باشد.</li><li>محصول با توضیحات صفحه محصول مطابقت نداشته باشد.</li><li>امکان تعویض یا رفع مشکل وجود نداشته باشد.</li></ul><h2>موارد خارج از گارانتی</h2><ul><li>تغییر رمز یا ایمیل اکانت‌های اشتراکی توسط خریدار.</li><li>استفاده هم‌زمان بیش از حد مجاز یا اشتراک‌گذاری اکانت.</li><li>نقض قوانین سرویس اصلی توسط کاربر.</li></ul><h2>فرآیند درخواست</h2><p>از بخش پشتیبانی حساب کاربری، تیکت با موضوع «درخواست بازگشت وجه» ثبت کنید و شماره سفارش و تصویر مشکل را ضمیمه کنید. بررسی حداکثر ۷۲ ساعت کاری زمان می‌برد.</p><p style='margin-top:20px'><a class='ct-button' href='/about/'>ثبت درخواست پشتیبانی</a></p></div></div>
SKHTML
        ),
        'privacy-policy' => array(
            'title' => 'حریم خصوصی',
            'content' => <<<'SKHTML'
<p>در {{brand}} حریم خصوصی شما برای ما جدی است. این صفحه به زبان ساده توضیح می‌دهد چه اطلاعاتی از شما نگه می‌داریم، چرا به آن‌ها نیاز داریم و چه چیزهایی را <strong>هرگز</strong> انجام نمی‌دهیم. هدف ما این است که فقط همان چیزی را بدانیم که برای تحویل سفارش و پشتیبانی لازم است — نه بیشتر.</p>

<h2>خلاصه در یک نگاه</h2>
<ul>
  <li>فقط نام، ایمیل و شماره تماس شما را برای ثبت سفارش و تحویل اکانت نگه می‌داریم.</li>
  <li>اطلاعات کارت بانکی شما در سایت ما ذخیره نمی‌شود؛ پرداخت در درگاه بانکی انجام می‌شود.</li>
  <li>اطلاعات شما فروخته یا در اختیار تبلیغ‌دهندگان قرار نمی‌گیرد.</li>
</ul>

<h2>چه اطلاعاتی نگه می‌داریم؟</h2>
<ul>
  <li><strong>اطلاعات حساب:</strong> نام و نام خانوادگی، ایمیل و شماره تماس. رمز عبور به‌صورت رمزنگاری‌شده (هش) ذخیره می‌شود و برای هیچ‌کس قابل خواندن نیست.</li>
  <li><strong>اطلاعات سفارش:</strong> محصول خریداری‌شده، مبلغ، تاریخ و وضعیت پرداخت، تا بتوانیم سفارش را تحویل دهیم و در صورت نیاز پیگیری کنیم.</li>
  <li><strong>پیام‌های پشتیبانی:</strong> متن تیکت‌ها و پاسخ‌ها، برای اینکه گفت‌وگو را در همان حساب ادامه دهیم.</li>
</ul>

<h2>چرا به این اطلاعات نیاز داریم؟</h2>
<ul>
  <li>تحویل اکانت یا کد فعال‌سازی سفارش و اطلاع‌رسانی وضعیت آن با ایمیل.</li>
  <li>پاسخ به تیکت‌ها و پیگیری سفارش‌های قبلی.</li>
  <li>جلوگیری از سفارش‌های تکراری یا سوءاستفاده و حفظ امنیت حساب شما.</li>
</ul>

<h2>چه کارهایی انجام نمی‌دهیم</h2>
<ul>
  <li>به گوشی، کامپیوتر یا فایل‌های شما دسترسی نداریم و چنین امکانی وجود ندارد.</li>
  <li>به رمز عبور اکانت‌های شخصی شما (گوگل، شبکه‌های اجتماعی و…) دسترسی نداریم؛ فقط اطلاعات اکانتی را که خودمان تحویل می‌دهیم در اختیار شما قرار می‌گیرد.</li>
  <li>اطلاعات شما را نمی‌فروشیم و در اختیار شرکت‌های تبلیغاتی قرار نمی‌دهیم.</li>
  <li>بدون اجازه شما پیامک یا ایمیل تبلیغاتی نمی‌فرستیم؛ ایمیل‌های ما فقط درباره سفارش و حساب کاربری است.</li>
</ul>

<h2>پرداخت</h2>
<p>پرداخت‌ها از طریق درگاه بانکی انجام می‌شود. اطلاعات کارت شما فقط در صفحه بانک وارد می‌شود و در سایت ما ذخیره نمی‌شود. ما فقط نتیجه پرداخت (موفق یا ناموفق) و شماره پیگیری را دریافت می‌کنیم.</p>

<h2>کوکی‌ها</h2>
<p>از کوکی فقط برای کارهای ضروری مثل نگه‌داشتن سبد خرید و ورود به حساب کاربری استفاده می‌کنیم. اگر ترجیح می‌دهید، می‌توانید کوکی‌ها را از تنظیمات مرورگر غیرفعال کنید؛ در این صورت بعضی بخش‌ها (مثل سبد خرید) ممکن است درست کار نکنند.</p>

<h2>اشتراک‌گذاری محدود</h2>
<p>اطلاعات شما تنها در حد لازم با این مراجع به اشتراک گذاشته می‌شود: درگاه پرداخت (برای تأیید تراکنش) و ارائه‌دهنده سرویس (برای ساخت اکانت خریداری‌شده). در صورت درخواست قانونی مراجع ذی‌صلاح نیز ممکن است ملزم به ارائه اطلاعات باشیم.</p>

<h2>نگهداری و امنیت</h2>
<ul>
  <li>ارتباط شما با سایت با HTTPS رمزنگاری می‌شود.</li>
  <li>دسترسی به اطلاعات سفارش‌ها فقط برای تیم پشتیبانی مجاز است.</li>
  <li>سوابق سفارش‌ها برای پشتیبانی و امور مالی نگه‌داری می‌شود و پس از پایان دوره لازم حذف یا بی‌نام می‌شود.</li>
</ul>

<h2>حقوق شما</h2>
<p>هر زمان می‌توانید از صفحه «حساب کاربری» اطلاعات خود را ببینید و ویرایش کنید. برای حذف حساب یا اصلاح اطلاعات، یک تیکت در بخش «تیکت‌های پشتیبانی» ثبت کنید یا به ایمیل زیر پیام بدهید؛ در کمتر از ۷۲ ساعت بررسی می‌کنیم.</p>

<h2>تماس با ما</h2>
<p>ایمیل: <a href="mailto:{{email}}">{{email}}</a><br>تلفن: <a href="tel:{{phone}}">{{phone}}</a></p>

<p><em>این صفحه ممکن است با تغییر خدمات به‌روزرسانی شود؛ تاریخ آخرین بازبینی در پایین صفحه قابل مشاهده است.</em></p>
SKHTML
        ),
        'cart' => array(
            'title' => 'سبد خرید',
            'content' => <<<'SKHTML'
<!-- wp:woocommerce/cart -->
<div class="wp-block-woocommerce-cart alignwide is-loading"><!-- wp:woocommerce/filled-cart-block -->
<div class="wp-block-woocommerce-filled-cart-block"><!-- wp:woocommerce/cart-items-block -->
<div class="wp-block-woocommerce-cart-items-block"><!-- wp:woocommerce/cart-line-items-block -->
<div class="wp-block-woocommerce-cart-line-items-block"></div>
<!-- /wp:woocommerce/cart-line-items-block -->

<!-- wp:woocommerce/product-collection {"queryId":0,"query":{"perPage":3,"pages":1,"offset":0,"postType":"product","order":"asc","orderBy":"title","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"featured":false,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":3,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/cross-sells","hideControls":["filterable"],"queryContextIncludes":["collection"]} -->
<div class="wp-block-woocommerce-product-collection"><!-- wp:pattern {"slug":"woocommerce/cart-cross-sells-message"} /-->

<!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"imageSizing":"thumbnail"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:post-title {"textAlign":"center","isLink":true,"style":{"spacing":{"margin":{"bottom":"0.75rem","top":"0"}},"typography":{"lineHeight":"1.4"}},"fontSize":"medium","__woocommerceNamespace":"woocommerce/product-collection/product-title"} /-->

<!-- wp:woocommerce/product-price {"textAlign":"center","fontSize":"small"} /-->

<!-- wp:woocommerce/product-button {"textAlign":"center","fontSize":"small"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>

<!-- /wp:woocommerce/cart-items-block -->

<!-- wp:woocommerce/cart-totals-block -->
<div class="wp-block-woocommerce-cart-totals-block"><!-- wp:woocommerce/cart-order-summary-block -->
<div class="wp-block-woocommerce-cart-order-summary-block"><!-- wp:woocommerce/cart-order-summary-heading-block -->
<div class="wp-block-woocommerce-cart-order-summary-heading-block"></div>
<!-- /wp:woocommerce/cart-order-summary-heading-block -->

<!-- wp:woocommerce/cart-order-summary-coupon-form-block -->
<div class="wp-block-woocommerce-cart-order-summary-coupon-form-block"></div>
<!-- /wp:woocommerce/cart-order-summary-coupon-form-block -->

<!-- wp:woocommerce/cart-order-summary-subtotal-block -->
<div class="wp-block-woocommerce-cart-order-summary-subtotal-block"></div>
<!-- /wp:woocommerce/cart-order-summary-subtotal-block -->

<!-- wp:woocommerce/cart-order-summary-fee-block -->
<div class="wp-block-woocommerce-cart-order-summary-fee-block"></div>
<!-- /wp:woocommerce/cart-order-summary-fee-block -->

<!-- wp:woocommerce/cart-order-summary-discount-block -->
<div class="wp-block-woocommerce-cart-order-summary-discount-block"></div>
<!-- /wp:woocommerce/cart-order-summary-discount-block -->

<!-- wp:woocommerce/cart-order-summary-shipping-block -->
<div class="wp-block-woocommerce-cart-order-summary-shipping-block"></div>
<!-- /wp:woocommerce/cart-order-summary-shipping-block -->

<!-- wp:woocommerce/cart-order-summary-taxes-block -->
<div class="wp-block-woocommerce-cart-order-summary-taxes-block"></div>
<!-- /wp:woocommerce/cart-order-summary-taxes-block --></div>
<!-- /wp:woocommerce/cart-order-summary-block -->

<!-- wp:woocommerce/cart-express-payment-block -->
<div class="wp-block-woocommerce-cart-express-payment-block"></div>
<!-- /wp:woocommerce/cart-express-payment-block -->

<!-- wp:woocommerce/proceed-to-checkout-block -->
<div class="wp-block-woocommerce-proceed-to-checkout-block"></div>
<!-- /wp:woocommerce/proceed-to-checkout-block -->

<!-- wp:woocommerce/cart-accepted-payment-methods-block -->
<div class="wp-block-woocommerce-cart-accepted-payment-methods-block"></div>
<!-- /wp:woocommerce/cart-accepted-payment-methods-block --></div>
<!-- /wp:woocommerce/cart-totals-block --></div>
<!-- /wp:woocommerce/filled-cart-block -->

<!-- wp:woocommerce/empty-cart-block -->
<div class="wp-block-woocommerce-empty-cart-block"><!-- wp:pattern {"slug":"woocommerce/cart-empty-message"} /-->

<!-- wp:spacer {"height":"40px"} -->
<div aria-hidden="true" class="wp-block-spacer" style="height:40px"></div>
<!-- /wp:spacer -->

<!-- wp:pattern {"slug":"woocommerce/cart-new-in-store-message"} /-->

<!-- wp:woocommerce/product-new {"columns":4,"rows":1} /--></div>
<!-- /wp:woocommerce/empty-cart-block --></div>
<!-- /wp:woocommerce/cart -->
SKHTML
        ),
    ),
);
