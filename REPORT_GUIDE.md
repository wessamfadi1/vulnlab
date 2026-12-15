# REPORT GUIDE — turning the lab into the graded deliverable

This is scaffolding for the "comprehensive technical report" half of the
assignment. Fill in your own evidence (screenshots, request/response pairs).

## 1. Suggested 4-person split

| Member | Workstream | Report sections |
|---|---|---|
| **A** | Recon & enumeration — robots.txt, directory listing, `/backup` leak, app mapping | Methodology, Recon |
| **B** | Auth testing — default creds, SQLi-tested-and-failed (negative), brute-force lockout, IDOR | Access-control findings |
| **C** | Stored XSS -> session theft (missing HttpOnly) + the file-upload filter bypass (Burp) | Injection & upload findings |
| **D** | Post-exploitation — webshell -> DB dump -> crack admin hash; SQLi via sqlmap; compiling report + remediation re-test | Exec summary, Remediation, Appendix |

Everyone owns a tool, a phase, and a report section.

## 2. CVSS v3.1 — suggested scores

Adjust to your own justification; these are defensible starting points.

| # | Finding | Severity | CVSS | Vector |
|---|---|---|---|---|
| 9 | Unrestricted upload -> RCE | Critical | 9.8 | AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:H/A:H |
| 5 | SQL injection (search) | High | 8.6 | AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:L/A:N |
| 10 | Weak password storage (MD5) | High | 7.5 | AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:N/A:N |
| 2 | Hardcoded creds in source | High | 7.5 | AV:N/AC:L/PR:N/UI:N/S:U/C:H/I:N/A:N |
| 6 | IDOR / broken access control | Medium | 6.5 | AV:N/AC:L/PR:L/UI:N/S:U/C:H/I:N/A:N |
| 7 | Stored XSS | Medium | 6.1 | AV:N/AC:L/PR:L/UI:R/S:C/C:L/I:L/A:N |
| 11 | Dir listing / exposed backups | Medium | 5.3 | AV:N/AC:L/PR:N/UI:N/S:U/C:L/I:N/A:N |
| 8 | Missing HttpOnly | Low | 4.3 | AV:N/AC:L/PR:L/UI:N/S:U/C:L/I:N/A:N |
| 1 | robots.txt info disclosure | Low | 3.1 | AV:N/AC:H/PR:N/UI:N/S:U/C:L/I:N/A:N |

## 3. Risk matrix (likelihood x impact)

```
IMPACT
  High  |        IDOR      SQLi      Upload/RCE
  Med   |  HttpOnly  XSS   WeakHash  HardcodedCreds
  Low   |  robots   DirListing
        +--------------------------------------------
           Low        Medium        High   LIKELIHOOD
```

## 4. Report skeleton

1. **Scope & Rules of Engagement** — target, timebox, allowed/forbidden actions.
2. **Executive summary** — non-technical: the kill chain in 5 sentences, overall risk.
3. **Methodology** — recon -> enumeration -> exploitation -> post-exploitation; tools
   (Burp, sqlmap, hashcat/john, dirb/gobuster).
4. **Findings** — one subsection each: description, CVSS, evidence, impact, remediation.
5. **Attack-chain diagram** — reuse the kill-chain diagram from ANSWER_KEY.md.
6. **Remediation & re-test** — apply the fixes in `HARDENING.md`, re-run each test,
   show before/after (every finding closed).
7. **Appendix** — full request/response evidence, hash-cracking output, tool configs.

## 5. Evidence tips
- Every exploit step gets a screenshot straight from Burp (request + response).
- Capture the lockout response, the UNION dump, the `uploads/shell.php?cmd=id` output,
  and the `hashcat` crack line showing `sunshine`.
- Keep raw tool logs for the appendix (`sqlmap` session, `hashcat --show`).
