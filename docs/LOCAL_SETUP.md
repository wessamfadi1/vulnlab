# Run Acme Portal locally

Each teammate should use a separate copy on their own computer. The public
project runs PHP and Apache in the `web` container and MariaDB in `db`.
Keep the port bound to `127.0.0.1` and use disposable lab passwords.

## 1. Check your tools

Start Docker Desktop on Windows or macOS, or start Docker Engine with the
Compose plugin on Linux. Open PowerShell or a terminal and run these checks.

```sh
git --version
docker info
docker compose version
```

If Docker cannot reach the daemon, wait for Docker to finish starting.
You only need Git and Docker with Compose for the steps below.

## 2. Get a clean copy

```sh
git clone https://github.com/wessamfadi1/vulnlab.git
cd vulnlab
```

If you already cloned the public repository, open its folder instead.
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

Open [Acme Portal](http://127.0.0.1:8080/). The browser first asks for
`team` and the password from step 4. Once the portal login page appears,
the web service is reachable. The portal has its own application accounts.

## 6. Pause or resume the lab

Run `docker compose stop` when finished. Use `docker compose start` to
resume the same containers and database. Avoid removing the containers
if you need to keep your work.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| Compose reports a missing `LAB_DB_PASSWORD` | Check the filename, location and spelling in step 3. Run `docker compose config --quiet` again. |
| Build cannot find `.htpasswd` | Create `docker/.htpasswd` in step 4 before building. |
| Port 8080 is busy | Change `127.0.0.1:8080:80` to `127.0.0.1:8081:80` in `docker-compose.yml`. Repeat step 5 and open [port 8081](http://127.0.0.1:8081/). |
| Browser repeatedly asks for a password | Use `team` and the step 4 password. After a change, run `docker compose up -d --build web` and retry in a private window. |
| Database won't start or the page shows a connection error | Run `docker compose ps -a` and inspect `docker compose logs --tail=50 db web` locally. Logs may contain credentials. Keep them private. |

[Back to the project](../README.md)
