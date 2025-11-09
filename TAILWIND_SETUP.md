# Tailwind CSS Setup Guide

## Quick Fix

If Tailwind CSS is not loading, follow these steps:

### Option 1: Development Mode (Recommended for Development)

Run the Vite dev server in a separate terminal:

```bash
npm run dev
```

This will:
- Watch for file changes
- Hot reload CSS/JS
- Serve assets through Vite dev server

**Keep this running while developing!**

### Option 2: Production Build (For Testing Production)

If you want to test the production build:

```bash
npm run build
```

This compiles and minifies all assets.

## Verification

1. **Check if assets are built:**
   ```bash
   ls public/build/assets/
   ```
   You should see `app-*.css` and `app-*.js` files.

2. **Check browser console:**
   - Open browser DevTools (F12)
   - Check Console for any errors
   - Check Network tab to see if CSS/JS files are loading

3. **Verify Vite is running:**
   - In development, you should see Vite HMR (Hot Module Replacement) messages in the terminal
   - The page should auto-refresh when you change CSS/JS files

## Common Issues

### Issue: Styles not applying
**Solution:** 
- Make sure `npm run dev` is running
- Clear browser cache (Ctrl+Shift+R or Cmd+Shift+R)
- Check browser console for 404 errors on CSS/JS files

### Issue: 404 errors on assets
**Solution:**
- Run `npm run build` to generate assets
- Or run `npm run dev` for development mode
- Check that `public/build` directory exists

### Issue: Changes not reflecting
**Solution:**
- Restart the Vite dev server (`npm run dev`)
- Clear Laravel cache: `php artisan config:clear && php artisan view:clear`
- Hard refresh browser (Ctrl+Shift+R)

## Current Configuration

- **Tailwind Version:** 4.0.0
- **Vite Version:** 7.0.7
- **CSS File:** `resources/css/app.css`
- **JS File:** `resources/js/app.js`
- **Build Output:** `public/build/`

## Development Workflow

1. **Terminal 1:** Start Laravel server
   ```bash
   php artisan serve
   ```

2. **Terminal 2:** Start Vite dev server
   ```bash
   npm run dev
   ```

3. **Browser:** Open `http://localhost:8000`

Both servers need to be running for development!

