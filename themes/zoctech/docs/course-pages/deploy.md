# Deploying course changes

Course pages need both packages on the server:

| Package      | Server folder                      | Deploys                                        |
| ------------ | ---------------------------------- | ---------------------------------------------- |
| Theme        | `wp-content/themes/zoctech/`       | Built assets and production `vendor/` included |
| zoctech-core | `wp-content/plugins/zoctech-core/` | Copied as is (no build step)                   |

**Order:** when a change touches both (a new field or section), deploy the **theme first, then the plugin**. The theme
copes with fields the plugin doesn't have yet (they read as empty), and the plugin's new fields only show up in the
edit box.

## Through GitHub Actions (normal route)

Follow [Deployment](../DEPLOYMENT.md). Each repository has its own Deploy workflow: a push to `main` deploys to
staging, and production is a manual run. The workflow builds, uploads to `.<name>.incoming`, swaps it in (keeping
`.<name>.previous`), purges LiteSpeed and checks the site. It **never activates anything**: the first time, activate
**Zoctech Core** under Plugins on each site.

## By hand over SSH (what was used for the first release)

Use this only while the GitHub route isn't available. It follows the same steps as the workflow. The SSH host alias is
the one in `~/.ssh/config` for the Hostinger account. `SITE` is the site's folder under `~/domains/`.

```bash
SITE=suave-mediumturquoise-quetzal-51.hostingersite.com
R=domains/$SITE/public_html/wp-content
WP='/opt/alt/php83/usr/bin/php /usr/local/bin/wp-cli-2.12.0.phar'   # the server's default PHP for the CLI is too old

# 1. Build the theme the way the workflow does (from a clean export of the committed code).
npm run build:prod
B=$(mktemp -d); git archive HEAD | tar -x -C "$B"; cp -R assets/build "$B/assets/"
( cd "$B" && composer install --no-dev --optimize-autoloader --no-interaction --no-scripts -q )
D=$(mktemp -d); rsync -a --exclude-from="$B/.deployignore" "$B/" "$D/zoctech/"

# 2. See what will change on the server (nothing is written).
rsync -rcn --delete --itemize-changes "$D/zoctech/" imet-live:$R/themes/zoctech/

# 3. Upload to .zoctech.incoming, then swap (the old version is kept as .zoctech.previous).
ssh imet-live "cd $R/themes && rm -rf .zoctech.incoming && cp -a zoctech .zoctech.incoming"
rsync -az --delete "$D/zoctech/" imet-live:$R/themes/.zoctech.incoming/
ssh imet-live "cd $R/themes && rm -rf .zoctech.previous && mv zoctech .zoctech.previous && mv .zoctech.incoming zoctech"

# 4. The plugin (from its repo folder).
rsync -az --delete --exclude .git --exclude .DS_Store ../../plugins/zoctech-core/ imet-live:$R/plugins/zoctech-core/
ssh imet-live "cd $R/.. && $WP plugin activate zoctech-core && $WP rewrite flush && $WP litespeed-purge all"

# 5. Smoke test: 200 and no "critical error".
curl -sS -o /dev/null -w '%{http_code}\n' https://$SITE/courses/pmp-certification-training/
```

Roll back the theme:

```bash
ssh imet-live "cd $R/themes && mv zoctech .zoctech.failed && mv .zoctech.previous zoctech && rm -rf .zoctech.failed"
```

Roll back the plugin: deactivate it (`$WP plugin deactivate zoctech-core`), or upload the previous commit the same way.

> Commit and push to GitHub as well. The next Actions deploy ships whatever is on `main` and overwrites a hand
> deploy that isn't there.

## Content isn't deployed

Deploys move code only. Courses are content, so each site keeps its own. After the first deploy to a site, create its
courses there (Courses → Add course).
