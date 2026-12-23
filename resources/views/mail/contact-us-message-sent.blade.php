<!DOCTYPE html>
<html lang="lv">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Jauns pieteikums no mājaslapas</title>
    </head>
    <body style="margin: 0; padding: 32px 20px; background-color: #ffffff; color: #111314; font-family: Arial, sans-serif; font-size: 16px; line-height: 1.5">
        <h1 style="margin: 0 0 24px; font-size: 24px; line-height: 1.2">Jauns pieteikums no mājaslapas</h1>
        @foreach ($fields as $label => $value)
            <p style="margin: 0 0 18px">
                <span style="color: #565e63">{{ $label }}:</span>
                <br />
                <strong style="white-space: pre-line">{{ $value }}</strong>
            </p>
        @endforeach
    </body>
</html>
