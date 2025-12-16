# MAIIA Concierge Chatbot - Developer Distribution

This package contains everything needed to embed the MAIIA Concierge AI chatbot on your website.

## Package Contents

```
dist-developers/
├── wordpress/                      # For WordPress websites
│   ├── mojo-chat-bot.php          # Plugin source file
│   └── maiia-concierge-chatbot.zip # Ready to install plugin
│
├── vanilla/                        # For all other websites
│   └── embed.html                  # Embed snippet
│
└── README.md                       # This file
```

---

## WordPress Installation

1. Download `wordpress/maiia-concierge-chatbot.zip`
2. In WordPress admin, go to **Plugins → Add New → Upload Plugin**
3. Select the zip file and click **Install Now**
4. Click **Activate**
5. Go to **Settings → MAIIA Concierge**
6. Enter your **Property ID** (provided by MAIIA)
7. Click **Save Settings**

### Configuration Options

| Setting | Description | Default |
|---------|-------------|---------|
| **Property ID** | Your unique identifier (required) | - |
| **Theme** | Light or Dark mode | Light |
| **Language** | Interface language | English |
| **Z-Index** | Stack order (increase if widget is hidden behind elements) | 9999 |

---

## Vanilla (Non-WordPress) Installation

1. Open `vanilla/embed.html`
2. Copy the entire content
3. Replace `YOUR_PROPERTY_ID` with your Property ID
4. Paste before `</body>` in your HTML

### Minimal Configuration

Only the Property ID is required. The snippet includes default values for all other options.

```javascript
var config = {
    propertyId: 'YOUR_PROPERTY_ID',  // REQUIRED
    zIndex: '9999',                   // Optional
    theme: 'light',                   // Optional
    locale: 'en'                      // Optional
};
```

---

## Troubleshooting

### Widget appears behind other elements
Increase the `zIndex` value. Try `99999` or `999999`.

### Widget not appearing
- Verify your Property ID is correct
- Check browser console for errors
- Ensure no ad-blockers are interfering

---

## Support

For assistance, contact: support@maiiaconcierge.ai

