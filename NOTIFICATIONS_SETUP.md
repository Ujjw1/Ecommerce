# Email & Notification Setup

## Order Confirmation Email

The `OrderConfirmation` email is dispatched **immediately** to the customer after an order is successfully saved.

### Implementation Details:
- **Location:** `app/Http/Controllers/CheckoutController.php` (line 157-166)
- **Trigger:** After order and order items are created
- **Recipient:** Customer email (from authenticated user or guest checkout form)
- **Delivery:** Synchronous (sent immediately)
- **Template:** `resources/views/emails/order-confirmation.blade.php`

### Email Content:
- Order number
- Order date
- Total amount
- Order items with quantities and prices
- Shipping address
- Order notes (if any)

## Admin Order Notification

The `NewOrderNotification` is dispatched to **all admin users** when a new order is placed.

### Implementation Details:
- **Location:** `app/Http/Controllers/CheckoutController.php` (line 168-177)
- **Trigger:** After order is created and customer email is sent
- **Recipients:** All users with `is_admin = true`
- **Delivery:** Queued (for better performance)
- **Channels:** Email + Database

### Notification Content:
- Order number
- Total amount
- Customer name (or "Guest")
- Shipping address
- Link to view order in admin panel

### Database Storage:
Notifications are stored in the `notifications` table for:
- In-app notification display
- Notification history
- Read/unread status tracking

## Migration Required

Run the following migration to create the notifications table:

```bash
php artisan migrate
```

This will create the `notifications` table needed for database notifications.

## Queue Configuration (Optional)

If you want to use queues for better performance:

1. **Configure Queue Driver** in `.env`:
   ```env
   QUEUE_CONNECTION=database
   ```

2. **Create Jobs Table**:
   ```bash
   php artisan queue:table
   php artisan migrate
   ```

3. **Start Queue Worker**:
   ```bash
   php artisan queue:work
   ```

## Testing

### Test Order Confirmation Email:
1. Place an order through checkout
2. Check customer email inbox (or Mailtrap/logs)
3. Verify email contains all order details

### Test Admin Notification:
1. Ensure at least one admin user exists (`is_admin = true`)
2. Place an order
3. Check admin email inbox (or Mailtrap/logs)
4. Verify notification in database:
   ```sql
   SELECT * FROM notifications WHERE type = 'App\Notifications\NewOrderNotification';
   ```

## Error Handling

Both email and notification sending are wrapped in try-catch blocks:
- Errors are logged to `storage/logs/laravel.log`
- Order creation is **not** affected by email/notification failures
- Order is always saved successfully even if notifications fail

## Customization

### Modify Email Template:
Edit `resources/views/emails/order-confirmation.blade.php`

### Modify Notification Content:
Edit `app/Notifications/NewOrderNotification.php` -> `toMail()` method

### Change Notification Channels:
Edit `app/Notifications/NewOrderNotification.php` -> `via()` method
- Available channels: `mail`, `database`, `broadcast`, `slack`, etc.

