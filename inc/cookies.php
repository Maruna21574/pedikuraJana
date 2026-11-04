<?php
/**
 * Cookie lišta a okno s nastavením (styl CookieYes).
 * Volba se ukládá do cookie "jana_consent" (viz assets/js/main.js).
 */
?>
<div class="cc" id="cc-banner" role="dialog" aria-modal="false" aria-labelledby="cc-title" hidden>
    <h2 class="cc__title" id="cc-title">Používáme cookies</h2>
    <p class="cc__text">Web používá jen nezbytné cookies pro svůj provoz. Na stránce Kontakt se zobrazuje mapa Google Maps, jejíž provozovatel může ukládat vlastní cookies. Více v <a href="<?= e(url('cookies')) ?>">zásadách cookies</a>.</p>
    <div class="cc__actions">
        <button class="cc__btn cc__btn--ghost" type="button" data-cc="customize">Více informací</button>
        <button class="cc__btn cc__btn--solid" type="button" data-cc="accept">Rozumím</button>
    </div>
</div>

<div class="cc-modal" id="cc-modal" role="dialog" aria-modal="true" aria-labelledby="cc-modal-title" hidden>
    <div class="cc-modal__box">
        <div class="cc-modal__head">
            <h2 id="cc-modal-title">Nastavení soukromí</h2>
            <button class="cc-modal__close" type="button" data-cc="close" aria-label="Zavřít">×</button>
        </div>
        <div class="cc-modal__body">
            <p>Cookies jsou malé soubory ukládané ve vašem prohlížeči. Web používá jen nezbytné cookies a zobrazuje externí mapu.</p>

            <div class="cc-cat">
                <div class="cc-cat__row">
                    <h3>Nezbytné</h3>
                    <span class="cc-cat__always">Vždy aktivní</span>
                </div>
                <p>Zajišťují základní funkce webu: ochranu formulářů proti zneužití (<code>PHPSESSID</code>) a zapamatování vaší volby cookies (<code>jana_consent</code>).</p>
            </div>

            <div class="cc-cat">
                <div class="cc-cat__row">
                    <h3>Externí obsah</h3>
                    <span class="cc-cat__always">Na stránce Kontakt</span>
                </div>
                <p>Mapa Google Maps se načítá přímo na stránce Kontakt. Při jejím zobrazení se váš prohlížeč připojí k serverům třetí strany, které mohou ukládat vlastní cookies.</p>
            </div>

            <p class="cc-modal__note">Analytické ani reklamní cookies nepoužíváme. Podrobnosti najdete v <a href="<?= e(url('cookies')) ?>">zásadách cookies</a> a <a href="<?= e(url('ochrana-osobnich-udaju')) ?>">ochraně osobních údajů</a>.</p>
        </div>
        <div class="cc-modal__foot">
            <button class="cc__btn cc__btn--solid" type="button" data-cc="accept">Rozumím</button>
        </div>
    </div>
</div>

<button class="cc-revisit" id="cc-revisit" type="button" data-cc="customize" aria-label="Nastavení cookies" hidden>
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.2A9 9 0 1 1 11.8 3a4.5 4.5 0 0 0 5 5 4.5 4.5 0 0 0 4.2 4.2z"/><circle cx="8.5" cy="11" r=".9" fill="currentColor"/><circle cx="12" cy="16" r=".9" fill="currentColor"/><circle cx="15.5" cy="12.5" r=".9" fill="currentColor"/></svg>
</button>
