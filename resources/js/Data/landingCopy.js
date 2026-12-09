/**
 * Centralized Vlaams B2B landing page copy for Knooppunt Hub.
 * Pure JS objects rendered via Vue templates (never use v-html).
 */

export const META_COPY = {
    title: 'Knooppunt Hub — Vaste vakmensen en chauffeurs C/CE uit uw regio',
    description:
        'Werkende dakwerkers, techniekers en chauffeurs bereiken binnen 25 km via Meta, filteren zonder pdf-cv en rechtstreeks opvolgen via sms en klantenportaal.',
};

export const NAV_COPY = {
    links: [
        { label: 'Aanpak', href: '#aanpak' },
        { label: 'Rekenvoorbeeld', href: '#calculator' },
        { label: 'Prijzen', href: '#prijzen' },
        { label: 'FAQ', href: '#faq' },
    ],
    loginLabel: 'Inloggen',
    ctaLabel: 'Plan kennismaking',
    ctaHref: '#contact',
};

export const HERO_COPY = {
    eyebrow: 'WEST-VLAANDEREN · BOUW, TECHNIEK & TRANSPORT',
    headlineLine1: 'Vaste vakmensen en chauffeurs C/CE uit uw regio.',
    headlineLine2: 'Zonder interimmarge of contract van 6\u00A0maanden.',
    subtitle:
        'Werkende dakwerkers, techniekers en chauffeurs zitten niet op VDAB met een pdf-cv. Wij bereiken hen binnen 25 km rond uw zaak via Meta, filteren in 45 seconden op ervaring en rijbewijs, en sturen hun nummer meteen naar uw gsm.',
    primaryCta: {
        label: 'Plan 15 min kennismaking →',
        href: '#contact',
    },
    secondaryCta: {
        label: 'Bekijk hoe het werkt ↓',
        href: '#live-systeem',
    },
    facts: [
        'Maandelijks opzegbaar (7 dagen)',
        'Ad-budget rechtstreeks op uw Meta-kaart',
    ],
    cardHeader: 'VOORBEELD · KANDIDAAT OP GSM',
    tracks: {
        bouw: {
            id: 'bouw',
            tabLabel: 'Bouw & Techniek',
            adTag: 'Vast contract · PC 124',
            adTitle: 'Gezocht: Dakwerker (vast contract) · Regio Roeselare',
            adSubtitle: 'Geen cv nodig — beantwoord 3 vragen in 45 seconden',
            imageUrl:
                'https://images.unsplash.com/photo-1635424709870-cdc6e64f0e20?auto=format&fit=crop&w=900&q=75',
            imageAlt: 'Dakwerkers aan het werk op een hellend dak',
            criteria: [
                {
                    id: 'ervaring',
                    label: 'Ervaring',
                    value: '5+ jaar op hellend of plat dak',
                },
                {
                    id: 'rijbewijs',
                    label: 'Rijbewijs',
                    value: 'Rijbewijs B (eigen vervoer tot depot)',
                },
                {
                    id: 'woonplaats',
                    label: 'Woonplaats',
                    value: 'Binnen 15 km van Roeselare',
                },
            ],
        },
        transport: {
            id: 'transport',
            tabLabel: 'Transport C/CE',
            adTag: 'Dagritten · PC 140.03',
            adTitle: 'Gezocht: Chauffeur CE (dagritten) · Regio Kortrijk',
            adSubtitle: 'Geen cv nodig — beantwoord 3 vragen in 45 seconden',
            imageUrl:
                'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=900&q=75',
            imageAlt: 'Vrachtwagen onderweg voor dagritten in West-Vlaanderen',
            criteria: [
                {
                    id: 'rijbewijs',
                    label: 'Rijbewijs & attest',
                    value: 'Rijbewijs CE + geldige Code 95',
                },
                {
                    id: 'ervaring',
                    label: 'Ervaring',
                    value: '3+ jaar nationaal / Benelux transport',
                },
                {
                    id: 'woonplaats',
                    label: 'Woonplaats',
                    value: 'Binnen 25 km van Kortrijk',
                },
            ],
        },
    },
    submitButton: 'Verstuur aanvraag (zonder cv)',
    confirmationTitle: 'Aanvraag verzonden — sms-alert verstuurd naar zaakvoerder',
    confirmationLinkLabel: 'Bekijk de opvolging hieronder ↓',
    confirmationResetLabel: 'Opnieuw bekijken',
    cardFootnote: 'Interactief voorbeeld van de mobiele werkenbij-pagina',
};

export const BRAND_COPY = {
    code: '01',
    eyebrow: 'DE REALITEIT OP DE VLOER',
    headingLine1: 'Een lege camion of stilstaande werf kost meer dan een campagne.',
    headingLine2: 'Toch betalen KMO’s nog altijd de hoofdprijs aan interim.',
    paragraphs: [
        'Wie vandaag een ervaren metser, elektricien of chauffeur CE zoekt via klassieke jobboards, vist in dezelfde kleine vijver van actief werkzoekenden. Ondertussen rekent een interimkantoor al snel 2,05x tot 2,10x het brutoloon — ruim € 2.100 per maand bovenop het loon van één arbeider — zonder garantie dat hij blijft.',
        'Knooppunt Hub draait dat model om. Wij combineren gerichte lokale campagnes in West-Vlaanderen met eigen rekruteringssoftware. U betaalt geen opstartkost van € 5.000, zit niet vast aan een halfjaarcontract en bouwt uw eigen database van kandidaten uit de streek.',
    ],
    pillars: [
        {
            code: '01',
            title: 'Passieve vakmensen binnen 25 km',
            description:
                'We tonen uw vacature aan mensen die vandaag al het werk doen bij een collega in de regio, maar openstaan voor beter materiaal, dichter bij huis of een vast contract.',
        },
        {
            code: '02',
            title: 'Eigen software, geen losse spreadsheets',
            description:
                'Knooppunt Hub synchroniseert uw Meta Lead Ads rechtstreeks met een eigen klantenportaal: formulieren zonder cv, sms-alarm bij elke aanvraag en opvolging in één klik.',
        },
        {
            code: '03',
            title: 'Open boekhouding vanaf dag één',
            description:
                'Uw advertentiebudget gaat rechtstreeks van uw eigen kaart naar Meta. In uw portaal ziet u exact wat elke kandidaat kost en wat wij elke week hebben uitgevoerd.',
        },
    ],
};

export const SHOWCASE_COPY = {
    code: '02',
    eyebrow: 'HET SYSTEEM IN DE PRAKTIJK',
    headingLine1: 'Wat er gebeurt zodra een vakman',
    headingLine2: 'op uw advertentie tikt.',
    subtitle:
        'Wie binnen het uur belt, spreekt de kandidaat nog voor een concurrent hem vastlegt. Klik door de 4 stappen hieronder.',
    steps: [
        {
            id: 1,
            code: '01',
            title: 'Kandidaat rondt 3 vragen af op gsm',
            summary:
                'Geen pdf-cv dat niemand op zijn telefoon heeft staan. Enkel ervaring, rijbewijs, regio en telefoonnummer.',
        },
        {
            id: 2,
            code: '02',
            title: 'Direct sms-alarm op uw gsm',
            summary:
                'U staat op de werf of zit op de baan. U krijgt meteen een sms met de 3 antwoorden en een directe belknop.',
        },
        {
            id: 3,
            code: '03',
            title: 'Opvolgen in 1 tik via Magic Link',
            summary:
                'Geen wachtwoorden onthouden. Via uw persoonlijke link zet u de kandidaat op \'Gebeld\', \'Gesprek\' of \'Aangenomen\'.',
        },
        {
            id: 4,
            code: '04',
            title: 'Live zicht op kost per kandidaat & weeklog',
            summary:
                'Geen zwarte doos. U volgt realtime uw Meta-uitgaven, kost per kandidaat en ons wekelijks logboek met aanpassingen.',
        },
    ],
    previews: {
        step1: {
            headerLeft: 'Mobiele werkenbij-aanvraag',
            status: 'NIEUWE AANVRAAG · 00:00s',
            candidate: 'Tom Vermeulen — Dakwerker',
            details: [
                { label: 'Ervaring', value: '6 jaar ervaring' },
                { label: 'Rijbewijs', value: 'Rijbewijs B' },
                { label: 'Regio', value: 'Woont op 11 km (Izegem)' },
                { label: 'Privacy', value: 'AVG-toestemming geregistreerd' },
            ],
            bottomStatusLeft: 'Telefoonnummer geverifieerd · Izegem',
            bottomStatusRight: 'Klaar voor sms-alarm',
        },
        step2: {
            headerLeft: 'Sms naar zaakvoerder · Bouwbedrijf De Vos',
            status: 'SPEED-TO-LEAD · SMS ALERT',
            message:
                'Nieuwe kandidaat Dakwerker: Tom Vermeulen (Izegem, 11 km). 6j ervaring, rijbewijs B.',
            callButton: 'Bel Tom nu (0472 84 •• ••)',
            secondaryButton: 'Open fiche zonder wachtwoord',
            previewNote: 'Voorbeeldweergave · rechtstreekse belknop op uw gsm',
            bottomStatusLeft: 'Sms-aflevering bevestigd',
            bottomStatusRight: 'Opvolging binnen 24 uur aanbevolen',
        },
        step3: {
            headerLeft: 'Kandidatenopvolging · Knooppunt Hub',
            status: 'KLANTENPORTAAL · PIPELINE',
            columns: [
                { label: 'Nieuw', count: '2' },
                { label: 'Gebeld', count: '4' },
                { label: 'Gesprek gepland', count: '2' },
                { label: 'Aangenomen', count: '1', highlight: true },
            ],
            activeCard: 'Tom Vermeulen — Gebeld om 12:14 · Afspraak vrijdag 16:00 op depot',
            retentionNote:
                'Afgewezen kandidaten worden automatisch na 30 dagen gewist volgens de Belgische AVG-regels.',
        },
        step4: {
            headerLeft: 'Klantenportaal · Budget & Weeklog',
            status: 'Rechtstreeks op uw Meta-kaart',
            metrics: [
                { label: 'Meta-uitgaven', value: '€ 412', highlight: false },
                { label: 'Gekwalificeerde kandidaten', value: '11', highlight: false },
                { label: 'Kost per kandidaat', value: '€ 37,45', highlight: true },
            ],
            logTitle: 'Wekelijks activiteitenlogboek',
            logEntry:
                'Maandag 08:00 — Nieuwe foto vanaf de werf live gezet; 2 niet-relevante regio’s uitgesloten.',
        },
    },
    footnote:
        'Illustratief voorbeeld op basis van een fictief bouwbedrijf (Bouwbedrijf De Vos, Roeselare).',
};

export const PROCESS_COPY = {
    code: '03',
    eyebrow: 'WERKWIJZE',
    headingLine1: 'Van eerste gesprek tot eerste telefoontjes',
    headingLine2: 'binnen 5 tot 7 werkdagen.',
    steps: [
        {
            code: '01',
            title: 'Aanbod & straal scherpstellen',
            description:
                'We leggen uw troeven vast (loonbarema, uren, eigen camionette, type werven) en bakenen een straal van 15 tot 25 km af rond uw depot.',
        },
        {
            code: '02',
            title: 'Campagne & werkenbij-pagina live',
            description:
                'Wij schrijven de advertenties in helder West-Vlaams, koppelen uw eigen Meta-advertentieaccount en zetten uw mobiele werkenbij-pagina live.',
        },
        {
            code: '03',
            title: 'Directe opvolging via gsm & portaal',
            description:
                'Elke kandidaat die zijn nummer achterlaat, komt realtime in uw Knooppunt Hub-portaal en op uw gsm. U belt binnen 24 uur terug.',
        },
        {
            code: '04',
            title: 'Wekelijkse bijsturing & AVG-conformiteit',
            description:
                'Elke week sturen we advertenties bij op kost per gesprek. Afgewezen kandidaten worden automatisch na 30 dagen gewist conform de Belgische AVG/GDPR-regels.',
        },
    ],
};

export const CALCULATOR_COPY = {
    code: '04',
    eyebrow: 'REKENVOORBEELD',
    headingLine1: 'Wat kost een openstaande plek via interim',
    headingLine2: 'over meerdere maanden?',
    description:
        'Vergelijk de totale kost van klassieke uitzendarbeid over meerdere maanden met rechtstreekse aanwerving na gemiddeld 2 maanden actieve Knooppunt Hub-campagne.',
    sectorLabel: 'Sector kiezen',
    sectors: [
        {
            id: 'bouw',
            label: 'Bouw & Techniek (PC 124)',
            interimMultiplier: 2.05,
        },
        {
            id: 'transport',
            label: 'Transport C/CE (PC 140.03)',
            interimMultiplier: 2.1,
        },
    ],
    sliders: {
        hourlyWage: {
            label: 'Brutouurloon vakman',
            min: 18,
            max: 25,
            step: 0.5,
            defaultValue: 19.5,
        },
        workers: {
            label: 'Aantal openstaande functies',
            min: 1,
            max: 5,
            step: 1,
            defaultValue: 2,
        },
        months: {
            label: 'Tewerkstellingsduur via interim',
            min: 6,
            max: 12,
            step: 1,
            defaultValue: 6,
        },
    },
    constants: {
        monthlyHoursPerWorker: 160,
        directEmployerMultiplier: 1.7,
        campaignMonthsPerWorker: 2,
        monthlyAgencyFeeEur: 950,
        monthlyMetaBudgetEur: 500,
    },
    results: {
        netSavingLabel: 'Indicatieve nettobesparing',
        interimColumnTitle: 'Totale kost via interimkantoor',
        knooppuntColumnTitle: 'Directe loonkost (1,70x) + Knooppunt Hub',
        knooppuntColumnMeta: '2 mnd campagne/functie (€ 950/mnd fee + € 500/mnd Meta)',
        barTitle: 'Totale periodiekost: Interim vs. Knooppunt Hub',
    },
    footnote:
        'Indicatief rekenmodel op basis van 160 werkuren/maand, directe loonkost (1,70x, excl. sectorale zegels/premies PC 124) en gemiddeld 2 maanden actieve campagne per vacature (€ 950/mnd fee + € 500/mnd Meta-budget). Exclusief btw.',
};

export const PRICING_COPY = {
    code: '05',
    eyebrow: 'TARIEVEN & GARANTIE',
    headingLine1: 'Vaste maandprijs.',
    headingLine2: 'Geen 6 maanden lock-in.',
    subtitle:
        'U blijft omdat uw agenda met sollicitatiegesprekken volloopt, niet omdat u vastzit aan een halfjaarcontract.',
    pilot: {
        badge: 'FOUNDING PILOT · EERSTE 3 KMO’S',
        price: '€ 495 – € 750',
        priceNote: 'eenmalige startmaand (daarna € 850/mnd)',
        description:
            'Omdat we voor elke pilootklant aparte advertentiecreaties op de werf of op depot uitwerken, starten we met maximaal 3 West-Vlaamse KMO’s (€ 495 voor klant #1, € 650 voor #2, € 750 voor #3; de standaard setup van € 1.250 valt volledig weg) in ruil voor een korte referentie bij resultaat.',
        features: [
            'Volledige Meta-campagne + mobiele werkenbij-pagina zonder cv',
            'Eigen Knooppunt Hub-portaal + sms-alerts bij elke aanvraag',
            'Wekelijks activiteitenlogboek en maandagrapport',
            'Maandelijks opzegbaar (7 dagen opzegtermijn)',
        ],
        ctaLabel: 'Vraag pilotplek aan →',
        ctaHref: '#contact',
    },
    standard: {
        badge: 'STANDAARD TRAJECT',
        price: '€ 950 / maand',
        priceNotePrefix: '+ ',
        priceNoteAmount: '€ 1.250',
        priceNoteSuffix: ' eenmalige setup',
        description:
            'Voor bouw-, installatie- en transportbedrijven die structureel eigen vakmensen of chauffeurs willen aantrekken zonder tussenpersonen.',
        features: [
            'Maandelijks opzegbaar (7 dagen opzegtermijn voor de volgende maand)',
            'Campagnebeheer, advertentieteksten & visuele creaties inbegrepen',
            'Onbeperkt aantal gebruikers in uw klantenportaal',
            'Volledige AVG/GDPR-afhandeling en automatische dataretentie (30 dagen)',
        ],
        ctaLabel: 'Plan kennismaking →',
        ctaHref: '#contact',
    },
    guarantee: {
        title: 'Tweezijdige prestatiegarantie (SLA)',
        description:
            'Behalen we met uw afgesproken advertentiebudget (vanaf € 400/mnd) geen minimum van 5 gekwalificeerde lokale kandidaten in 30 dagen (of 8+ kandidaten vanaf € 600/mnd)? Dan draaien wij maand 2 aan € 0 agency fee. Enige voorwaarde: u belt elke nieuwe kandidaat binnen 24 uur op.',
    },
    mediaBudgetNote:
        'Transparant mediabudget: uw advertentiebudget (€ 400 – € 600/mnd) betaalt u rechtstreeks met uw eigen kaart aan Meta. Wij rekenen 0% marge door op uw klikbudget.',
};

export const FAQ_COPY = {
    code: '06',
    eyebrow: 'VRAGEN',
    heading: 'Vragen die elke zaakvoerder eerst stelt.',
    subtitle: 'Geen kleine lettertjes. Staat uw vraag er niet tussen? Bel ons rechtstreeks.',
    items: [
        {
            question: 'Werkt Meta (Facebook & Instagram) echt voor ervaren dakwerkers en chauffeurs CE?',
            answer: 'Ja, precies omdat zij niet actief op VDAB zoeken. Een vakman met een vaste job scrolt ’s avonds wél op zijn telefoon. Door hem aan te spreken op concrete zaken — type werven, eigen camionette, uren en loon in zijn eigen streek — reageert hij wél als hij zijn huidig bedrijf beu is.',
        },
        {
            question: 'Hoe werkt de koppeling met Meta Lead Ads en hoe filteren jullie op ervaring?',
            answer: 'Knooppunt Hub werkt officieel met Meta Lead Ads (via Meta’s leads_retrieval API) én onze mobiele werkenbij-pagina. In plaats van vage open vragen gebruikt de campagne 3 gerichte selectievragen (zoals rijbewijs C/CE, jaren ervaring en woonplaats binnen 25 km). Elke aanvraag wordt realtime gesynchroniseerd met uw portaal en direct doorgestuurd via sms.',
        },
        {
            question: 'Waarom betaal ik het advertentiebudget rechtstreeks aan Meta en niet aan jullie?',
            answer: 'Bij veel bureaus betaalt u één pakketprijs en weet u niet hoeveel daarvan naar advertenties gaat en hoeveel in hun zak blijft. Door uw eigen kaart te koppelen in Meta Business Manager gaat 100% van uw mediabudget naar zichtbaarheid, en bent u zelf eigenaar van uw advertentieaccount en data.',
        },
        {
            question: 'Garanderen jullie ook dat ik effectief iemand aanneem?',
            answer: 'Nee — en elk bureau dat aanwervingen garandeert zonder uw loonvoorwaarden te kennen, verkoopt praatjes. Wij garanderen het aantal gekwalificeerde lokale kandidaten met een geldig telefoonnummer (5+ of 8+ per maand, anders maand 2 gratis). Of het klikt op gesprek en qua loon, beslist u zelf.',
        },
        {
            question: 'Hoe zit het met de privacywetgeving (AVG/GDPR) en bewaartermijnen?',
            answer: 'Knooppunt Hub is gebouwd volgens de Belgische GBA/APD-richtlijnen. Kandidaten geven expliciet toestemming bij hun aanvraag. Afgewezen kandidaten worden automatisch na 30 dagen gewist; enkel wie een apart vakje aanvinkt, blijft maximaal 6 tot 12 maanden in uw wervingsreserve.',
        },
        {
            question: 'Hoe snel kunnen we opstarten?',
            answer: 'Na een kort gesprek van 15 minuten en het aanleveren van enkele foto’s van uw werven of wagenpark staat uw campagne en werkenbij-pagina binnen 5 tot 7 werkdagen live.',
        },
    ],
};

export const CONTACT_COPY = {
    code: '07',
    eyebrow: 'KENNISMAKING',
    headingLine1: '15 minuten aan tafel of aan de lijn.',
    headingLine2: 'Geen verkooppraatje.',
    paragraph:
        'We bekijken samen welke vacatures vandaag openstaan in uw regio, wat dat u nu kost aan interim of gemiste werven, en tonen op uw eigen gsm hoe een kandidaat direct binnenkomt.',
    primaryCtaLabel: 'Stuur een e-mail voor een afspraak →',
    secondaryCtaLabel: 'Bel rechtstreeks',
    agendaTitle: 'Wat we in 15 minuten overlopen',
    agendaItems: [
        {
            code: '01',
            title: 'Uw openstaande vacature & straal',
            detail: 'We bekijken welke profielen u zoekt en binnen welke regio rond uw depot kandidaten haalbaar zijn.',
        },
        {
            code: '02',
            title: 'Live sms-test op uw eigen gsm',
            detail: 'U ziet meteen hoe een kwalificatie zonder cv en een Magic Link op uw eigen toestel binnenkomen.',
        },
        {
            code: '03',
            title: 'Concrete startdatum (5 tot 7 werkdagen)',
            detail: 'U beslist nadien zelf of en wanneer u start — geen lock-in en geen opvolgmailings.',
        },
    ],
};

export const FOOTER_COPY = {
    description:
        'Directe wervingsmarketing en Speed-to-Lead infrastructuur voor bouw-, techniek- en transportbedrijven in West-Vlaanderen en Vlaanderen.',
    detailsHeading: 'Bedrijfsgegevens',
    contactHeading: 'Contact & Compliance',
    privacyLabel: 'Privacyverklaring',
    dataDeletionLabel: 'Gegevensverwijdering',
    rightsLabel: 'Alle rechten voorbehouden.',
};
