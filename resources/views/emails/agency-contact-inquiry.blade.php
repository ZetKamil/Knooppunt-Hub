<!DOCTYPE html>
<html lang="nl">

<body style="font-family: Arial, sans-serif; color: #111214; line-height: 1.6; background-color: #F3F1EC; padding: 24px;">
    <div style="max-width: 560px; background: #ffffff; border: 1px solid #d9d6ce; padding: 24px;">
        <h2 style="margin-top: 0; font-size: 20px;">Nieuwe aanvraag via website</h2>

        <p><strong>Bedrijf:</strong> {{ $prospect->company_name }}</p>
        <p><strong>Contactpersoon:</strong> {{ $prospect->owner_name }}</p>
        <p><strong>Telefoon:</strong> <a href="tel:{{ $prospect->phone }}">{{ $prospect->phone }}</a></p>

        @if ($prospect->email)
            <p><strong>E-mail:</strong> <a href="mailto:{{ $prospect->email }}">{{ $prospect->email }}</a></p>
        @endif

        @if ($prospect->city)
            <p><strong>Regio / gemeente:</strong> {{ $prospect->city }}</p>
        @endif

        @if ($prospect->notes)
            <div style="margin-top: 16px; padding-top: 16px; border-top: 1px solid #e5e2da;">
                <p style="margin-bottom: 6px;"><strong>Je vraag of aanvraag:</strong></p>
                <p style="margin-top: 0; white-space: pre-line;">{{ $prospect->notes }}</p>
            </div>
        @endif

        <p style="margin-top: 24px;">
            <a href="{{ route('admin.prospects.index') }}"
               style="display: inline-block; background: #111214; color: #F3F1EC; padding: 10px 18px; text-decoration: none; border-radius: 9999px; font-weight: 600;">
                Bekijk in Knooppunt Hub CRM
            </a>
        </p>
    </div>
</body>

</html>
