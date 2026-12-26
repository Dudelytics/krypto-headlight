# Multilingual account reader

Target: `/dudelytics-app/headlight/index.php` on STRATO. This is the authenticated account reader, separate from the public redirect in `deployment/headlight/`.

Supported report languages: DE, EN, ES, PT-BR, FR and KO. The default follows the released account interface language; an explicit report-language link selects the public report independently of the surrounding interface. Current edition, archive, about, and dated editions use the canonical public Headlight routes. Historical translations of 19 December 2026 remain available at their dated paths. Language switches preserve the current route type and use all six language options.

Authentication and the account CSP remain in place. Artwork is served through the authenticated same-origin reader from validated paths on the fixed public Headlight origin. Sanitised HTML preserves figures, captions, table semantics and contents navigation with validated anchors. The report cache has a one-minute lifetime; the image cache holds one item per published asset, not per visit.

Release validation: after each issue, check all six current pages on both public and account surfaces, active language, edition date, matching article language, contents anchors, archive links, and historical access. Verify the reader on a staged authenticated route before replacing the live file. Keep deployment backups in private storage. Do not overwrite the authenticated reader with the public redirect component.
