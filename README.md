# Okela STEM Center

## Deploy on Render

The app is PHP 8.3 with MySQL. Render does not provide a managed MySQL database, so provision a MySQL-compatible database with a provider that allows connections from Render. Keep its credentials private.

1. Push this repository to GitHub, then in Render choose **New → Blueprint** and select the repository. Render reads `render.yaml` and creates the Docker web service and its persistent uploads disk.
2. Provide the database connection values when prompted: `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS`. `DB_PORT` defaults to `3306`. If your database requires a custom CA certificate, add it to the service as a Render secret file and set `DB_SSL_CA` to its absolute path.
3. Before opening the site, import `schema.sql` into the database. For example, from a machine with the MySQL client and database network access:

   ```sh
   mysql --host=DB_HOST --port=3306 --user=DB_USER --password DB_NAME < schema.sql
   ```

4. Create the first admin account. Generate a password hash using PHP:

   ```sh
   php -r "echo password_hash(readline('Admin password: '), PASSWORD_DEFAULT), PHP_EOL;"
   ```

   Insert it into the database, replacing the username and hash:

   ```sql
   INSERT INTO admins (username, pass) VALUES ('site-admin', 'PASTE_GENERATED_HASH');
   ```

5. If you have an existing site database, export and import that database instead of starting with an empty one. Existing database records may refer to uploaded files that are not in this repository; re-upload those files through the admin panel after deployment.

The service needs a paid Render web-service plan because persistent disks are not available on the free plan. The blueprint allocates a 1 GB disk at `/var/data`; the container seeds it with the bundled site media on first start, then serves and stores uploads from that disk across deploys. Database hosting and its charges are separate.

### Local Docker check

Build and run the same container locally, providing a reachable MySQL database:

```powershell
docker build -t okela-stem-center .
docker run --rm -p 10000:10000 `
  -e DB_HOST=host.docker.internal `
  -e DB_NAME=okela_stem `
  -e DB_USER=root `
  -e DB_PASS= `
  -v okela-uploads:/var/data `
  okela-stem-center
```

Open `http://localhost:10000`.
