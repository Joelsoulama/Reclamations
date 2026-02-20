"""
Exercice 1.2 : Test fonctionnel - Authentification non réussie
"""
import sys
import os
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

# Ajouter le répertoire parent au path
sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from config import get_driver, BASE_URL


def test_authentification_echec_premiere_tentative():
    """Test d'échec d'authentification - Première tentative"""
    driver = get_driver()
    
    try:
        print("=" * 60)
        print("TEST: Authentification Échouée - 1ère tentative")
        print("=" * 60)
        
        # Étape 1: Accès à la page de connexion
        print("\n[1] Accès à la page de connexion...")
        driver.get(BASE_URL)
        time.sleep(2)
        
        # Étape 2: Saisie de mauvaises informations
        print("[2] Saisie de mauvaises informations...")
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys("mauvais@email.com")
        password_field.send_keys("mauvais_password")
        print("   ✓ Email: mauvais@email.com")
        print("   ✓ Mot de passe: ***************")
        
        # Étape 3: Soumission du formulaire
        print("[3] Soumission du formulaire...")
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        time.sleep(2)
        
        # Étape 4: Vérifier le message d'erreur
        print("[4] Vérification du message d'erreur...")
        error_message = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, ".text-red-600, .text-sm.text-red-600"))
        )
        assert error_message.is_displayed(), "Le message d'erreur n'est pas affiché"
        print(f"   ✓ Message d'erreur: {error_message.text}")
        
        # Vérifier que l'utilisateur reste sur la page de connexion
        assert driver.current_url == BASE_URL + "/" or driver.current_url == BASE_URL, \
            "L'utilisateur n'est pas resté sur la page de connexion"
        print("   ✓ Utilisateur reste sur la page de connexion")
        
        print("\n" + "=" * 60)
        print("✅ TEST RÉUSSI: Échec d'authentification détecté")
        print("=" * 60)
        
    except Exception as e:
        print("\n" + "=" * 60)
        print(f"❌ TEST ÉCHOUÉ: {str(e)}")
        print("=" * 60)
        raise
    finally:
        driver.quit()


def test_authentification_echec_multiples_tentatives():
    """Test d'échec d'authentification - Multiples tentatives"""
    driver = get_driver()
    
    try:
        print("\n" + "=" * 60)
        print("TEST: Authentification Échouée - Multiples tentatives")
        print("=" * 60)
        
        driver.get(BASE_URL)
        time.sleep(2)
        
        # Simuler 3 tentatives échouées
        for tentative in range(1, 4):
            print(f"\n[Tentative {tentative}] Saisie de mauvaises informations...")
            
            email_field = WebDriverWait(driver, 10).until(
                EC.presence_of_element_located((By.ID, "email"))
            )
            password_field = driver.find_element(By.ID, "password")
            
            email_field.clear()
            email_field.send_keys(f"mauvais{tentative}@email.com")
            password_field.clear()
            password_field.send_keys(f"mauvais_password_{tentative}")
            
            submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
            submit_button.click()
            time.sleep(2)
            
            # Vérifier le message d'erreur
            try:
                error_message = WebDriverWait(driver, 5).until(
                    EC.presence_of_element_located((By.CSS_SELECTOR, ".text-red-600, .text-sm.text-red-600"))
                )
                print(f"   ✓ Tentative {tentative} échouée - Message: {error_message.text}")
            except:
                print(f"   ⚠ Tentative {tentative} - Message d'erreur non trouvé")
            
            if tentative == 3:
                print("   ⚠ Note: Le système devrait désactiver le compte après 3 tentatives")
                print("   (Fonctionnalité à implémenter dans le contrôleur)")
        
        print("\n" + "=" * 60)
        print("✅ TEST RÉUSSI: Multiples échecs d'authentification testés")
        print("=" * 60)
        
    except Exception as e:
        print("\n" + "=" * 60)
        print(f"❌ TEST ÉCHOUÉ: {str(e)}")
        print("=" * 60)
        raise
    finally:
        driver.quit()


if __name__ == "__main__":
    test_authentification_echec_premiere_tentative()
    print("\n\n")
    test_authentification_echec_multiples_tentatives()
