# Deploying VoltCart on Railway

Railway builds the `Dockerfile` at the repository root and runs it next to a MySQL database.
The image is built from the root (not `CODE/`) because the seeders read `DATA/sample-data/`.

What happens on each start (`deploy/start.sh`):

1. creates the storage folders and the `public/storage` link;
2. `php artisan migrate --force`;
3. **only if there are no products yet**, `php artisan db:seed --force` (sample data and product images);
4. starts Apache on the port Railway gives.

Later deploys keep the orders, accounts and images created on the site.

## 1. Create the project (once)

1. Sign in to https://railway.com with GitHub.
2. **New Project → Deploy from GitHub repo →** `NguyenCongThanh-star/VoltCart`.
   Railway finds the `Dockerfile` and starts a first build. It fails until the variables below are set;
   that is expected.
3. In the same project: **New → Database → MySQL**. The service is called `MySQL`.
4. Open the VoltCart service → **Settings**:
   - **Source → Branch:** `main` (the submitted version).
   - **Networking → Generate Domain.** Note the address, e.g. `voltcart-production.up.railway.app`.
   - **Deploy → Healthcheck Path:** `/up`.
5. VoltCart service → **Volumes → New Volume**, mount path: `/app/CODE/storage/app/public`
   (product images, including the ones the administrator uploads).

## 2. Variables

VoltCart service → **Variables → Raw Editor**, paste and fill in the two marked values:

```
APP_NAME=VoltCart
APP_ENV=production
APP_DEBUG=false
APP_KEY=<output of: php artisan key:generate --show>
APP_URL=https://<your Railway domain>
APP_LOCALE=vi
APP_FALLBACK_LOCALE=en
TRUSTED_PROXIES=*

DB_CONNECTION=mysql
DB_HOST=${{MySQL.MYSQLHOST}}
DB_PORT=${{MySQL.MYSQLPORT}}
DB_DATABASE=${{MySQL.MYSQLDATABASE}}
DB_USERNAME=${{MySQL.MYSQLUSER}}
DB_PASSWORD=${{MySQL.MYSQLPASSWORD}}

SESSION_DRIVER=database
SESSION_SECURE_COOKIE=true
CACHE_STORE=database
QUEUE_CONNECTION=database
FILESYSTEM_DISK=local
LOG_CHANNEL=stderr
LOG_LEVEL=warning
```

- `APP_KEY`: run `php artisan key:generate --show` in `CODE/` on your own machine and paste the result
  (it starts with `base64:`). It is a secret: keep it only in Railway, never in the repository.
- `${{MySQL....}}` are Railway references to the MySQL service; paste them as they are.
- `TRUSTED_PROXIES=*` makes Laravel trust Railway's proxy, so links use `https` and request limits
  see each visitor's own IP. Do not set it on a machine without a proxy.

Save: Railway redeploys. The first start loads the sample data (about a minute).

## 3. Check

- Open the domain: home page with 8 featured products and their images.
- Log in with the demo accounts from `SETUP.md`, place an order, open `/admin`.
- **Deployments → View logs** shows the start script and Laravel errors (`LOG_CHANNEL=stderr`).

## 4. Common tasks

| Task | How |
|---|---|
| Deploy a new version | Merge into `main` and push; Railway builds it. |
| Reset to the sample data | VoltCart service → **⋮ → Shell** (or `railway ssh`): `cd /app/CODE && php artisan migrate:fresh --seed --force`. This deletes all orders and accounts created on the site. |
| A product image is missing | The volume was not mounted when the data was seeded: check the mount path, then reset as above. |
| 500 error | Read the logs. Most often `APP_KEY` is missing or the `DB_` variables are wrong. |

## 5. Limits

- No e-mail is sent (as locally).
- Railway's free trial has limited credit; after it the project stops until a plan is chosen.
  Check the pricing page before the demo day.
- The site is public: change the demo account passwords if it stays online after grading.
