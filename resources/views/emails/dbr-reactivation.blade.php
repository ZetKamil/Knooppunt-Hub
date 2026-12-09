<!DOCTYPE html>
<html lang="{{ $marketCode === 'UK' ? 'en' : 'nl' }}">
<body style="font-family: Arial, sans-serif; color: #111827; line-height: 1.6; max-width: 580px; margin: 0 auto; padding: 20px;">
    @if ($marketCode === 'UK')
        <p>Hi {{ $candidateName }},</p>
        <p>
            You previously showed interest in working with <strong>{{ $companyName }}</strong>.
            We currently have an immediate opening for <strong>{{ $jobTitle }}</strong> and wanted to check if you are available.
        </p>
        <p style="margin-top: 24px;">
            <a href="{{ $werkenbijUrl }}"
               style="background: #1E40AF; color: #FFFFFF; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">
                Confirm availability (45 sec — No CV)
            </a>
        </p>
    @else
        <p>Dag {{ $candidateName }},</p>
        <p>
            Je toonde eerder interesse om bij <strong>{{ $companyName }}</strong> te werken.
            We hebben momenteel opnieuw een directe plaats vrij als <strong>{{ $jobTitle }}</strong> en polsen graag of je beschikbaar bent.
        </p>
        <p style="margin-top: 24px;">
            <a href="{{ $werkenbijUrl }}"
               style="background: #1E40AF; color: #FFFFFF; padding: 12px 20px; text-decoration: none; border-radius: 6px; font-weight: bold;">
                Bevestig interesse in 45 sec (geen CV)
            </a>
        </p>
    @endif
</body>
</html>
