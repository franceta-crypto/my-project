FROM pimcore/pimcore:php8.3-debug-latest

# Installa Python 3, pip e dipendenze per Chromium
RUN apt-get update && apt-get install -y \
    python3 python3-pip wget gnupg ca-certificates \
    libnss3 libatk1.0-0 libatk-bridge2.0-0 libcups2 \
    libx11-xcb1 libxcomposite1 libxdamage1 libxrandr2 libgbm1 \
    libpango-1.0-0 libgtk-3-0 libxss1 libasound2 libglib2.0-0 fonts-liberation \
    && rm -rf /var/lib/apt/lists/*

# Aggiorna pip
RUN pip3 install --upgrade --break-system-packages pip

# Variabile ambiente per installare i browser in un percorso globale
ENV PLAYWRIGHT_BROWSERS_PATH=/ms-playwright

# Installa Playwright e i browser
RUN pip3 install --break-system-packages playwright \
    && playwright install --with-deps

# Imposta la directory di lavoro
WORKDIR /var/www/html
