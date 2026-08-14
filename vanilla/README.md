# MAIIA Website Sales Agent — Vanilla Embed

## Recommended

1. Open `embed.loader.html`
2. Replace `YOUR_PROPERTY_ID`
3. Paste before `</body>`

```javascript
window.MaiiaConfig = {
  propertyId: 'YOUR_PROPERTY_ID',
  zIndex: '9999',
  theme: 'light',
  locale: 'en'
};
```

## Previous install method

`embed.html` remains valid for sites already using it. Prefer `embed.loader.html` for new work.

## Troubleshooting

**Behind footer / sticky bars:** Raise `zIndex` to `99999`.

**Not appearing:** Check Property ID and that the site domain is allowed in MAIIA.
