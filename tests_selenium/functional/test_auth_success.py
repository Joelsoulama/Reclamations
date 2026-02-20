"""
Exercice 1.1 : Test fonctionnel - Authentification réussie
"""
import sys
import os
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Ajouter le répertoire parent au path
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from config import get_driver, BASE_URL, TEST_USERS


def test_authentification_reussie():
    """Test d'authentification réussie"""
    driver = get_driver()
    
    try:
        print("=" * 60)
        print("TEST: Authentification Réussie")
        print("=" * 60)
        
        # Étape 1: Saisir l'URL dans le navigateur
        print("\n[1] Accès à la page de connexion...")
        driver.get(BASE_URL)
        time.sleep(2)
        
        # Étape 2: Vérifier que le formulaire s'affiche
        print("[2] Vérification du formulaire de connexion...")
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        assert email_field.is_displayed(), "Le champ email n'est pas visible"
        assert password_field.is_displayed(), "Le champ mot de passe n'est pas visible"
        print("   ✓ Formulaire affiché correctement")
        
        # Étape 3: Remplir le formulaire avec les informations d'identification
        print("[3] Saisie des informations d'identification...")
        user = TEST_USERS["etudiant"]
        email_field.clear()
        email_field.send_keys(user["email"])
        password_field.clear()
        password_field.send_keys(user["password"])
        print(f"   ✓ Email: {user['email']}")
        print(f"   ✓ Mot de passe: {'*' * len(user['password'])}")
        
        # Étape 4: Soumettre le formulaire
        print("[4] Soumission du formulaire...")
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        time.sleep(3)
        
        # Étape 5: Vérifier la redirection vers le dashboard
        print("[5] Vérification de la redirection...")
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        current_url = driver.current_url
        assert "/dashboard" in current_url, f"Redirection échouée. URL actuelle: {current_url}"
        print(f"   ✓ Redirection réussie vers: {current_url}")
        
        # Étape 6: Déconnexion
        print("[6] Déconnexion de l'utilisateur...")
        logout_button = WebDriverWait(driver, 10).until(
            EC.element_to_be_clickable((By.CSS_SELECTOR, "form[action*='logout'] button"))
        )
        logout_button.click()
        time.sleep(2)
        
        # Vérifier la redirection vers la page de connexion
        WebDriverWait(driver, 10).until(
            EC.url_to_be(BASE_URL + "/")
        )
        print("   ✓ Déconnexion réussie")
        
        print("\n" + "=" * 60)
        print("✅ TEST RÉUSSI: Authentification réussie")
        print("=" * 60)
        
    except Exception as e:
        print("\n" + "=" * 60)
        print(f"❌ TEST ÉCHOUÉ: {str(e)}")
        print("=" * 60)
        raise
    finally:
        driver.quit()


if __name__ == "__main__":
    test_authentification_reussie()
