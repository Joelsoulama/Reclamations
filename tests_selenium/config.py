"""
Configuration de base pour les tests Selenium
"""
import os
from selenium import webdriver
from selenium.webdriver.chrome.service import Service
from selenium.webdriver.chrome.options import Options
from webdriver_manager.chrome import ChromeDriverManager

# URL de base - supporte Docker et local
BASE_URL = os.environ.get('BASE_URL', 'http://localhost:8080')

def get_driver():
    """Configure et retourne un driver Chrome"""
    chrome_options = Options()
    chrome_options.add_argument("--headless")
    chrome_options.add_argument("--no-sandbox")
    chrome_options.add_argument("--disable-dev-shm-usage")
    chrome_options.add_argument("--disable-gpu")
    chrome_options.add_argument("--window-size=1920,1080")
    chrome_options.add_argument("--disable-software-rasterizer")
    chrome_options.add_argument("--disable-extensions")
    chrome_options.add_argument("--disable-blink-features=AutomationControlled")
    chrome_options.page_load_strategy = 'eager'
    
    try:
        service = Service()
        driver = webdriver.Chrome(service=service, options=chrome_options)
    except Exception as e:
        print(f"Erreur avec ChromeDriver automatique: {e}")
        try:
            service = Service(ChromeDriverManager().install())
            driver = webdriver.Chrome(service=service, options=chrome_options)
        except Exception as e2:
            print(f"Erreur avec webdriver-manager: {e2}")
            driver = webdriver.Chrome(options=chrome_options)
    
    driver.set_page_load_timeout(30)
    driver.set_script_timeout(30)
    driver.implicitly_wait(5)
    return driver

# Comptes de test
TEST_USERS = {
    "etudiant": {
        "email": "youssef.alami@student.ibam.ma",
        "password": "password"
    },
    "enseignant": {
        "email": "ahmed.benali@ibam.ma",
        "password": "password"
    },
    "scolarite": {
        "email": "scolarite@ibam.ma",
        "password": "password"
    },
    "directeur": {
        "email": "da@ibam.ma",
        "password": "password"
    }
}
