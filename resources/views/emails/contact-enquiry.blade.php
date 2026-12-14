<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Arial, sans-serif; background: #f5f5f5; margin: 0; padding: 20px; }
        .container { max-width: 600px; margin: 0 auto; background: #fff; border-radius: 8px; padding: 40px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        h1 { color: #1a1a1a; font-size: 22px; margin: 0 0 6px; }
        .subtitle { color: #999; font-size: 13px; margin: 0 0 30px; }
        .field { margin-bottom: 20px; }
        .label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #999; margin-bottom: 4px; }
        .value { font-size: 15px; color: #1a1a1a; }
        .description-box { background: #f9f9f9; border-left: 3px solid #2E7D32; padding: 14px 16px; border-radius: 0 6px 6px 0; font-size: 14px; color: #444; line-height: 1.6; }
        .products { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
        .product-tag { background: #e8f5e9; color: #2E7D32; font-size: 13px; font-weight: 600; padding: 4px 10px; border-radius: 20px; }
        .footer { border-top: 1px solid #eee; margin-top: 30px; padding-top: 20px; font-size: 12px; color: #bbb; }
        a { color: #2E7D32; }
    </style>
</head>
<body>
    <div class="container">
        <h1>New Contact Enquiry</h1>
        <p class="subtitle">Received from the Plast India website</p>

        <div class="field">
            <div class="label">Name</div>
            <div class="value">{{ $data['name'] }}</div>
        </div>

        <div class="field">
            <div class="label">Email</div>
            <div class="value"><a href="mailto:{{ $data['email'] }}">{{ $data['email'] }}</a></div>
        </div>

        <div class="field">
            <div class="label">Phone</div>
            <div class="value"><a href="tel:{{ $data['phone'] }}">{{ $data['phone'] }}</a></div>
        </div>

        @if(!empty($selectedProducts))
        <div class="field">
            <div class="label">Products of Interest</div>
            <div class="products">
                @foreach($selectedProducts as $product)
                    <span class="product-tag">{{ $product }}</span>
                @endforeach
            </div>
        </div>
        @endif

        <div class="field">
            <div class="label">Message</div>
            <div class="description-box">{{ $data['description'] }}</div>
        </div>

        <div class="footer">
            &copy; {{ date('Y') }} Plast India. This email was sent from the contact form on your website.
        </div>
    </div>
</body>
</html>
