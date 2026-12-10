https://labb2wordpress.infinityfreeapp.com/wp/

inloggning:

user: admin
pass: 1234

user: redaktor
pass: 1234

# Svartån Paddling – WordPress-tema

Fristående (inte child-) WordPress-tema för det fiktiva kajakföretaget Svartån Paddling.
Skapat som en del av kursen DT208G, moment 4.2. Utgår från den statiska webbplatsen i moment 4.1.

## Innehåll i repot

| Fil / mapp | Syfte |
|---|---|
| `style.css` | Temats stilmall och temainformation |
| `functions.php` | Temastöd, menyer, widget-ytor, egna inläggstyper, Customizer |
| `header.php`, `footer.php`, `sidebar.php` | Delade delar av sidan |
| `front-page.php` | Startsida |
| `home.php` | Nyhetssidan (utdrag + "Läs mer") |
| `single.php`, `page.php` | Enskild nyhet/produkt samt standardsida utan mall |
| `archive-produkt.php`, `archive.php`, `index.php`, `404.php` | Övriga vyer |
| `template-*.php` | Sidmallar: sidebar, tre spalter, kontakt, personal |
| `template-parts/` | Återanvändbara delar (kort, sidrubrik) |
| `assets/` | Logotyp, favicon, JavaScript för mobilmeny och demobilder |

## Funktioner

- **Menyer:** "Huvudmeny" hanteras under Utseende > Menyer.
- **Nyheter:** vanliga inlägg med utvald bild och utdrag. Visas på nyhetssidan och startsidan.
- **Produkter** och **Medarbetare:** egna menyval i wp-admin, med pris respektive titel.
- **Sidmallar:** Sida med sidebar, Sida med tre spalter, Kontaktsida, Personal. Sidor utan vald mall använder `page.php`.
- **Widget-ytor:** Sidebar och Sidfot (Utseende > Widgets).
- **Customizer:** startsidans text samt adress, telefon, e-post och öppettider.

## Plugin som används

Contact Form 7 (kontaktformulär), Yoast SEO (sökmotoroptimering), Site Kit by Google (besöksstatistik).

## Installation

1. Ladda upp mappen `svartan-paddling` som zip under Utseende > Tema > Lägg till nytt, eller kopiera den till `wp-content/themes/`.
2. Aktivera temat.
3. Skapa sidorna Hem och Nyheter och ställ in dem under Inställningar > Läsning.
4. Demobilder att använda som utvalda bilder finns i `assets/demo-images/`.

## Kodstandard

PHP, HTML och CSS följer WordPress coding standards (tabbar, escaping av utdata, docblocks).
