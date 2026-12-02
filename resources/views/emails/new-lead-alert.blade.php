<!DOCTYPE html>
<html lang="nl">

<body style="font-family: Arial, sans-serif; color: #111827; line-height: 1.5;">
    <h2>Nieuwe aanvraag via {{ $lead->source }}</h2>

    <p><strong>Naam:</strong> {{ $lead->full_name }}</p>
    <p><strong>Telefoon:</strong> <a href="tel:{{ $lead->phone }}">{{ $lead->phone }}</a></p>

    @if($lead->email)
        <p><strong>E-mail:</strong> {{ $lead->email }}</p>
    @endif

    @if(!empty($lead->extra_data))
        <h3>Antwoorden:</h3>
        <ul>
            @foreach($lead->extra_data as $key => $value)
                <li><strong>{{ $key }}:</strong> {{ is_array($value) ? implode(', ', $value) : $value }}</li>
            @endforeach
        </ul>
    @endif

    <p style="margin-top: 24px;">
        <a href="{{ $magicUrl }}"
            style="background:#1E40AF; color:#fff; padding:12px 20px; text-decoration:none; border-radius:6px; font-weight:bold;">
            Open fiche &amp; bel nu (zonder wachtwoord)
        </a>
    </p>
</body>

</html>