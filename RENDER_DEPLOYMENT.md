# Deploying Zahid Telecom & Stationary to Render.com

This repository is fully configured and containerized for deployment on [Render](https://render.com) using Docker, PHP 8.4, Nginx, and Vite.

---

## Quick Deploy Options

### Method A: Web Service via Docker (Recommended & Simplest)

1. **Push your code to GitHub / GitLab**.
2. Log in to [Render Dashboard](https://dashboard.render.com).
3. Click **New +** > **Web Service**.
4. Connect your GitHub/GitLab repository.
5. Configure the service settings:
   - **Name**: `zahid-telecom-and-stationary` (or your preferred name)
   - **Region**: Choose the closest region (e.g. `Singapore` or `Oregon`)
   - **Runtime**: **Docker**
   - **Plan**: **Free** (or Starter)
6. Under **Environment Variables**, add the following:

| Key | Recommended Value | Notes |
| :--- | :--- | :--- |
| `APP_NAME` | `Zahid Telecom & Stationary` | Storefront Brand Name |
| `APP_ENV` | `production` | Enables production mode & caches |
| `APP_DEBUG` | `false` | Disables debug stack traces for security |
| `APP_KEY` | *(Generate via CLI: `php artisan key:generate --show`)* | Base64 application encryption key |
| `APP_URL` | `https://your-service-name.onrender.com` | Your Render public URL |
| `LOG_CHANNEL` | `stderr` | Routes Laravel logs to Render dashboard |
| `DB_CONNECTION` | `sqlite` | Default out-of-the-box database |
| `AUTO_SEED` | `true` | Runs database seeders on initial deployment |

7. Click **Create Web Service**. Render will automatically build the Docker container, compile the Vite frontend, run migrations, and bring the service online!

---

### Method B: Render Blueprint (Infrastructure-as-Code)

1. Ensure [render.yaml](file:///render.yaml) is in the root of your repository.
2. In the Render Dashboard, click **New +** > **Blueprint**.
3. Connect your repository.
4. Render will read `render.yaml`, configure the Docker web service, set the health check to `/up`, and prompt you to enter `APP_KEY` and `APP_URL`.
5. Click **Apply**.

---

## Database Options on Render

### Option 1: SQLite (Zero configuration, Free)
- By default, `DB_CONNECTION=sqlite` will create a database in `database/database.sqlite`.
- **Note on Free Tier**: The container file system resets when sleeping or redeploying.
- To keep your SQLite database persistent across redeployments:
  1. In your Web Service settings on Render, navigate to **Disks**.
  2. Click **Add Disk**:
     - **Name**: `sqlite-storage`
     - **Mount Path**: `/var/www/html/database`
     - **Size**: 1 GB

### Option 2: Render PostgreSQL (Recommended for Production)
1. In Render Dashboard, click **New +** > **PostgreSQL**.
2. Select **Free** (or Starter) and create the database.
3. Copy the **Internal Database URL** (format: `postgres://user:password@host/dbname`).
4. In your Web Service's **Environment Variables**, configure:
   - `DB_CONNECTION`: `pgsql`
   - `DATABASE_URL`: *(paste the Internal Database URL)*

Laravel will automatically connect, migrate, and seed tables in PostgreSQL!

---

## Health Check & Monitoring

- **Health Check Path**: `/up`
- Render will ping `/up` to verify your container is responsive before routing public traffic.
- If anything fails during boot, check the **Logs** tab in your Render dashboard—all PHP-FPM, Nginx, and Artisan output is piped directly there.

---

## Admin Credentials (from DatabaseSeeder)

- **Admin Login URL**: `https://your-service-name.onrender.com/admin/login`
- **Email**: `admin@ztmgadgets.com`
- **Password**: `password` *(Change this in production!)*
