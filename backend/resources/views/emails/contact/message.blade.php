<!DOCTYPE html>
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <meta name="color-scheme" content="light">
    <title>New contact message · {{ $storeName }}</title>
    <style>
        @media only screen and (max-width: 620px) {
            .container { width: 100% !important; }
            .px { padding-left: 20px !important; padding-right: 20px !important; }
        }
    </style>
</head>
<body style="margin:0; padding:0; background-color:#eef1ea; font-family:Arial, Helvetica, sans-serif; color:#0b1d36;">
{{-- Inbox preview text --}}
<div style="display:none; max-height:0; overflow:hidden; opacity:0;">New message from {{ $contact->name ?? 'a visitor' }} · {{ $contact->subject ?? 'Contact form submission' }}</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef1ea;">
    <tr>
        <td align="center" style="padding:32px 12px;">
            <table role="presentation" class="container" width="600" cellpadding="0" cellspacing="0" border="0" style="width:600px; max-width:600px; background-color:#ffffff; border:1px solid #e6e6e6;">

                {{-- Header with Logo --}}
                <tr>
                    <td align="center" style="background-color:#0b1d36; padding:28px 24px;">
                        @php
                            $frontendUrl = config('app.frontend_url') ?: 'https://gulmaria.com';
                            $logoUrl = rtrim($frontendUrl, '/') . '/gulmariya-logo-no-collection.svg';
                        @endphp
                        <img src="{{ $logoUrl }}" 
                             alt="{{ $storeName }}" 
                             width="200" 
                             style="display:block; width:200px; max-width:100%; height:auto; border:0; outline:none; text-decoration:none;">
                    </td>
                </tr>

                {{-- Status badge + heading --}}
                <tr>
                    <td class="px" align="center" style="padding:36px 40px 8px;">
                        <span style="display:inline-block; padding:6px 16px; border-radius:999px; background-color:#ea580c; color:#ffffff; font-size:12px; font-weight:bold; letter-spacing:1.5px; text-transform:uppercase;">NEW MESSAGE</span>
                        <h1 style="margin:20px 0 12px; font-family:Georgia, 'Times New Roman', serif; font-size:26px; line-height:1.3; font-weight:normal; color:#0b1d36;">New contact message</h1>
                        <p style="margin:0 0 10px; font-size:15px; line-height:1.6; color:#374151;">You have received a new message from your website contact form.</p>
                        <p style="margin:0; font-size:13px; color:#6b7280;">Received on {{ $contact->created_at?->format('d M Y, h:i A') ?? 'just now' }}</p>
                    </td>
                </tr>

                {{-- Contact Information Card --}}
                <tr>
                    <td class="px" style="padding:24px 40px 0;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#eef1ea;">
                            @if (filled($contact->name))
                            <tr>
                                <td width="50%" style="padding:16px 18px; vertical-align:top;">
                                    <p style="margin:0; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Customer Name</p>
                                    <p style="margin:4px 0 0; font-size:16px; font-weight:bold; color:#0b1d36;">{{ $contact->name }}</p>
                                </td>
                                @if (filled($contact->email))
                                <td width="50%" style="padding:16px 18px; vertical-align:top;">
                                    <p style="margin:0; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Email Address</p>
                                    <p style="margin:4px 0 0; font-size:14px;"><a href="mailto:{{ $contact->email }}" style="color:#0b1d36; text-decoration:none;">{{ $contact->email }}</a></p>
                                </td>
                                @endif
                            </tr>
                            @endif
                            @if (filled($contact->phone) || filled($contact->subject))
                            <tr>
                                @if (filled($contact->phone))
                                <td width="50%" style="padding:0 18px 16px; vertical-align:top;">
                                    <p style="margin:0; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Phone Number</p>
                                    <p style="margin:4px 0 0; font-size:14px; color:#0b1d36;"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact->phone) }}" style="color:#0b1d36; text-decoration:none;">{{ $contact->phone }}</a></p>
                                </td>
                                @endif
                                @if (filled($contact->subject))
                                <td width="50%" style="padding:0 18px 16px; vertical-align:top;">
                                    <p style="margin:0; font-size:11px; letter-spacing:1px; text-transform:uppercase; color:#6b7280;">Subject</p>
                                    <p style="margin:4px 0 0; font-size:14px; color:#0b1d36;">{{ $contact->subject }}</p>
                                </td>
                                @endif
                            </tr>
                            @endif
                        </table>
                    </td>
                </tr>

                {{-- Message Content --}}
                <tr>
                    <td class="px" style="padding:28px 40px 0;">
                        <p style="margin:0 0 10px; font-size:12px; font-weight:bold; letter-spacing:1.5px; text-transform:uppercase; color:#0b1d36;">Message</p>
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border:2px solid #e6e6e6; border-radius:8px;">
                            <tr>
                                <td style="padding:20px; font-size:15px; line-height:1.7; color:#374151; white-space:pre-line;">{{ $contact->message ?? 'No message provided.' }}</td>
                            </tr>
                        </table>
                    </td>
                </tr>

                {{-- Action Button --}}
                <tr>
                    <td class="px" align="center" style="padding:32px 40px;">
                        <table role="presentation" cellpadding="0" cellspacing="0" border="0">
                            <tr>
                                <td style="background-color:#0b1d36;">
                                    <a href="mailto:{{ $contact->email }}" style="display:inline-block; padding:14px 34px; font-size:13px; font-weight:bold; letter-spacing:1.5px; text-transform:uppercase; color:#ffffff; text-decoration:none;">Reply to {{ $contact->name ?? 'Customer' }}</a>
                                </td>
                            </tr>
                        </table>
                        @if ($adminUrl)
                        <p style="margin:12px 0 0; font-size:12px; color:#6b7280;">
                            Or <a href="{{ $adminUrl }}/messages" style="color:#0b1d36; text-decoration:none; font-weight:bold;">view all messages in admin panel</a>
                        </p>
                        @endif
                    </td>
                </tr>

                {{-- Support Footer --}}
                <tr>
                    <td class="px" align="center" style="padding:24px 40px; background-color:#eef1ea; border-top:1px solid #e6e6e6;">
                        <p style="margin:0 0 6px; font-size:14px; font-weight:bold; color:#0b1d36;">Quick Actions</p>
                        <p style="margin:0; font-size:13px; line-height:1.7; color:#374151;">
                            Reply to this email to answer {{ $contact->name ?? 'the customer' }} directly.
                            <br>Their email will automatically receive your response.
                        </p>
                    </td>
                </tr>

                {{-- Footer --}}
                <tr>
                    <td align="center" style="padding:22px 24px; background-color:#0b1d36;">
                        <p style="margin:0 0 6px; font-size:12px; color:#cbd5e1;">
                            This email was sent from the contact form on your website
                        </p>
                        <p style="margin:0; font-size:11px; color:#cbd5e1;">&copy; {{ date('Y') }} {{ $storeName }}. All rights reserved.</p>
                        <p style="margin:6px 0 0; font-size:11px; color:#94a3b8;">
                            You're receiving this because a visitor submitted the contact form on {{ parse_url(config('app.frontend_url'), PHP_URL_HOST) ?? $storeName }}.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
