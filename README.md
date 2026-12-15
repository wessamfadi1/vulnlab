# VulnLab — Acme Portal (deliberately vulnerable web app)

A small PHP/MariaDB web application built **for an authorized web-application
penetration-testing assignment**. It intentionally contains a planted chain of
vulnerabilities so a team can run a full engagement against their own copy and
write it up. Same category as DVWA / OWASP Juice Shop / WebGoat.

> ⚠️ **Use on your own lab only.** This app contains real, exploitable flaws
> including remote code execution. Never expose it unauthenticated on the public
> internet.

## Run locally

1. Install Docker Compose and the Apache htpasswd utility.
2. Create a local `.env` file in the project root with `LAB_DB_PASSWORD=` followed by a unique random password.
3. Run `htpasswd -cB docker/.htpasswd team` and choose a separate password for the browser prompt.
4. Run `docker compose up --build` and open http://localhost:8080/. Enter `team` and your local password.

The web service binds to the loopback interface. Keep the lab isolated. Never publish the built image because it includes your local password hash.

This public edition omits the answer key and backup configuration files. Exercises that rely on those backups are unavailable. See [Hardening](HARDENING.md) and [Report guide](REPORT_GUIDE.md).
