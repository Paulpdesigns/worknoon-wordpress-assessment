# SEO Diagnosis: Website Not Indexing After Sitemap Submission

## Scenario
A new Worknoon website has been submitted to Google Search Console with a sitemap, but pages are not appearing in Google search results.

---

## Diagnostic Framework

This guide follows a layered diagnostic approach — starting at the most common causes and working toward deeper technical issues.

---

## 1. Crawlability Tests

Before Google can index a page, its crawler (Googlebot) must be able to access it.

### How to Test:
- **Google Search Console > URL Inspection Tool**: Enter the page URL and click "Test Live URL". This simulates a Googlebot visit and shows exactly what Google can and cannot see.
- **Fetch as Google**: In GSC, use "Request Indexing" after the live URL test to manually queue the page.
- **Manual crawl**: Use tools like Screaming Frog, Sitebulb, or Ahrefs Site Audit to simulate a crawl and identify blocked pages.

### Common Crawlability Issues:
- Server returning `5xx` errors (server-side blocks)
- Login walls or authentication gates blocking Googlebot
- JavaScript-rendered content that Googlebot cannot parse
- Crawl budget exhaustion on large sites

### Fix:
- Ensure the server responds with `200 OK` for all key pages
- Check server error logs during a crawl attempt
- If JS-heavy, implement Server-Side Rendering (SSR) or static generation

---

## 2. Canonical Checks

A misconfigured canonical tag tells Google to index a *different* URL than the one you're submitting.

### How to Check:
```bash
curl -I https://www.worknoon.com/page-slug
```
Look for: `Link: <https://www.worknoon.com/page-slug>; rel="canonical"`

Or inspect the page `<head>` for:
```html
<link rel="canonical" href="https://www.worknoon.com/page-slug" />
```

### Common Issues:
- Canonical pointing to `http://` instead of `https://`
- Canonical pointing to a staging or development URL (e.g., `staging.worknoon.com`)
- Missing canonical tag entirely (Google may pick the wrong version)
- Self-referencing canonicals that point to a redirect chain

### Fix:
- Ensure every page has a self-referencing canonical that matches the sitemap URL exactly
- In WordPress, use **Yoast SEO** or **Rank Math** to manage canonicals
- Audit with Screaming Frog: Crawl > Export > Filter by canonical mismatch

---

## 3. Robots.txt & No-Index Audit

This is one of the most common causes of a new site not being indexed — it's often left in "development mode."

### Check robots.txt:
```
https://www.worknoon.com/robots.txt
```

**Bad (blocks all crawling):**
```
User-agent: *
Disallow: /
```

**Correct (allows crawling):**
```
User-agent: *
Disallow: /wp-admin/
Allow: /wp-admin/admin-ajax.php
Sitemap: https://www.worknoon.com/sitemap.xml
```

### Check for No-Index Tags:
Inspect page source or use URL Inspection in GSC. Look for:
```html
<meta name="robots" content="noindex, nofollow" />
```

Also check:
- **WordPress Settings > Reading**: Ensure "Discourage search engines from indexing this site" is **unchecked**
- **Yoast / Rank Math**: Check per-page SEO settings for noindex toggles
- **X-Robots-Tag header**: Check HTTP response headers for server-level noindex

### Fix:
- Uncheck "Discourage search engines" in WordPress settings
- Remove noindex meta tags from all pages intended to be indexed
- Validate with Google's URL Inspection tool after changes

---

## 4. Sitemap Structure Issues

A correctly submitted sitemap doesn't guarantee Google will use it if the sitemap itself is malformed.

### How to Validate:
- **GSC > Sitemaps**: Check for errors or warnings after submission
- Access sitemap directly: `https://www.worknoon.com/sitemap.xml`
- Validate XML structure at [XML Sitemap Validator](https://www.xml-sitemaps.com/validate-xml-sitemap.html)

### Common Issues:
| Problem | Symptom |
|---|---|
| Invalid XML syntax | GSC reports parse error |
| URLs in sitemap don't match canonical | Google ignores the sitemap entry |
| Sitemap includes `noindex` pages | Contradictory signals confuse Google |
| Sitemap not linked in robots.txt | Slower discovery |
| Sitemap URL is blocked in robots.txt | Google can't read it |
| Outdated cached sitemap | New pages not included |

### Fix:
- Use **Yoast SEO** or **Rank Math** to auto-generate a dynamic sitemap
- Ensure `Sitemap:` directive is in `robots.txt`
- Re-submit sitemap in GSC after any structural changes
- Exclude `noindex` pages from sitemap via plugin settings

---

## 5. Page Speed & Indexing Blockers

Google's crawler has a crawl budget and may deprioritize or skip slow-loading pages.

### Key Metrics to Check:
- **Core Web Vitals**: Use GSC > Core Web Vitals report or PageSpeed Insights (`https://pagespeed.web.dev`)
- **Time to First Byte (TTFB)**: Should be under 600ms. High TTFB delays Googlebot's ability to render and index
- **Render-blocking resources**: Large JS/CSS files that prevent the page from loading quickly

### Common Blockers:
- No caching plugin configured (every request hits the server cold)
- Unoptimized images causing slow load
- External scripts (chat widgets, analytics) blocking render
- Shared hosting with high response times

### Recommended Speed Fixes for WordPress:
| Plugin/Tool | Purpose |
|---|---|
| **WP Rocket** | Full-stack caching, lazy load, minification |
| **Cloudflare** | CDN, edge caching, DDoS protection |
| **Imagify / ShortPixel** | WebP conversion, image compression |
| **Asset CleanUp** | Remove unused CSS/JS per page |

---

## 6. Search Console Debugging Steps

Google Search Console is the primary tool for diagnosing indexing issues directly from Google's perspective.

### Step-by-Step GSC Debugging:

**Step 1: Check Coverage Report**
- GSC > Indexing > Pages
- Review tabs: `Not indexed`, `Indexed`, `Excluded`
- Common "Not indexed" reasons:
  - *"Crawled – currently not indexed"*: Google visited but chose not to index (thin content, duplication)
  - *"Discovered – currently not indexed"*: In queue, crawl budget not yet allocated
  - *"Blocked by robots.txt"*: Fix robots.txt immediately

**Step 2: URL Inspection Tool**
- Test specific URLs to get Google's cached view
- Check: last crawl date, indexing status, canonical, mobile usability

**Step 3: Sitemap Report**
- Confirm sitemap was submitted and parsed successfully
- Cross-reference: how many URLs submitted vs. how many indexed

**Step 4: Manual Indexing Request**
- After fixing issues, use URL Inspection > "Request Indexing"
- Note: This queues the URL but does not guarantee immediate indexing

**Step 5: Validate Fixes**
- After applying fixes, click "Validate Fix" in the Coverage report
- Google re-crawls the affected URLs and updates status within days to weeks

**Step 6: Check for Manual Actions**
- GSC > Security & Manual Actions > Manual Actions
- A manual penalty will prevent indexing entirely until resolved

---

## Summary Checklist

```
[ ] robots.txt allows Googlebot
[ ] WordPress "Discourage search engines" is unchecked
[ ] No noindex meta tags on key pages
[ ] Canonical URLs are correct and consistent
[ ] Sitemap is valid XML and submitted in GSC
[ ] Sitemap URLs match canonical URLs
[ ] Server returns 200 OK for all key pages
[ ] Page speed is acceptable (TTFB < 600ms)
[ ] No manual actions in GSC
[ ] URL Inspection shows pages as indexable
```

> **Rule of thumb**: New sites can take 2–8 weeks to be indexed even after all issues are fixed. Consistent internal linking, fresh content, and external backlinks accelerate the process.
