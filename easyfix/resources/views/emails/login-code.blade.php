<x-email-layout subject="Your EasyFix verification code">
    <h2 style="margin: 0 0 16px; color: #111827; font-size: 20px; font-weight: 600;">
        Your verification code
    </h2>

    <p style="margin: 0 0 20px; color: #374151; font-size: 15px; line-height: 1.6;">
        Enter this code on EasyFix to continue. It expires in 10 minutes.
    </p>

    <p style="margin: 0 0 24px; padding: 16px; background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; text-align: center; color: #1d4ed8; font-size: 32px; font-weight: 700; letter-spacing: 8px;">
        {{ $code }}
    </p>

    <p style="margin: 0; color: #6b7280; font-size: 13px; line-height: 1.6;">
        If you did not ask for this code, you can ignore this email. Never share the code with anyone; EasyFix staff will not ask for it.
    </p>
</x-email-layout>
