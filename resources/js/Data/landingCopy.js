/**
 * Centralized Vlaams B2B landing page copy for Knooppunt Hub.
 * Pure JS objects rendered via Vue templates (never use v-html).
 */

export const META_COPY = {
    title: 'Knooppunt Hub — Vaste vakmensen en chauffeurs C/CE uit uw regio',
    description:
        'Werkende dakwerkers, techniekers en chauffeurs bereiken binnen 25 km via Meta en Google, filteren zonder pdf-cv en rechtstreeks opvolgen via sms en klantenportaal.',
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
    eyebrow: 'BOUW, TECHNIEK & TRANSPORT',
    headlineLine1: 'Vaste vakmensen en chauffeurs C/CE uit uw regio.',
    headlineLine2: 'Zonder interimmarge of contract van 6\u00A0maanden.',
    subtitle:
        'Werkende dakwerkers, techniekers en chauffeurs zitten niet op VDAB met een pdf-cv. Wij bereiken hen binnen 25 km rond uw zaak via gerichte online campagnes (Meta of Google), filteren in 45 seconden op ervaring en rijbewijs, en sturen hun nummer meteen naar uw gsm.',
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
        'U bepaalt zelf uw maandbudget',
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
                'Knooppunt Hub synchroniseert aanvragen uit Meta Lead Ads, Google Ads en uw mobiele formulieren rechtstreeks met één klantenportaal: filteren zonder cv, sms-alarm bij elke aanvraag en opvolging in één klik.',
        },
        {
            code: '03',
            title: 'Open boekhouding vanaf dag één',
            description:
                'U bepaalt zelf het maandelijkse advertentiebudget voor Meta of Google. In uw portaal ziet u exact wat elke kandidaat kost en wisselt u vlot van kanaal.',
        },
    ],
};

export const SHOWCASE_COPY = {
    eyebrow: 'HET SYSTEEM IN DE PRAKTIJK',
    headingLine1: 'Wat er gebeurt zodra een vakman',
    headingLine2: 'op uw advertentie tikt.',
    subtitle:
        'Wie binnen het uur belt, spreekt de kandidaat nog voor een concurrent hem vastlegt. Klik door de 4 stappen hieronder.',
    steps: [
        {
            id: 1,
            code: '01',
            shortLabel: 'Vragen',
            title: 'Kandidaat rondt 3 vragen af op gsm',
            summary:
                'Geen pdf-cv dat niemand op zijn telefoon heeft staan. Enkel ervaring, rijbewijs, regio en telefoonnummer.',
        },
        {
            id: 2,
            code: '02',
            shortLabel: 'Sms',
            title: 'Direct sms-alarm op uw gsm',
            summary:
                'U staat op de werf of zit op de baan. U krijgt meteen een sms met de 3 antwoorden en een directe belknop.',
        },
        {
            id: 3,
            code: '03',
            shortLabel: 'Portaal',
            title: 'Opvolgen in 1 klik',
            summary:
                'Geen wachtwoorden onthouden. Via uw persoonlijke link zet u de kandidaat op \'Gebeld\', \'Gesprek\' of \'Aangenomen\'.',
        },
        {
            id: 4,
            code: '04',
            shortLabel: 'Rapport',
            title: 'Live zicht op kost per kandidaat & weekrapport',
            summary:
                'Geen zwarte doos. U volgt realtime uw advertentie-uitgaven (Meta of Google), kost per kandidaat en krijgt elke maandag een helder weekrapport van de voorbije week.',
        },
    ],
    previews: {
        step1: {
            headerLeft: 'Mobiele werkenbij-aanvraag',
            status: 'Nieuwe aanvraag',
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
            status: 'Sms verzonden naar gsm',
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
            status: 'Kandidatenoverzicht',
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
            headerLeft: 'Klantenportaal · Weekrapport',
            status: 'Live budgetoverzicht',
            metrics: [
                { label: 'Advertentie-uitgaven', value: '€ 412', highlight: false },
                { label: 'Gekwalificeerde kandidaten', value: '11', highlight: false },
                { label: 'Kost per kandidaat', value: '€ 37,45', highlight: true },
            ],
            logTitle: 'Maandagrapport · Overzicht voorbije week',
            logEntry:
                'Maandag 08:00 — Weekrapport voorbije week verstuurd: 11 kandidaten binnengekomen, 4 gesprekken ingepland, gemiddeld € 37,45 per aanvraag.',
        },
    },
    footnote:
        'Illustratief voorbeeld op basis van een fictief bouwbedrijf (Bouwbedrijf De Vos, Roeselare).',
};

export const PROCESS_COPY = {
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
                'Wij schrijven de advertenties in helder West-Vlaams, koppelen uw eigen advertentieaccount (Meta en/of Google) en zetten uw mobiele werkenbij-pagina live.',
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
        setupFeeEur: 750,
        monthlyAgencyFeeEur: 950,
        monthlyMediaBudgetEur: 500,
    },
    results: {
        netSavingLabel: 'Indicatieve nettobesparing',
        interimColumnTitle: 'Totale kost via interimkantoor',
        knooppuntColumnTitle: 'Directe loonkost (1,70x) + Knooppunt Hub',
        knooppuntColumnMeta: '€ 750 opstart + 2 mnd campagne/functie (€ 950/mnd fee + € 500/mnd mediabudget)',
        barTitle: 'Totale periodiekost: Interim vs. Knooppunt Hub',
    },
    footnote:
        'Indicatief rekenmodel op basis van 160 werkuren/maand, directe loonkost (1,70x, excl. sectorale zegels/premies PC 124), € 750 eenmalige opstart en gemiddeld 2 maanden actieve campagne per vacature (€ 950/mnd fee + € 500/mnd mediabudget). Exclusief btw.',
};

export const PRICING_COPY = {
    eyebrow: 'TARIEVEN',
    headingLine1: 'Heldere opstart en vaste maandprijs.',
    headingLine2: 'Geen langlopend contract.',
    subtitle:
        'Geen plaatsingsfee per aanwerving en geen halfjaarcontract. U ziet vooraf wat de opstart kost, wat onze maandelijkse begeleiding kost en welk mediabudget u rechtstreeks inzet.',
    management: {
        badge: 'CAMPAGNEBEHEER & PORTAAL',
        price: '€ 950 / maand',
        priceNote: 'Excl. btw · maandelijks opzegbaar',
        setupTitle: '+ € 750 eenmalige opstart & campagnebouw',
        setupDetail:
            'opmaak werkenbij-pagina zonder cv, advertenties voor Meta en/of Google, koppeling van uw accounts en activatie van uw portaal',
        features: [
            'Opmaak van advertenties (Meta en/of Google) en mobiele werkenbij-pagina zonder cv',
            'Sms-melding en opvolglijst per kandidaat in uw eigen portaal',
            'Wekelijkse bijsturing en helder maandagrapport van uw aanvragen',
            'Maandelijks opzegbaar (7 dagen voor de volgende maand)',
        ],
        ctaLabel: 'Plan kennismaking →',
        ctaHref: '#contact',
    },
    mediaBudget: {
        badge: 'MEDIABUDGET (META EN/OF GOOGLE)',
        price: '€ 400 – € 600 / maand',
        priceNote: 'U bepaalt en beheert zelf het maandbudget',
        description:
            'U bepaalt zelf hoeveel klikbudget u maandelijks inzet via Meta, Google of beide in uw eigen account — zonder verborgen toeslag.',
        features: [
            'U kiest zelf het kanaal (Meta, Google of allebei) en het maandbudget',
            '100% van uw mediabudget gaat naar zichtbaarheid in uw regio',
            'Wij rekenen geen toeslag of commissie op uw advertentiekosten',
            'U blijft altijd eigenaar van uw advertentieaccounts en data',
        ],
        ctaLabel: 'Bereken uw besparing ↑',
        ctaHref: '#calculator',
    },
    agreement: {
        title: 'Realistische inschatting vooraf',
        description:
            'Tijdens een eerste gesprek bekijken we eerlijk of er in uw regio voldoende vakmensen bereikbaar zijn voor de gezochte functie. Levert de eerste maand onvoldoende reactie op, dan kan u zonder opzegvergoeding stoppen voor de volgende maand ingaat.',
    },
};

export const FAQ_COPY = {
    eyebrow: 'VRAGEN',
    heading: 'Vragen die elke zaakvoerder eerst stelt.',
    subtitle: 'Geen kleine lettertjes. Staat uw vraag er niet tussen? Bel ons rechtstreeks.',
    items: [
        {
            question: 'Werken Meta en Google echt voor ervaren dakwerkers en chauffeurs CE?',
            answer: 'Ja, precies omdat we niet op één paard wedden. Vakmensen met een vaste job bereiken we ’s avonds via lokale Meta-campagnes; wie actief ander werk zoekt, vangen we op via Google Zoeken. In uw Knooppunt Hub-portaal ziet u welk kanaal het best oplevert en schakelen we vlot bij.',
        },
        {
            question: 'Hoe werkt de koppeling met Meta Lead Ads en Google Ads, en hoe filteren jullie?',
            answer: 'Knooppunt Hub werkt officieel met Meta Lead Ads (via Meta’s leads_retrieval API), Google Ads én onze mobiele werkenbij-pagina zonder cv. In plaats van vage open vragen gebruikt elke campagne 3 gerichte selectievragen (zoals rijbewijs C/CE, jaren ervaring en woonplaats binnen 25 km). Elke aanvraag wordt realtime gesynchroniseerd met uw portaal en direct doorgestuurd via sms.',
        },
        {
            question: 'Hoe werkt het advertentiebudget en wie bepaalt wat ik uitgeef?',
            answer: 'U bepaalt vooraf volledig zelf uw maandbudget in uw advertentieaccount (Meta of Google), zonder verborgen marge of verrassingen. Zo gaat 100% van het afgesproken mediabudget naar lokaal bereik in uw regio en kan u het budget op elk moment aanpassen of pauzeren.',
        },
        {
            question: 'Garanderen jullie ook dat ik effectief iemand aanneem?',
            answer: 'Nee — elk bureau dat aanwervingen garandeert zonder uw loonvoorwaarden en bedrijfscultuur te kennen, verkoopt praatjes. Voor we starten maken we een realistische inschatting van de bereikbaarheid in uw regio. U krijgt realtime zicht op elke aanvraag en elke euro mediabudget, en levert de eerste maand onvoldoende reactie op, dan kan u zonder opzegvergoeding stoppen voor de volgende maand ingaat.',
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
    eyebrow: 'KENNISMAKING',
    headingLine1: '15 minuten aan tafel of aan de lijn.',
    headingLine2: 'Geen verkooppraatje.',
    paragraph:
        'We bekijken samen welke vacatures vandaag openstaan in uw regio, wat dat u nu kost aan interim of gemiste werven, en tonen u live hoe het portaal en de werkenbij-pagina werken.',
    secondaryCtaLabel: 'Bel rechtstreeks',
    emailCopyLabel: 'Kopieer e-mailadres',
    emailCopiedLabel: 'E-mail gekopieerd',
    formTitle: 'Stuur uw aanvraag rechtstreeks door',
    formSubtitle: 'Laat uw gegevens achter — u ontvangt binnen één werkdag een reactie.',
    fields: {
        ownerNameLabel: 'Uw naam',
        ownerNamePlaceholder: 'Bijv. Marc De Vos',
        companyNameLabel: 'Bedrijfsnaam',
        companyNamePlaceholder: 'Bijv. Bouwbedrijf De Vos BV',
        phoneLabel: 'Gsm of telefoon',
        phonePlaceholder: 'Bijv. +32 470 12 34 56',
        emailLabel: 'E-mailadres (optioneel)',
        emailPlaceholder: 'info@uwbedrijf.be',
        cityLabel: 'Regio / gemeente (optioneel)',
        cityPlaceholder: 'Bijv. Roeselare, Kortrijk, Gent',
        notesLabel: 'Je vraag of aanvraag',
        notesPlaceholder:
            'Vertel iets meer over uw bedrijf, uw situatie of welke vakmensen/chauffeurs u vandaag zoekt.',
    },
    submitLabel: 'Verstuur aanvraag →',
    submittingLabel: 'Bezig met versturen...',
    privacyNote: 'Uw gegevens worden uitsluitend gebruikt om uw aanvraag te beantwoorden.',
    resetLabel: 'Nog een bericht sturen',
    agendaTitle: 'Wat we in 15 minuten overlopen',
    agendaItems: [
        {
            code: '01',
            title: 'Uw openstaande vacature & straal',
            detail: 'We bekijken welke profielen u zoekt en binnen welke regio rond uw depot kandidaten haalbaar zijn.',
        },
        {
            code: '02',
            title: 'Korte demo van portaal en aanvraagstroom',
            detail: 'We tonen u op uw scherm hoe een kandidaat zonder cv reageert en hoe u alle aanvragen en uitgaven in één portaal opvolgt.',
        },
        {
            code: '03',
            title: 'Concrete startdatum (5 tot 7 werkdagen)',
            detail: 'U beslist nadien zelf of en wanneer u start — geen verplichtingen en geen halfjaarcontract.',
        },
    ],
};

export const FOOTER_COPY = {
    description:
        'Directe wervingsmarketing en eigen rekruteringsportaal voor bouw-, techniek- en transportbedrijven in West-Vlaanderen en Vlaanderen.',
    detailsHeading: 'Bedrijfsgegevens',
    contactHeading: 'Contact & Compliance',
    privacyLabel: 'Privacyverklaring',
    dataDeletionLabel: 'Gegevensverwijdering',
    rightsLabel: 'Alle rechten voorbehouden.',
};
