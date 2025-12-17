from playwright.sync_api import sync_playwright
import sys

def html_to_png(output_png):
    file_url = "http://nginx/Locandine/Locandina"

    with sync_playwright() as p:
        # Launch del browser headless con sandbox disabilitata
        browser = p.chromium.launch(headless=True, args=["--no-sandbox", "--disable-setuid-sandbox"])
        
        page = browser.new_page(
            viewport={"width": 412, "height": 915},
            device_scale_factor=1.0
        )
        
        page.goto(file_url, wait_until="networkidle")
        page.screenshot(path=output_png, full_page=True)
        browser.close()

    print(f"✅ PNG creato: {output_png}")

if __name__ == "__main__":
    if len(sys.argv) != 2:
        print("Uso: python html_to_png.py output.png")
    else:
        html_to_png(sys.argv[1])
