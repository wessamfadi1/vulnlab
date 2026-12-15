# Run Acme Portal locally

Each teammate should use a separate copy on their own computer. The public
project runs PHP and Apache in the `web` container and MariaDB in `db`.
Keep the port bound to `127.0.0.1` and use disposable lab passwords.

The team tested the lab on **Windows 11 and Linux**. See the
[test results](#test-results) for platform details and test coverage.

## 1. Choose your operating system

Download [vulnlab.7z](https://github.com/wessamfadi1/vulnlab/raw/refs/heads/main/vulnlab.7z)
and follow **one** of the two paths below. Both use the same archive.
You can skip the download if you prefer [Git](#2-clone-with-git-instead).
If you've already extracted the archive, open the folder containing
`docker-compose.yml` and skip the extraction commands.

The archive contains the public source and guides. It excludes the answer key,
the original browser password file and the backup credentials. You'll create
your own passwords in steps 3 and 4. Never extract over an existing project.

### Linux

Install [Docker Engine](https://docs.docker.com/engine/install/) and the
[Compose plugin](https://docs.docker.com/compose/install/linux/) for your
distribution. Install [7-Zip](https://www.7-zip.org/download.html) if needed.
Start Docker, then open a terminal. These commands assume the download is
in `~/Downloads` and the destination folder is new.

```bash
docker info
docker compose version
mkdir "$HOME/acme-lab" && cd "$HOME/acme-lab"
7zz x "$HOME/Downloads/vulnlab.7z"
cd vulnlab
ls -a
```

If your package provides `7z`, use `7z x` in place of `7zz x`. Keep the
folder structure intact. Check that you see `docker-compose.yml`, `db`,
`docker` and `src`. Continue with [step 3](#3-set-the-database-password).

### Windows

1. Install [Docker Desktop for Windows](https://docs.docker.com/desktop/setup/install/windows-install/).
   Use the WSL 2 backend with **Linux containers**. Start Docker Desktop
   and wait for the engine to be ready.
2. Install [7-Zip](https://www.7-zip.org/download.html). In File Explorer,
   right-click `vulnlab.7z`, choose **7-Zip → Extract files…**, and select
   a new, empty folder. The archive already contains a `vulnlab` folder.
3. Open the extracted folder containing `docker-compose.yml`. Right-click
   an empty area and choose **Open in Terminal**. Use PowerShell.
4. Check the folder and Docker before continuing.

```powershell
Get-ChildItem -Force
docker info --format '{{.OSType}}'
docker compose version
```

The Docker command should print `linux`. If it prints `windows`, switch
Docker Desktop to Linux containers. If the engine is unreachable, wait for
Docker Desktop to finish starting. Continue with [step 3](#3-set-the-database-password).

## 2. Clone with Git instead

Skip this section if you extracted the archive. With Docker and Git installed,
run these commands in Bash or PowerShell from a folder where you want a new copy.

```sh
git clone https://github.com/wessamfadi1/vulnlab.git
cd vulnlab
```

If you already cloned the public repository, open its folder instead.
The clone contains the source directly, so leave the included archive closed.
Run all remaining commands from the folder containing `docker-compose.yml`.

## 3. Set the database password

Create a plain text file named `.env` beside `docker-compose.yml`. On Windows,
check that the editor didn't add a `.txt` extension. Put this single line in
the file, replacing the placeholder with a random string of at least 24 letters
and digits.

```dotenv
LAB_DB_PASSWORD=REPLACE_WITH_YOUR_RANDOM_VALUE
```

Compose passes this value to both services. You won't enter it in the browser.
Keep the same value while reusing an existing database.

On Linux, you can create the file with `nano .env`. In Windows PowerShell,
use `notepad .env` and select **All files** when saving. Keep the filename
exactly `.env`.

## 4. Create the browser login

Choose a different password for the username `team`. If you have Apache's
`htpasswd` installed, run the following command once.

```sh
htpasswd -cB docker/.htpasswd team
```

Otherwise, use Docker to run the utility. This command works in PowerShell
and Bash from the project folder.

```sh
docker run --rm -it --mount "type=bind,source=${PWD}/docker,target=/auth" httpd:2.4 htpasswd -cB /auth/.htpasswd team
```

Enter the password twice when prompted. Typing may be invisible.
The `-c` option creates or replaces the password file. To change an existing
login, use `-B` instead of `-cB` and rebuild the web service.

Keep `.env` and `docker/.htpasswd` private. The build copies the password
hash into the web image, so keep that image local too.

## 5. Start and verify

```sh
docker compose config --quiet
docker compose up -d --build
docker compose ps
```

The first build downloads images and installs PHP extensions. Wait until
`db` shows `healthy` and `web` shows `Up`. Check that the web port reads
`127.0.0.1:8080->80/tcp`.

**Upgrading an earlier copy?** Replace `docker/vulnlab.conf` with the
updated file from the public project, keeping your local passwords. From
the project folder, run `docker compose up -d --build web`. A restart alone
keeps the old Apache configuration because the image contains that file.

### Verify the browser password

Before signing in, check that Apache rejects a request without credentials.
Use your chosen port if you changed 8080.

**Linux**

```bash
curl -sS -D - -o /dev/null http://127.0.0.1:8080/
```

**Windows PowerShell**

```powershell
curl.exe -sS -D - -o NUL http://127.0.0.1:8080/
```

Expect `401 Unauthorized` and a `WWW-Authenticate: Basic` header. If the
portal loads without credentials, stop the web service with
`docker compose stop web` and check that you rebuilt the updated image.

Open [Acme Portal](http://127.0.0.1:8080/) in a fresh private window. The browser first asks for
`team` and the password from step 4. Once the portal login page appears,
the web service is reachable. The portal has its own application accounts.

## 6. Pause or resume the lab

Run `docker compose stop` when finished. Use `docker compose start` to
resume the same containers and database. Avoid removing the containers
if you need to keep your work.

## Test results

The Debian cloud run passed **13 of 13 checks**. Both platforms used the
original Dockerfile and Compose configuration on `127.0.0.1:8080`.

| Check | Debian GNU/Linux 13 | Windows 11 with WSL 2 |
| --- | --- | --- |
| Archive integrity | All 28 files extracted | All 28 files matched the tested commit |
| Compose configuration | Valid | Valid |
| Original Dockerfile | Built with `--no-cache` | Built with `--no-cache` |
| MariaDB initialization | Healthy | Healthy |
| PHP database connection | mysqli and PDO passed | mysqli and PDO passed |
| Missing browser credentials | `401 Unauthorized` | `401 Unauthorized` |
| Incorrect browser password | `401 Unauthorized` | `401 Unauthorized` |
| Valid browser credentials | Login page returned `200` | Login page returned `200` after redirect |
| Portal sign-in | Redirected to dashboard | Redirected to dashboard |
| Authenticated pages | All five returned `200` | Dashboard loaded. Six additional pages passed in an earlier run. |
| Logout | Dashboard redirected to login | Dashboard redirected to login |
| Stop and start | Both services restarted | Both services restarted |
| Authentication after restart | Repeat checks passed | Repeat checks passed |

### Linux cloud environment

The team tested [the archive at 9df9961](https://github.com/wessamfadi1/vulnlab/blob/9df9961/vulnlab.7z)
on Debian GNU/Linux 13 with kernel 6.18.64 (x86-64). An isolated Alpine Linux
3.25.0 environment ran rootless Docker Engine 29.10.2 and Compose 5.8.1.
Temporary storage with `overlay2` resolved the earlier disk space issue.
The test required no changes to the project or port. Standalone Ubuntu
remains unverified.

A temporary account loaded the dashboard, user profile, feedback, avatar
upload and product search pages. The test covered page loads only.
Feature-specific submissions were outside its scope.

### Windows environment

Docker Desktop ran Linux containers on WSL 2 (x86-64) using
[the archive at a19ed08](https://github.com/wessamfadi1/vulnlab/blob/a19ed08/vulnlab.7z).
HTTP requests verified the password challenge and responses. The graphical
browser prompt was outside the test scope. The [earlier Windows run](https://github.com/wessamfadi1/vulnlab/commit/ab6553c)
also checked six signed-in pages for successful responses and visible PHP errors.

### Archive contents

Both runs used the same archive. The copy at `9df9961` contained older versions
of `README.md` and `docs/LOCAL_SETUP.md`. The refreshed archive updates those
two documents and preserves the other 26 files byte for byte.

**Why older copies need an update.** On the first Linux run, Apache allowed
access without a password. Removing `Require all granted` from the web root
configuration corrected the issue. If you have an older copy, follow the
[rebuild instructions](#5-start-and-verify) and [check the password challenge](#verify-the-browser-password).

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Compose reports a missing `LAB_DB_PASSWORD` | Check the filename, location and spelling in step 3. Run `docker compose config --quiet` again. |
| Build cannot find `.htpasswd` | Create `docker/.htpasswd` in step 4 before building. |
| Port 8080 is busy | Change `127.0.0.1:8080:80` to `127.0.0.1:8081:80` in `docker-compose.yml`. Repeat step 5 and open [port 8081](http://127.0.0.1:8081/). |
| Browser repeatedly asks for a password | Use `team` and the step 4 password. After a change, run `docker compose up -d --build web` and retry in a private window. |
| Database won't start or the page shows a connection error | Run `docker compose ps -a` and inspect `docker compose logs --tail=50 db web` locally. Logs may contain credentials. Keep them private. |

[Back to the project](../README.md)
