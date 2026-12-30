<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $forCustomer ? 'Quote confirmation' : 'Quote request' }}</title>
</head>
<body style="margin:0;padding:0;background:#F4F5F0;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#20272D;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#F4F5F0;padding:32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:600px;background:#ffffff;overflow:hidden;border:1px solid #D9DDD4;">
                    <tr>
                        <td style="background:#123B4A;padding:28px 32px;border-top:4px solid #B7E33C;">
                            <p style="margin:0;font-size:12px;letter-spacing:0.14em;text-transform:uppercase;color:#E5DDD2;font-weight:600;">
                                {{ $forCustomer ? 'Quote confirmation' : 'New website enquiry' }}
                            </p>
                            <h1 style="margin:10px 0 0;font-size:24px;line-height:1.3;color:#ffffff;font-weight:700;">
                                @if($forCustomer)
                                    We received your quote request
                                @else
                                    Quote request received
                                @endif
                            </h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 8px;">
                            <p style="margin:0 0 20px;font-size:15px;line-height:1.6;color:#555551;">
                                @if($forCustomer)
                                    Hi {{ $quote['name'] }}, thank you for contacting
                                    <strong style="color:#171717;">{{ $company['name'] }}</strong>.
                                    Here is a copy of the quote details you submitted. We will get back to you soon.
                                @else
                                    A customer submitted a quote request on
                                    <strong style="color:#171717;">{{ $company['name'] }}</strong>.
                                    Full details are below.
                                @endif
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="border-collapse:collapse;">
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;width:34%;font-size:13px;color:#6b6b67;vertical-align:top;">Name</td>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:15px;color:#171717;font-weight:600;">{{ $quote['name'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:13px;color:#6b6b67;vertical-align:top;">Phone</td>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:15px;color:#171717;font-weight:600;">
                                        <a href="tel:{{ preg_replace('/\s+/', '', $quote['phone']) }}" style="color:#123B4A;text-decoration:none;">{{ $quote['phone'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:13px;color:#6b6b67;vertical-align:top;">Email</td>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:15px;color:#171717;font-weight:600;">
                                        <a href="mailto:{{ $quote['email'] }}" style="color:#123B4A;text-decoration:none;">{{ $quote['email'] }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:13px;color:#6b6b67;vertical-align:top;">Subject</td>
                                    <td style="padding:12px 0;border-bottom:1px solid #e4eaf1;font-size:15px;color:#171717;font-weight:600;">{{ $quote['title'] }}</td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 0;font-size:13px;color:#6b6b67;vertical-align:top;">Message</td>
                                    <td style="padding:12px 0;font-size:15px;color:#171717;line-height:1.6;white-space:pre-wrap;">{{ $quote['message'] }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:8px 32px 28px;">
                            <div style="margin-top:12px;padding:16px 18px;background:#F4F5F0;border-left:4px solid #B7E33C;border-radius:0 8px 8px 0;">
                                <p style="margin:0;font-size:13px;line-height:1.5;color:#555551;">
                                    @if($forCustomer)
                                        Need urgent help? Call us anytime on
                                        <strong style="color:#171717;">{{ $company['phone'] }}</strong>
                                        ({{ $company['availability'] }}).
                                    @else
                                        Reply directly to this email or call
                                        <strong style="color:#171717;">{{ $quote['phone'] }}</strong>
                                        to follow up.
                                    @endif
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#123B4A;padding:18px 32px;text-align:center;">
                            <p style="margin:0;font-size:12px;color:#b0b0ad;">
                                {{ $company['name'] }}
                                · {{ $forCustomer ? 'Quote confirmation' : 'Quote request notification' }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
