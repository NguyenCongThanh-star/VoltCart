# Deploying VoltCart on Railway

Railway builds the `Dockerfile` at the repository root and runs it next to a MySQL database.
The image is built from the root (not `CODE/`) because the seeders read `DATA/sample-data/`.

What happens on each start (`deploy/start.sh`):

1. creates the storage folders and the `public/storage` link;
2. `php artisan migrate --force`, retried for up to a minute while the database is still starting;
3. **only if there are no products yet**, `php artisan db:seed --force` (sample data and product images);
4. starts Apache on the port Railway gives.

Later deploys keep the orders, accounts and images created on the site.

## Quick way: the deploy script

`deploy/railway-deploy.ps1` does sections 1 to 3 with the Railway CLI: sign-in (in the browser),
project, MySQL, app service from GitHub, volume, domain, variables (it creates `APP_KEY` and never
prints it), deploy, then waits until the site answers. Run it from the repository root:

```
powershell -ExecutionPolicy Bypass -File deploy\railway-deploy.ps1
```

It can be run again: steps already done are skipped. If the CLI asks a question, press Esc or Enter.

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
| Deploy a new version | Merge into `main` and push. Railway builds it by itself only when its GitHub app can see the repository (railway.com → Account → GitHub). Otherwise run `railway service redeploy --service voltcart --from-source --yes`, or the deploy script again. |
| Reset to the sample data | VoltCart service → **⋮ → Shell** (or `railway ssh`): `cd /app/CODE && php artisan migrate:fresh --seed --force`. This deletes all orders and accounts created on the site. |
| A product image is missing | The volume was not mounted when the data was seeded: check the mount path, then reset as above. |
| 500 error | Read the logs. Most often `APP_KEY` is missing or the `DB_` variables are wrong. |

## 5. Try the image on your own computer (optional)

Needs Docker Desktop running. From the repository root:

```
docker build -t voltcart:local .
docker network create vc-test
docker run -d --name vc-mysql --network vc-test -e MYSQL_ROOT_PASSWORD=testroot -e MYSQL_DATABASE=voltcart mysql:8.4
docker run -d --name vc-app --network vc-test -p 8090:8080 -e APP_KEY=<a key> -e APP_ENV=production -e APP_DEBUG=false -e APP_URL=http://localhost:8090 -e APP_LOCALE=vi -e DB_CONNECTION=mysql -e DB_HOST=vc-mysql -e DB_DATABASE=voltcart -e DB_USERNAME=root -e DB_PASSWORD=testroot -e SESSION_DRIVER=database -e CACHE_STORE=database -e LOG_CHANNEL=stderr voltcart:local
```

Open http://localhost:8090 after about a minute (`docker logs vc-app` shows the progress).
Remove everything with `docker rm -f vc-app vc-mysql` and `docker network rm vc-test`.

## 6. Limits

- No e-mail is sent (as locally).
- Railway's free trial has limited credit; after it the project stops until a plan is chosen.
  Check the pricing page before the demo day.
- The site is public: change the demo account passwords if it stays online after grading.
