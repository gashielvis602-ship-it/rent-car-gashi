from pathlib import Path
from docx import Document
from docx.shared import Inches, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.section import WD_SECTION
from docx.enum.table import WD_TABLE_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from PIL import Image, ImageDraw, ImageFont
from reportlab.lib.pagesizes import A4
from reportlab.lib.styles import getSampleStyleSheet, ParagraphStyle
from reportlab.lib.enums import TA_JUSTIFY
from reportlab.lib import colors
from reportlab.platypus import SimpleDocTemplate, Paragraph, Spacer, Table, TableStyle, PageBreak, Image as RLImage

root = Path(__file__).resolve().parents[1]
docs = root / "documentation"
screens = docs / "screenshots"
docs.mkdir(parents=True, exist_ok=True)

def draw_architecture():
    path = docs / "arkaitekturmer.png"
    image = Image.new("RGB", (1400, 500), "white")
    draw = ImageDraw.Draw(image)
    try:
        font = ImageFont.truetype("arial.ttf", 36)
        small = ImageFont.truetype("arial.ttf", 24)
    except OSError:
        font = ImageFont.load_default()
        small = font

    boxes = [
        (50, 150, 350, 350, "Përdoruesi", "Browser / HTML / CSS / JS"),
        (525, 150, 875, 350, "Laravel Back-End", "Routes / Controllers / Validation"),
        (1050, 150, 1350, 350, "Databaza", "SQLite / MySQL"),
    ]
    for x1, y1, x2, y2, title, text in boxes:
        draw.rounded_rectangle((x1, y1, x2, y2), 18, fill="#f5f2ea", outline="#c69b4b", width=4)
        draw.text((x1 + 25, y1 + 45), title, fill="#151b1b", font=font)
        draw.text((x1 + 25, y1 + 130), text, fill="#4e5553", font=small)
    draw.line((350, 250, 525, 250), fill="#151b1b", width=6)
    draw.line((875, 250, 1050, 250), fill="#151b1b", width=6)
    draw.polygon([(525,250),(505,238),(505,262)], fill="#151b1b")
    draw.polygon([(1050,250),(1030,238),(1030,262)], fill="#151b1b")
    image.save(path)
    return path

def draw_erd():
    path = docs / "erd-diagram.png"
    image = Image.new("RGB", (1400, 850), "white")
    draw = ImageDraw.Draw(image)
    try:
        title_font = ImageFont.truetype("arial.ttf", 34)
        font = ImageFont.truetype("arial.ttf", 25)
    except OSError:
        title_font = ImageFont.load_default()
        font = title_font

    entities = [
        (80, 240, 420, 650, "USERS", ["id PK", "name", "email", "password", "role"]),
        (540, 80, 900, 460, "VEHICLES", ["id PK", "brand", "model", "year", "plate_number", "price_per_day", "is_available"]),
        (540, 540, 900, 820, "CUSTOMERS", ["id PK", "user_id FK", "first_name", "last_name", "email", "phone"]),
        (1020, 300, 1320, 650, "BOOKINGS", ["id PK", "vehicle_id FK", "customer_id FK", "dates", "total_price", "status"]),
    ]
    for x1, y1, x2, y2, title, fields in entities:
        draw.rounded_rectangle((x1, y1, x2, y2), 12, fill="#f5f2ea", outline="#c69b4b", width=4)
        draw.rectangle((x1, y1, x2, y1 + 70), fill="#c69b4b")
        draw.text((x1 + 20, y1 + 15), title, fill="white", font=title_font)
        for i, field in enumerate(fields):
            draw.text((x1 + 20, y1 + 90 + i * 42), field, fill="#151b1b", font=font)

    draw.line((420, 390, 540, 390), fill="#151b1b", width=5)
    draw.line((900, 390, 1020, 390), fill="#151b1b", width=5)
    draw.line((900, 680, 1020, 480), fill="#151b1b", width=5)
    draw.line((420, 500, 540, 680), fill="#151b1b", width=5)
    image.save(path)
    return path

architecture = draw_architecture()
erd = draw_erd()

document = Document()
section = document.sections[0]
section.top_margin = Inches(0.8)
section.bottom_margin = Inches(0.8)
section.left_margin = Inches(0.85)
section.right_margin = Inches(0.85)

styles = document.styles
styles["Normal"].font.name = "Times New Roman"
styles["Normal"].font.size = Pt(12)
styles["Normal"].paragraph_format.line_spacing = 1.5
styles["Normal"].paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY

for style_name, size in [("Title", 28), ("Heading 1", 16), ("Heading 2", 14), ("Heading 3", 14)]:
    styles[style_name].font.name = "Times New Roman"
    styles[style_name].font.size = Pt(size)
    styles[style_name].font.color.rgb = RGBColor(21, 27, 27)

cover = document.add_paragraph()
cover.alignment = WD_ALIGN_PARAGRAPH.CENTER
cover.add_run("KOLEGJI AAB\n").bold = True
cover.add_run("Fakulteti i Shkencave Kompjuterike\n")
cover.add_run("Programim i Ueb Aplikacioneve\n\n")
cover.add_run("PROJEKT: RENT A CAR GASHI\n").bold = True
cover.add_run("Drejtimi: Programim BA Profesionale\n")
cover.add_run("Bartësi i lëndës: Msc. Altin Shala\n")
cover.add_run("Student(ët): ______________________________\n\n")
cover.add_run("Prishtinë, 2026")
document.add_page_break()

document.add_heading("Përmbajtja", level=1)
toc = document.add_paragraph()
run = toc.add_run()
fldChar = OxmlElement("w:fldSimple")
fldChar.set(qn("w:instr"), 'TOC \\o "1-3" \\h \\z \\u')
run._r.addnext(fldChar)
document.add_page_break()

chapters = [
("1. Hyrje", [
"Problemi/ideja e projektit", "Rent a Car Gashi është një aplikacion për menaxhimin e automjeteve, rezervimeve dhe klientëve në një sistem rent-a-car.",
"Qëllimi dhe objektivat", "Zhvillimi synon të sigurojë një katalog publik, rezervim të shpejtë, autentifikim të përdoruesve dhe panel administrativ për menaxhim të plotë.",
"Përdoruesit e synuar", "Klientët që kërkojnë të rezervojnë automjete dhe administratorët që menaxhojnë flotën dhe rezervimet.",
]),
("2. Analiza e kërkesave", [
"Kërkesat funksionale", "Katalogu i automjeteve, kërkimi dhe filtrimi, detajet e automjetit, rezervimi, login/register/logout, paneli admin, CRUD automjetesh dhe statusi i rezervimeve.",
"Kërkesat jo-funksionale", "Responsive design, performancë e mirë, bazë e sigurt, validim i inputeve, strukturë e qartë dhe përdorshmëri në desktop dhe mobile.",
"Ndarja e detyrave në grup", "Për një grup 2–3 studentësh duhet të identifikohen përgjegjësi për analizë/dizajn, FrontEnd, BackEnd/bazë të dhënash, testim dhe prezantim.",
]),
("3. Projektimi", [
"Arkitektura", "Ndërfaqja FrontEnd dërgon kërkesa përmes routes dhe controllers të Laravel-it; kontrollorët përdorin Eloquent dhe MySQL/SQLite.",
]),
]

for title, pairs in chapters:
    document.add_heading(title, level=1)
    for i in range(0, len(pairs), 2):
        document.add_heading(pairs[i], level=2)
        document.add_paragraph(pairs[i+1])

document.add_picture(str(architecture), width=Inches(6.5))
caption = document.add_paragraph("Figura 1: Arkkitektura e aplikacionit")
caption.alignment = WD_ALIGN_PARAGRAPH.CENTER

document.add_heading("3.1 Diagrami i rrjedhës", level=2)
document.add_paragraph("Klienti zgjedh automjetin → plotëson të dhënat e rezervimit → Laravel validon inputet dhe disponueshmërinë → krijohet klienti dhe rezervimi → administratorët përditësojnë statusin.")
document.add_heading("3.2 Strukturat e databazës dhe ER diagrami", level=2)
document.add_picture(str(erd), width=Inches(6.5))
caption = document.add_paragraph("Figura 2: ER diagrami i bazës së të dhënave")
caption.alignment = WD_ALIGN_PARAGRAPH.CENTER

document.add_heading("4. Teknologjitë e përdorura", level=1)
technology_rows = [
("FrontEnd", "HTML5, CSS3, JavaScript"),
("BackEnd", "PHP 8.4, Laravel 12"),
("Databaza", "SQLite për zhvillim; MySQL 8.4 për konfigurim"),
("REST API", "JSON, GET, POST, PUT dhe DELETE"),
("Versionim", "Git dhe GitHub"),
("Testing", "PHPUnit/Laravel Test"),
]
table = document.add_table(rows=1, cols=2)
table.style = "Table Grid"
table.alignment = WD_TABLE_ALIGNMENT.CENTER
table.rows[0].cells[0].text = "Komponenti"
table.rows[0].cells[1].text = "Teknologjia"
for a, b in technology_rows:
    cells = table.add_row().cells
    cells[0].text = a
    cells[1].text = b

document.add_heading("5. Zhvillimi i aplikacionit", level=1)
document.add_heading("5.1 FrontEnd", level=2)
document.add_paragraph("Aplikacioni përdor elemente semantike, Grid dhe Flexbox, formularë të etiketuara, tekst alternativ dhe përshtatje për desktop, tablet dhe mobile.")
document.add_heading("5.2 BackEnd", level=2)
document.add_paragraph("Routes, controllers, middleware, model me Eloquent dhe validim server-side organizojnë komunikimin midis pamjes dhe databazës.")
document.add_heading("5.3 Database dhe CRUD", level=2)
document.add_paragraph("Tabela users, vehicles, customers dhe bookings përmbajnë primary keys dhe foreign keys. Admini krijon, lexon, përditëson dhe fshin automjete.")
document.add_heading("5.4 API/JSON", level=2)
document.add_paragraph("Endpointi /api/vehicles ofron listë dhe detaje; CRUD i automjeteve mbrohet për administratorët.")
document.add_heading("5.5 Authentication dhe Authorization", level=2)
document.add_paragraph("Fjalëkalimet hash-ohen, sesionet përdoren për login/logout dhe middleware EnsureAdmin kufizon aksesin në zonën administrative.")

document.add_heading("6. Testimi dhe siguria", level=1)
document.add_heading("6.1 Testimi funksional", level=2)
test_rows = [
("1", "Faqja kryesore dhe katalogu", "200 OK"),
("2", "Detajet e automjetit", "200 OK"),
("3", "Rezervimi i automjetit", "Krijon booking dhe customer"),
("4", "Login admin", "302 drejt /admin"),
("5", "Akses admin nga klient", "403 Forbidden"),
("6", "REST API /api/vehicles", "200 dhe JSON valid"),
]
table = document.add_table(rows=1, cols=3)
table.style = "Table Grid"
table.rows[0].cells[0].text = "Nr."
table.rows[0].cells[1].text = "Testi"
table.rows[0].cells[2].text = "Rezultati"
for row in test_rows:
    cells = table.add_row().cells
    for i, value in enumerate(row):
        cells[i].text = value

document.add_heading("6.2 Masat e sigurisë", level=2)
document.add_paragraph("CSRF protection, password hashing, server-side validation, role-based middleware, shell escaping, blocked admin mutations dhe fotot e ruajtura në disk.")

document.add_heading("7. Përdorimi i Inteligjencës Artificiale", level=1)
ai_table = document.add_table(rows=1, cols=3)
ai_table.style = "Table Grid"
ai_table.rows[0].cells[0].text = "Mjeti IA"
ai_table.rows[0].cells[1].text = "Përdorimi"
ai_table.rows[0].cells[2].text = "Verifikimi/modifikimi"
ai_rows = [
("GitHub Copilot / asistenti IA", "Scaffold Laravel, debugging, dokumentim dhe testim", "Kodi u lexua, u testua, u korrigjua dhe u modifikua nga studenti."),
("Asistenti IA në editor", "Sugjerime për Blade, PHP, CSS dhe JavaScript", "Sugjerimet u validuan me php artisan test dhe testim HTTP."),
]
for row in ai_rows:
    cells = ai_table.add_row().cells
    for i, value in enumerate(row):
        cells[i].text = value

document.add_heading("8. Rezultatet", level=1)
document.add_paragraph("Funksionalitetet kryesore u realizuan dhe u testuan: katalogu, kërkimi, filtrimi, rezervimi, login/logout, paneli admin, CRUD dhe REST API.")

for image_path in sorted(screens.glob("*.png")):
    document.add_page_break()
    document.add_heading(image_path.stem, level=2)
    document.add_picture(str(image_path), width=Inches(6.5))
    caption = document.add_paragraph(f"Figura: {image_path.stem}")
    caption.alignment = WD_ALIGN_PARAGRAPH.CENTER

document.add_heading("9. Konkluzionet dhe punët e ardhshme", level=1)
document.add_heading("Çfarë u arrit", level=2)
document.add_paragraph("U krijua një aplikacion Full-Stack funksional me anë të Laravel-it, MySQL/SQLite, REST API, autentifikim dhe panel administrativ.")
document.add_heading("Sfidat", level=2)
document.add_paragraph("Konfigurimi i shtesave PHP, Blade compilation, MySQL credentials, validimi i rezervimeve dhe menaxhimi i rolit.")
document.add_heading("Mundësitë për zgjerim", level=2)
document.add_paragraph("Pagesa online, njoftime me email, eksportim PDF/Excel, rezervim me kupon, pikat e marrjes, vlerësim klientësh dhe deploy cloud.")

document.add_heading("10. Referencat", level=1)
references = [
"Laravel. Documentation. https://laravel.com/docs (aksesuar 2026)",
"PHP Manual. https://www.php.net/manual/en/ (aksesuar 2026)",
"MySQL 8.4 Reference Manual. https://dev.mysql.com/doc/ (aksesuar 2026)",
"MDN Web Docs. HTML, CSS and JavaScript. https://developer.mozilla.org/ (aksesuar 2026)",
"W3C. Web Accessibility Initiative. https://www.w3.org/WAI/ (aksesuar 2026)",
]
for ref in references:
    document.add_paragraph(ref)

word_path = docs / "Rent_A_Car_Gashi_Dokumentacion_Teknik.docx"
document.save(word_path)

pdf_path = docs / "Rent_A_Car_Gashi_Dokumentacion_Teknik.pdf"
pdf = SimpleDocTemplate(str(pdf_path), pagesize=A4, rightMargin=36, leftMargin=36, topMargin=36, bottomMargin=36)
styles_pdf = getSampleStyleSheet()
styles_pdf["Normal"].fontName = "Helvetica"
styles_pdf["Normal"].fontSize = 10
styles_pdf["Normal"].alignment = TA_JUSTIFY

story = [
    Paragraph("RENT A CAR GASHI", styles_pdf["Title"]),
    Spacer(1, 12),
    Paragraph("Dokumentacion Teknik", styles_pdf["Heading1"]),
    Spacer(1, 12),
]
for title, pairs in chapters:
    story.append(Paragraph(title, styles_pdf["Heading1"]))
    for i in range(0, len(pairs), 2):
        story.append(Paragraph(pairs[i], styles_pdf["Heading2"]))
        story.append(Paragraph(pairs[i+1], styles_pdf["Normal"]))
        story.append(Spacer(1, 6))

story += [
    Paragraph("Arkkitektura", styles_pdf["Heading2"]),
    RLImage(str(architecture), width=500, height=178),
    Paragraph("ER Diagrami", styles_pdf["Heading2"]),
    RLImage(str(erd), width=500, height=304),
    PageBreak(),
    Paragraph("Teknologjitë", styles_pdf["Heading1"]),
]
for a, b in technology_rows:
    story.append(Paragraph(f"<b>{a}:</b> {b}", styles_pdf["Normal"]))

story += [PageBreak(), Paragraph("Testimi dhe siguria", styles_pdf["Heading1"])]
for row in test_rows:
    story.append(Paragraph(f"<b>{row[0]}.</b> {row[1]} — {row[2]}", styles_pdf["Normal"]))
story.append(Spacer(1, 12))
story.append(Paragraph("Përdorimi i IA-së", styles_pdf["Heading1"]))
for row in ai_rows:
    story.append(Paragraph(f"<b>{row[0]}:</b> {row[1]} — {row[2]}", styles_pdf["Normal"]))
story.append(Spacer(1, 12))
story.append(Paragraph("Referencat", styles_pdf["Heading1"]))
for ref in references:
    story.append(Paragraph(ref, styles_pdf["Normal"]))

pdf.build(story)
print(word_path)
print(pdf_path)
