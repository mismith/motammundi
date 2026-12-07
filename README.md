# Motam Mundi

The original 2011 film website, preserved from `~/Documents/Web/motammundi.com`.

- Public pages retain their original HTML, CSS and images. `build.py` expands the four PHP templates into static pages without running the old server.
- The Vimeo embed uses HTTPS. The unused Facebook SDK is omitted; its visible Like control was already commented out.
- Private admin pages, access logs, `phpinfo.php` and server configuration are excluded from this repository and Hosting. Complete originals are preserved in private archive backups.
- The film remains an external Vimeo dependency; a local video file was not present.

## Build and deploy

```sh
python3 build.py
# Node 22; sign in with the owner's Firebase account first.
npx -y firebase-tools@15.38.1 deploy --project firebase-mismith --only hosting
```

Firebase site: `mismith-motammundi`. All responses carry `noindex, nofollow`; robots.txt disallows crawling.
