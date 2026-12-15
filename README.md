# VulnLab — Acme Portal

##  project team

1. Wessam Al-Shatrat
2. Tamer Ali
3. Saif Khataybeh
4. Ahmad Mustafa

## About the project

We built Acme Portal for our MASAR Training Program group project. The
application uses PHP and MariaDB to give each teammate a local environment
for authorized web application testing and reporting.

> **Local use only.** This application contains deliberate vulnerabilities.
> Keep it on your own computer and never expose it to the internet.

## Tested on Windows and Linux

Both platforms passed the database, portal login page and container restart
checks. With the Apache fix in place, both returned `401 Unauthorized` when
credentials were missing and loaded the portal with valid credentials.

- **Windows 11 with WSL 2** passed a fresh Linux container build of
  [archive a19ed08](https://github.com/wessamfadi1/vulnlab/blob/a19ed08/vulnlab.7z)
  using the original Dockerfile and port 8080. Database and authentication
  checks passed before and after restart.
- **Standalone Linux** passed the earlier runtime checks with a modified
  build. The latest Ubuntu job could not start, so the original Dockerfile
  remains unverified on a standalone Linux host.

[See the full test results and limitations](docs/LOCAL_SETUP.md#test-results).

## Run locally

**[Download vulnlab.7z](https://github.com/wessamfadi1/vulnlab/raw/refs/heads/main/vulnlab.7z)** and choose the guide for your computer. Both platforms use the same archive. Git is optional.

| Platform | What to use | Instructions |
| --- | --- | --- |
| Linux | Docker Engine, Compose plugin and 7-Zip | [Linux setup](docs/LOCAL_SETUP.md#linux) |
| Windows | Docker Desktop with WSL 2 and Linux containers, plus 7-Zip | [Windows setup](docs/LOCAL_SETUP.md#windows) |

Extract the archive into a new folder. Open the inner `vulnlab` folder containing
`docker-compose.yml`. Follow the guide to create your own database and browser
passwords before starting Docker Compose. The guide is also inside the archive
at `docs/LOCAL_SETUP.md`.

### Git alternative

If you prefer Git, skip the archive and follow these steps.

1. Start Docker and verify that `docker compose version` works.
2. Clone the project and enter the project folder.

   ```sh
   git clone https://github.com/wessamfadi1/vulnlab.git
   cd vulnlab
   ```

3. Create a file named `.env` beside `docker-compose.yml`. Set
   `LAB_DB_PASSWORD` to a unique random value using the [database setup instructions](docs/LOCAL_SETUP.md#3-set-the-database-password).
4. Run `htpasswd -cB docker/.htpasswd team` once to create a separate
   browser password. If you don't have `htpasswd`, use the
   [Docker alternative](docs/LOCAL_SETUP.md#4-create-the-browser-login).
5. Build the lab and check both services.

   ```sh
   docker compose up -d --build
   docker compose ps
   ```

6. Once `db` is healthy and `web` is running, open
   [Acme Portal](http://127.0.0.1:8080/). Sign in as `team` with the
   password from step 4. The portal login page should appear.

Run `docker compose stop` when finished and `docker compose start` to resume.
Keep both password files and the built web image private.

## Project resources

- [Hardening guide](HARDENING.md)
- [Report guide](REPORT_GUIDE.md)

The public edition omits the answer key and backup configuration files.
Exercises that depend on those backups are unavailable.
