<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\CampaignType;
use App\Models\NicheBlueprint;
use Illuminate\Database\Seeder;

/**
 * Seeds 4 production-ready Belgian Flemish Niche Blueprints (Snapshots) for construction and transport.
 */
class NicheBlueprintSeeder extends Seeder
{
    public function run(): void
    {
        $blueprints = [
            [
                'slug' => 'dakwerker',
                'name' => 'Dakwerker (Bouw PC 124)',
                'industry_keywords' => ['dak', 'dakwerker', 'zink', 'epdm', 'hellend', 'plat'],
                'campaign_type' => CampaignType::Recruitment->value,
                'default_hourly_wage_cents' => 1900,
                'default_interim_coeff_bps' => 215,
                'default_interim_saving_cents' => 225_000,
                'werkenbij_template' => [
                    'job_title' => 'Ervaren Dakwerker',
                    'headline' => 'Dakwerker gezocht in regio {{city}} (geen CV nodig)',
                    'subheadline' => 'Werk dicht bij huis met een vaste ploeg bij {{company_name}}.',
                    'primary_color' => '#1E40AF',
                    'benefits' => [
                        'Correct loon volgens PC 124 + bouwzegels',
                        'Vertrek vanuit {{city}} met ingerichte camionette',
                        'Geen interim: meteen vast contract bij goed werk',
                    ],
                    'questions' => [
                        'Met welk type daken heb je ervaring?',
                        'Heb je een rijbewijs B of VCA-attest?',
                        'Wanneer kan je ten vroegste opstarten?',
                    ],
                    'chips' => [
                        ['Hellende daken', 'Platte daken (EPDM/Roofing)', 'Beide'],
                        ['Rijbewijs B + VCA', 'Enkel rijbewijs B', 'Nog te behalen'],
                        ['Onmiddellijk', 'Binnen 2-4 weken', 'Enkel verkennend gesprek'],
                    ],
                ],
                'ad_pack_template' => [
                    'meta_primary_texts' => [
                        "Ervaren dakwerker in regio {{city}}? Stop met verre verplaatsingen. Bij {{company_name}} werk je op mooie werven dicht bij huis, met een vaste ploeg en loon volgens PC 124.\n\nSolliciteer in 45 seconden zonder CV — we bellen je vandaag nog op.",
                        "Zin in nieuw werk op het dak zonder gedoe met interimkantoren? {{company_name}} ({{city}}) zoekt versterking voor hellende en platte daken.\n\nKlik op 'Meer informatie', beantwoord 3 korte vragen en spreek rechtstreeks met de zaakvoerder.",
                        'Vakman op het dak gezocht regio {{city}}! Goed materiaal, correcte verloning en werven binnen de 25 km. Laat je nummer achter (geen CV nodig).',
                    ],
                    'meta_headlines' => [
                        'Dakwerker regio {{city}}',
                        'Vast werk PC 124 — Geen CV',
                        'Direct contact met zaakvoerder',
                    ],
                    'meta_descriptions' => [
                        'Solliciteer mobiel in 45 seconden.',
                        'Vaste ploeg, werven regio {{city}}.',
                    ],
                    'google_headlines' => [
                        'Vacature Dakwerker {{city}}',
                        'Dakwerker Gezocht PC 124',
                        'Solliciteer Zonder CV (45s)',
                        'Vast Contract Bij {{company_name}}',
                        'Werven Regio {{city}}',
                        'Direct Contact Zaakvoerder',
                    ],
                    'google_descriptions' => [
                        'Ervaren dakwerker gezocht in {{city}}. Vast contract PC 124, camionette en vaste ploeg.',
                        'Laat je telefoonnummer achter in 45 seconden zonder CV. Snelle opstart mogelijk.',
                    ],
                    'creative_brief' => [
                        'formats' => ['1080x1080 (Feed)', '1080x1920 (Stories/Reels)', '1200x628 (Link)'],
                        'visual_direction' => 'Echte actiefoto van 2 dakwerkers op hellend/plat dak of bij de bestelwagen met bedrijfslogo. Geen stockfoto’s.',
                        'overlay_text' => 'DAKWERKER GEZOCHT — REGIO {{city}} | PC 124 | GEEN CV NODIG',
                    ],
                ],
                'followup_template' => [
                    'whatsapp_templates' => [
                        'Dag {{candidate_name}}, bedankt voor je sollicitatie als dakwerker bij {{company_name}}. Past het als ik je binnen 15 minuten even opbel?',
                        'Dag {{candidate_name}}, heb je ervaring met EPDM of vooral pannendaken? Laat gerust weten wanneer je even kan bellen.',
                    ],
                    'agency_updates' => [
                        ['title' => 'Werkenbij-funnel & Speed-to-Lead live gezet', 'description' => 'Mobiele sollicitatiepagina zonder CV geactiveerd voor regio {{city}}.'],
                        ['title' => 'Meta Ads Employment campagne gelanceerd', 'description' => '3 lokale advertentievarianten opgestart binnen een straal van 20 km rond {{city}}.'],
                    ],
                ],
                'checklist_template' => [
                    'Partnertoegang Meta Business Manager + 3 werffoto’s ontvangen',
                    'Special Ad Category: EMPLOYMENT gecontroleerd (straal >= 15 km)',
                    'Speed-to-Lead 3-seconden test uitgevoerd op GSM zaakvoerder',
                ],
            ],
            [
                'slug' => 'metser',
                'name' => 'Metser / Ruwbouwarbeider (Bouw PC 124)',
                'industry_keywords' => ['bouw', 'metser', 'ruwbouw', 'aannemer', 'grondwerk', 'beton'],
                'campaign_type' => CampaignType::Recruitment->value,
                'default_hourly_wage_cents' => 1850,
                'default_interim_coeff_bps' => 210,
                'default_interim_saving_cents' => 210_000,
                'werkenbij_template' => [
                    'job_title' => 'Ervaren Metser / Ruwbouw',
                    'headline' => 'Metser gezocht in regio {{city}} (zonder CV)',
                    'subheadline' => 'Bouw mee aan lokale projecten met een hecht team bij {{company_name}}.',
                    'primary_color' => '#B45309',
                    'benefits' => [
                        'Volledige verloning PC 124 + getrouwheidszegels',
                        'Werven in eigen streek rond {{city}}',
                        'Moderne kranen en verzorgd materiaal',
                    ],
                    'questions' => [
                        'Hoeveel jaar ervaring heb je in de ruwbouw?',
                        'Heb je een rijbewijs B of C?',
                        'Wanneer kan je opstarten?',
                    ],
                    'chips' => [
                        ['1-3 jaar', '3-5 jaar', '5+ jaar ervaring'],
                        ['Rijbewijs B', 'Rijbewijs B + BE/C', 'Geen rijbewijs'],
                        ['Direct beschikbaar', 'Binnen 1 maand', 'Eerst kennismaken'],
                    ],
                ],
                'ad_pack_template' => [
                    'meta_primary_texts' => [
                        "Ervaren metser of ruwbouwarbeider in regio {{city}}? {{company_name}} zoekt een vakman die houdt van proper werk en lokale werven.\n\nGeen lange motivatiebrief: beantwoord 3 vragen op je GSM en wij bellen je op.",
                        'Klaar voor een vaste ploeg zonder lange files? Bij {{company_name}} vertrek je vanuit {{city}} naar projecten in de buurt. PC 124 + direct vast contract bespreekbaar.',
                    ],
                    'meta_headlines' => [
                        'Metser gezocht regio {{city}}',
                        'Ruwbouw PC 124 — Geen CV',
                    ],
                    'meta_descriptions' => ['Solliciteer in 45 sec op je smartphone.'],
                    'google_headlines' => [
                        'Vacature Metser {{city}}',
                        'Ruwbouw Vakman PC 124',
                        'Solliciteer Zonder CV',
                    ],
                    'google_descriptions' => ['Metser gezocht bij {{company_name}} in {{city}}. Vast werk in eigen streek.'],
                    'creative_brief' => [
                        'formats' => ['1080x1080 (Feed)', '1080x1920 (Stories/Reels)'],
                        'visual_direction' => 'Foto van nette gevelsteen of ruwbouwwerf met ploeg in werkkledij.',
                        'overlay_text' => 'METSER GEZOCHT — {{city}} | PC 124 | GEEN CV',
                    ],
                ],
                'followup_template' => [
                    'whatsapp_templates' => [
                        'Dag {{candidate_name}}, bedankt voor je aanvraag bij {{company_name}}. Heb je voornamelijk ervaring met gevelsteen of snelbouw?',
                    ],
                    'agency_updates' => [
                        ['title' => 'Ruwbouw-funnel geactiveerd', 'description' => 'Sollicitatiepagina live voor {{company_name}} in regio {{city}}.'],
                    ],
                ],
                'checklist_template' => [
                    '3 foto’s van recente ruwbouwwerven opgeladen',
                    'Special Ad Category: EMPLOYMENT gecontroleerd (straal >= 15 km)',
                ],
            ],
            [
                'slug' => 'chauffeur-ce',
                'name' => 'Chauffeur C / CE (Transport PC 140.03)',
                'industry_keywords' => ['transport', 'chauffeur', 'logistiek', 'vrachtwagen', 'kraan', 'kipper'],
                'campaign_type' => CampaignType::Recruitment->value,
                'default_hourly_wage_cents' => 1750,
                'default_interim_coeff_bps' => 205,
                'default_interim_saving_cents' => 195_000,
                'werkenbij_template' => [
                    'job_title' => 'Chauffeur CE',
                    'headline' => 'Chauffeur C / CE gezocht vanuit {{city}}',
                    'subheadline' => 'Vaste trekker, duidelijke ritten en elke avond thuis bij {{company_name}}.',
                    'primary_color' => '#0F766E',
                    'benefits' => [
                        'Barema PC 140.03 + Arab-vergoeding',
                        'Vaste, goed onderhouden vrachtwagen',
                        'Vertrek vanaf onze depot in {{city}}',
                    ],
                    'questions' => [
                        'Welk rijbewijs en attesten heb je op zak?',
                        'Welk type transport verkies je?',
                        'Op welke afstand woon je van {{city}}?',
                    ],
                    'chips' => [
                        ['CE + Code 95', 'C + Code 95', 'CE + ADR'],
                        ['Nationaal (elke avond thuis)', 'Benelux / Frankrijk', 'Beide mogelijk'],
                        ['< 15 km', '15 - 30 km', '> 30 km'],
                    ],
                ],
                'ad_pack_template' => [
                    'meta_primary_texts' => [
                        "Chauffeur C of CE in regio {{city}}? Rijd met een vaste wagen bij {{company_name}} en kom (bijna) elke avond thuis. PC 140.03 + Arab-vergoeding.\n\nGeen CV nodig — klik door en laat je nummer achter in 45 seconden.",
                        'Op zoek naar een transportbedrijf waar afspraken nageleefd worden? {{company_name}} ({{city}}) zoekt een gemotiveerde chauffeur CE. Direct contact met de planning.',
                    ],
                    'meta_headlines' => [
                        'Chauffeur CE regio {{city}}',
                        'Vaste vrachtwagen — Geen CV',
                    ],
                    'meta_descriptions' => ['PC 140.03 + Arab. Direct contact.'],
                    'google_headlines' => [
                        'Vacature Chauffeur CE {{city}}',
                        'Vaste Wagen PC 140.03',
                        'Solliciteer Zonder CV',
                    ],
                    'google_descriptions' => ['Chauffeur CE gezocht vanuit {{city}} bij {{company_name}}. Correct loon + vaste trekker.'],
                    'creative_brief' => [
                        'formats' => ['1080x1080 (Feed)', '1080x1920 (Stories/Reels)'],
                        'visual_direction' => 'Propere trekker-oplegger van het bedrijf op het terrein in {{city}}.',
                        'overlay_text' => 'CHAUFFEUR CE GEZOCHT — {{city}} | VASTE WAGEN',
                    ],
                ],
                'followup_template' => [
                    'whatsapp_templates' => [
                        'Dag {{candidate_name}}, bedankt voor je sollicitatie als chauffeur bij {{company_name}}. Is je Code 95 en bestuurderskaart momenteel in orde?',
                    ],
                    'agency_updates' => [
                        ['title' => 'Transport-campagne voorbereid', 'description' => 'Kwalificatievragen (CE + Code 95) live gezet voor {{city}}.'],
                    ],
                ],
                'checklist_template' => [
                    'Foto van vrachtwagen/vloot ontvangen',
                    'Special Ad Category: EMPLOYMENT gecontroleerd (straal >= 15 km)',
                ],
            ],
            [
                'slug' => 'elektricien',
                'name' => 'Elektricien / HVAC-Technieker (PC 149.01)',
                'industry_keywords' => ['elektric', 'hvac', 'sanitair', 'loodgieter', 'zonnepanelen', 'techniek'],
                'campaign_type' => CampaignType::Recruitment->value,
                'default_hourly_wage_cents' => 1950,
                'default_interim_coeff_bps' => 215,
                'default_interim_saving_cents' => 240_000,
                'werkenbij_template' => [
                    'job_title' => 'Residentieel / Industrieel Elektricien',
                    'headline' => 'Elektricien gezocht in regio {{city}} (geen CV nodig)',
                    'subheadline' => 'Afwisselende projecten en goed uitgeruste servicewagen bij {{company_name}}.',
                    'primary_color' => '#1D4ED8',
                    'benefits' => [
                        'Aantrekkelijk loon PC 149.01 + maaltijdcheques',
                        'Eigen uitgeruste bestelwagen vanaf thuis',
                        'Geen wachtdienst of verre verplaatsingen buiten {{city}}',
                    ],
                    'questions' => [
                        'Waar ligt jouw voornaamste ervaring?',
                        'Beschik je over een BA4/BA5-attest en rijbewijs B?',
                        'Wanneer ben je beschikbaar voor een kennismaking?',
                    ],
                    'chips' => [
                        ['Residentiële installaties', 'Industrie / Bordenbouw', 'Domotica & Zonnepanelen'],
                        ['Rijbewijs B + BA4/BA5', 'Enkel rijbewijs B', 'Nog in opleiding'],
                        ['Deze week nog', 'Volgende week', 'Binnen een maand'],
                    ],
                ],
                'ad_pack_template' => [
                    'meta_primary_texts' => [
                        "Elektricien of technieker regio {{city}}? Bij {{company_name}} krijg je een eigen ingerichte bestelwagen en werk je aan propere werven in de buurt.\n\nSolliciteer in 45 seconden zonder CV.",
                    ],
                    'meta_headlines' => [
                        'Elektricien regio {{city}}',
                        'Eigen servicewagen — PC 149.01',
                    ],
                    'meta_descriptions' => ['Direct bellen met de zaakvoerder.'],
                    'google_headlines' => [
                        'Vacature Elektricien {{city}}',
                        'Technieker Gezocht PC 149.01',
                    ],
                    'google_descriptions' => ['Elektricien gezocht regio {{city}} bij {{company_name}}.'],
                    'creative_brief' => [
                        'formats' => ['1080x1080 (Feed)', '1080x1920 (Stories/Reels)'],
                        'visual_direction' => 'Technieker bij een nette schakelkast of servicewagen.',
                        'overlay_text' => 'ELEKTRICIEN GEZOCHT — {{city}} | EIGEN WAGEN',
                    ],
                ],
                'followup_template' => [
                    'whatsapp_templates' => [
                        'Dag {{candidate_name}}, bedankt voor je interesse in {{company_name}}. Kan ik je vandaag even bellen om de werven in regio {{city}} te bespreken?',
                    ],
                    'agency_updates' => [
                        ['title' => 'Techniek-funnel live gezet', 'description' => 'Kwalificatie voor elektricien in regio {{city}} geactiveerd.'],
                    ],
                ],
                'checklist_template' => [
                    'Foto van bestelwagen/schakelkast ontvangen',
                    'Special Ad Category: EMPLOYMENT gecontroleerd (straal >= 15 km)',
                ],
            ],
            [
                'slug' => 'hgv-driver-uk',
                'market_code' => 'UK',
                'name' => 'HGV Class 1 / C+E Driver (UK)',
                'industry_keywords' => ['hgv', 'lorry', 'haulage', 'uk driver', 'class 1'],
                'campaign_type' => CampaignType::Recruitment->value,
                'default_hourly_wage_cents' => 1800,
                'default_interim_coeff_bps' => 185,
                'default_interim_saving_cents' => 240_000,
                'werkenbij_template' => [
                    'job_title' => 'HGV Class 1 (C+E) Driver',
                    'headline' => 'HGV Class 1 Drivers Wanted Near {{city}} (60-Sec Apply)',
                    'subheadline' => 'Modern fleet, guaranteed hours, and direct permanent contract with {{company_name}}.',
                    'primary_color' => '#0F172A',
                    'benefits' => [
                        'Competitive hourly rate + overtime & night-out allowance',
                        'Assigned modern tractor unit starting from {{city}} depot',
                        'Permanent PAYE contract — no agency middlemen',
                    ],
                    'questions' => [
                        'Which licence & cards do you currently hold?',
                        'Which shift pattern do you prefer?',
                        'How soon can you start?',
                    ],
                    'chips' => [
                        ['Class 1 (C+E) + CPC + Digi-Tacho', 'Class 2 (C) + CPC', 'ADR Certified'],
                        ['Days (Home every night)', 'Tramping / Nights', 'Flexible'],
                        ['Immediately', '1-2 weeks notice', 'Just exploring'],
                    ],
                ],
                'ad_pack_template' => [
                    'meta_primary_texts' => [
                        "HGV Class 1 driver near {{city}}? Tired of agency shifts? {{company_name}} is hiring permanent drivers directly with assigned modern units and guaranteed hours.\n\nNo CV needed — answer 3 quick questions in 45 seconds and speak directly with our Transport Manager.",
                    ],
                    'meta_headlines' => [
                        'HGV Class 1 Driver — {{city}}',
                        'Permanent PAYE — No CV Needed',
                    ],
                    'meta_descriptions' => ['Apply on mobile in 45 seconds.'],
                    'google_headlines' => [
                        'HGV Class 1 Driver {{city}}',
                        'Permanent PAYE Driver Jobs',
                        'Apply In 45s — No CV',
                    ],
                    'google_descriptions' => ['HGV Class 1 drivers wanted near {{city}} at {{company_name}}. Modern fleet, permanent contract.'],
                    'creative_brief' => [
                        'formats' => ['1080x1080 (Feed)', '1080x1920 (Stories/Reels)'],
                        'visual_direction' => 'Clean branded tractor-trailer unit at the {{city}} yard.',
                        'overlay_text' => 'HGV CLASS 1 DRIVERS WANTED — {{city}} | PERMANENT PAYE',
                    ],
                ],
                'followup_template' => [
                    'whatsapp_templates' => [
                        'Hi {{candidate_name}}, thanks for applying for the HGV role at {{company_name}}. Is your Driver CPC & Digi-Tacho card currently up to date?',
                    ],
                    'agency_updates' => [
                        ['title' => 'UK HGV Recruitment Funnel Live', 'description' => 'Mobile zero-CV funnel and Meta Employment campaign prepared for {{city}}.'],
                    ],
                ],
                'checklist_template' => [
                    'Confirm UK Meta Special Ad Category: EMPLOYMENT (>= 15 miles / 25 km radius)',
                    'Collect 3 fleet photos + test 3-second Speed-to-Lead alert',
                ],
            ],
        ];

        foreach ($blueprints as $data) {
            NicheBlueprint::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }
    }
}
