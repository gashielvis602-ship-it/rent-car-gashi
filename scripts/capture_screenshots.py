from pathlib import Path
from playwright.sync_api import sync_playwright

base = "http://127.0.0.1:8080"
output = Path(__file__).resolve().parents[1] / "documentation" / "screenshots"
output.mkdir(parents=True, exist_ok=True)

with sync_playwright() as playwright:
    browser = playwright.chromium.launch(headless=True)
    context = browser.new_context(viewport={"width": 1440, "height": 900})
    page = context.new_page()

    for route, name in [
        ("/", "01-faqja-kryesore"),
        ("/vehicles", "02-lista-automjeteve"),
        ("/vehicles/1", "03-detajet-e-automjetit"),
        ("/login", "04-faqja-e-hyrjes"),
    ]:
        response = page.goto(base + route, wait_until="networkidle")
        page.screenshot(path=str(output / f"{name}.png"), full_page=True)

    page.goto(base + "/login", wait_until="networkidle")
    page.fill('input[name="email"]', "admin@gashi.rent")
    page.fill('input[name="password"]', "admin123")
    page.click('.auth-card button[type="submit"], .auth-card .btn-primary')
    page.wait_for_url(base + "/admin")

    for route, name in [
        ("/admin", "05-admin-dashboard"),
        ("/admin/vehicles", "06-admin-automjetet"),
        ("/admin/vehicles/create", "07-admin-shto-automjet"),
        ("/admin/bookings", "08-admin-rezervimet"),
    ]:
        page.goto(base + route, wait_until="networkidle")
        page.screenshot(path=str(output / f"{name}.png"), full_page=True)

    browser.close()
