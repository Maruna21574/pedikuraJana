<?php
/** Výchozí doplňující dotazy ke službám (po úpravě služby v adminu platí dotazy zadané tam). */
// Doplňující časté dotazy: u každé služby 2 specifické + 2 společné (z údajů uvedených na webu)
$moreFaq = [
    'pristrojova-pedikura' => [
        ['Mohu přijít s gel lakem z jiného salonu?', 'Ano, gel lak šetrně odstraním. Cenu odstranění najdete v ceníku.'],
        ['Je ošetření příjemné?', 'Pracuji šetrně a s jemnými brusnými nástavci. Pokud vám cokoli nebude příjemné, stačí mi říct a postup upravím.'],
    ],
    'gel-lak' => [
        
        ['Jaké odstíny jsou k dispozici?', 'K dispozici je široká škála odstínů – od nenápadných nude tónů až po výrazné barvy.'],
        ['Jak dlouho gel lak vydrží?', 'Díky vytvrzení v lampě vydrží nehty upravené po dlouhou dobu. Skutečná výdrž závisí na stavu nehtu a péči.'],
    ],
    'kuri-oka-otlaky' => [
        
        ['Je ošetření šetrné?', 'Ano, pracuji šetrně a postup vždy přizpůsobuji stavu pokožky. Pokud vám cokoli nebude příjemné, dejte mi vědět.'],
        ['Poradíte mi i s domácí péčí?', 'Ano, po ošetření vám doporučím vhodné přípravky, aby výsledek vydržel co nejdéle.'],
    ],
    'mykogen-podopharm' => [
        ['Jaké přípravky používáte?', 'Pracuji s profesionální řadou PODOPHARM Therapy, která je určena k péči o problematické nehty a pokožku chodidel.'],
        ['Jak vypadá první návštěva?', 'Nejprve zhodnotím stav nehtu a okolní pokožky, poté navrhnu ošetření i plán domácí péče na míru.'],
        ['Kolik ošetření stojí?', 'Cenu a postup domluvíme po posouzení stavu.'],
    ],
    'ortonyxie' => [
        ['Je ortonyxie chirurgický zákrok?', 'Ne. Ortonyxie je neinvazivní metoda, která zarůstající nehet šetrně vede do správného tvaru bez chirurgického zákroku.'],
        ['Jaké možnosti ošetření nabízíte?', 'Tamponádu, tejpování, Sulci Protector, B/S sponu nebo drátovou sponu Naspan Platinium. Podle stavu nehtu zvolím nejvhodnější řešení.'],
        
    ],
    'test-na-dermatofyty' => [
        ['Jak test probíhá?', 'Šetrně odeberu vzorek z nehtu a rychlý test vyhodnotím na přítomnost dermatofytů. Podle výsledku vám doporučím další postup.'],
        ['Kolik test stojí?', 'Cenu a postup domluvíme po posouzení stavu.'],
        ['Co když je výsledek pozitivní?', 'Doporučím vám další postup a vhodnou péči. Při podezření na onemocnění je vždy vhodné konzultovat lékaře.'],
    ],
    'domaci-pece' => [
        ['Jaké přípravky doporučujete?', 'V salonu pracuji s profesionální kosmetikou PODOPHARM Therapy – krémy, oleje a čističe vhodné i pro náročnou pokožku chodidel.'],
        ['Jak často mám o chodidla pečovat doma?', 'Klíčová je pravidelnost. Jednoduchý režim domácí péče nastavíme společně podle stavu vaší pokožky a nehtů.'],
    ],
];
$commonFaq = [
    ['Jak se objednám?', 'Volný termín si vyberete online v rezervaci a potvrzení vám přijde e-mailem. Objednat se můžete i telefonicky nebo zprávou.'],
    ['Jak probíhá platba?', 'Platba probíhá v salonu. Aktuální ceny najdete v ceníku.'],
];
return [$moreFaq, $commonFaq];
