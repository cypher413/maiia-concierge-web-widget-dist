# MAIIA Website Sales Agent — Developer Kit

Embed the Website Sales Agent on a hotel website. New installs use the CDN loader snippet below.

## Contents

```
.
├── vanilla/
│   ├── embed.loader.html   # Recommended install
│   ├── embed.html          # Previous install method (still works)
│   └── README.md
├── wordpress/
│   ├── mojo-chat-bot.php
│   ├── mojo-chat-bot.legacy-2.3.0.php
│   ├── maiia-concierge-chatbot.zip
│   └── README.md
└── README.md
```

## Recommended install (vanilla)

1. Open `vanilla/embed.loader.html`
2. Set `propertyId` to the ID from MAIIA
3. Paste before `</body>`

```html
<script>
  window.MaiiaConfig = {
    propertyId: 'YOUR_PROPERTY_ID',
    theme: 'light',
    locale: 'en',
    zIndex: '9999'
  };
</script>
<script async src="https://websiteaddon.maiiaconcierge.ai/loader.js"></script>
```

## WordPress

1. Upload `wordpress/maiia-concierge-chatbot.zip` (Plugins → Add New → Upload)
2. Activate → **Settings → MAIIA Concierge**
3. Enter Property ID → Save

## Configuration

| Field | Notes |
|-------|--------|
| `propertyId` | Required — from MAIIA |
| `theme` | `light` or `dark` |
| `locale` | `en`, `sr`, `de`, `fr`, `it`, `es`, `ru` |
| `zIndex` | Raise if the widget sits behind site UI (e.g. `99999`) |

## Previous install method

Sites already using `embed.html` or an older WordPress plugin build continue to work. For new sites, use `embed.loader.html` / plugin v2.4.0+.

## Troubleshooting

**Widget behind other elements:** Increase `zIndex`.

**Widget missing:** Confirm Property ID, browser console, ad blockers, and that the site origin is allowed for the property in MAIIA.

## Support

support@maiiaconcierge.ai
