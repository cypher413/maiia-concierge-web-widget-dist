# MAIIA Concierge - Vanilla Embed

## Installation

1. Open `embed.html` in a text editor
2. Replace `YOUR_PROPERTY_ID` with your Property ID
3. Copy the entire content
4. Paste before `</body>` in your website HTML

## Configuration

```javascript
var config = {
    propertyId: 'YOUR_PROPERTY_ID',  // REQUIRED
    zIndex: '9999',                   // Increase if widget hidden
    theme: 'light',                   // 'light' or 'dark'
    locale: 'en'                      // 'en','sr','de','fr','it','es','ru'
};
```

## Troubleshooting

**Widget behind footer:** Change zIndex to '99999' or '999999'

**Widget not appearing:** Verify Property ID is correct

