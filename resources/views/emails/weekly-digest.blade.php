<!DOCTYPE html>
<html lang="nl">

<body
    style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6; max-width: 600px; margin: 0 auto; padding: 20px;">
    <h2 style="color: #1E40AF; margin-bottom: 4px;">Wekelijks resultaatoverzicht</h2>
    <p style="color: #6B7280; margin-top: 0;">{{ $tenantName }} &mdash; afgelopen 7 dagen</p>

    @php
        $sections = $summary['sections'] ?? ['kpis', 'urgent_leads', 'agency_updates'];
        $showKpis = in_array('kpis', $sections, true);
        $showUrgentLeads = in_array('urgent_leads', $sections, true);
        $showAgencyUpdates = in_array('agency_updates', $sections, true);
    @endphp

    @if ($showKpis || $showUrgentLeads)
        <table style="width: 100%; border-collapse: collapse; margin: 20px 0;">
            @if ($showKpis)
                <tr>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;"><strong>Advertentiebudget</strong></td>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;">{{ $summary['spend_formatted'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;"><strong>Nieuwe kandidaten</strong></td>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;">{{ $summary['leads_count'] }}</td>
                </tr>
                <tr>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;"><strong>Gem. kost per lead (CPL)</strong></td>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;">{{ $summary['cpl_formatted'] }}</td>
                </tr>
            @endif
            @if ($showUrgentLeads)
                <tr>
                    <td style="padding: 10px; border: 1px solid #E5E7EB;"><strong>Openstaande nieuwe leads</strong></td>
                    <td
                        style="padding: 10px; border: 1px solid #E5E7EB; color: {{ $summary['unhandled_new_count'] > 0 ? '#DC2626' : '#059669' }};">
                        <strong>{{ $summary['unhandled_new_count'] }}</strong>
                    </td>
                </tr>
            @endif
        </table>
    @endif

    @if ($showAgencyUpdates && count($summary['agency_updates']) > 0)
        <h3 style="margin-top: 24px;">Wat wij deze week voor jou deden</h3>
        <ul>
            @foreach ($summary['agency_updates'] as $update)
                <li>
                    <strong>{{ $update['title'] }}</strong>
                    @if ($update['published_at'])
                        <span style="color: #6B7280;">({{ $update['published_at'] }})</span>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif

    <p style="margin-top: 28px;">
        <a href="{{ $dashboardUrl }}"
            style="background: #1E40AF; color: #FFFFFF; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">
            Open live dashboard
        </a>
    </p>
</body>

</html>