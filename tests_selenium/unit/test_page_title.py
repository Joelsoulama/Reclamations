"""
Exercice 6 : Test unitaire - Vérification du titre de la page
"""
import sys
import os
import time
from selenium.webdriver.common.by import By
from selenium.webdriver.support.ui import WebDriverWait
from selenium.webdriver.support import expected_conditions as EC

sys.path.insert(0, os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
from config import get_driver, BASE_URL


def test_page_title_login():
    """Test d'affichage de la page de connexion en vérifiant son titre"""
    driver = get_driver()
    
    try:
        print("=" * 60)
        print("TEST UNITAIRE: Vérification du titre de la page de connexion")
        print("=" * 60)
        
        # Accéder à la page de connexion
        print("\n[1] Accès à la page de connexion...")
        driver.get(BASE_URL)
        time.sleep(2)
        
        # Vérifier le titre de la page
        print("[2] Vérification du titre de la page...")
        expected_title = "IBAM - Connexion"
        actual_title = driver.title
        
        assert actual_title == expected_title, \
            f"Titre incorrect. Attendu: '{expected_title}', Obtenu: '{actual_title}'"
        
        print(f"   ✓ Titre de la page: {actual_title}")
        
        # Vérifier les éléments du formulaire
        print("[3] Vérification des éléments du formulaire...")
        
        # Vérifier le titre H1
        h1_element = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, "h1"))
        )
        assert "IBAM" in h1_element.text, "Le titre H1 ne contient pas 'IBAM'"
        print(f"   ✓ Titre H1: {h1_element.text}")
        
        # Vérifier le sous-titre
        subtitle = driver.find_element(By.CSS_SELECTOR, "p.text-blue-100")
        assert "Réclamations" in subtitle.text, "Le sous-titre ne contient pas 'Réclamations'"
        print(f"   ✓ Sous-titre: {subtitle.text}")
        
        # Vérifier la présence des champs
        email_label = driver.find_element(By.CSS_SELECTOR, "label[for='email']")
        password_label = driver.find_element(By.CSS_SELECTOR, "label[for='password']")
        
        assert "email" in email_label.text.lower(), "Label email incorrect"
        assert "mot de passe" in password_label.text.lower(), "Label mot de passe incorrect"
        
        print(f"   ✓ Label email: {email_label.text}")
        print(f"   ✓ Label mot de passe: {password_label.text}")
        
        # Vérifier le bouton de connexion
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        assert "connecter" in submit_button.text.lower(), "Texte du bouton incorrect"
        print(f"   ✓ Bouton: {submit_button.text}")
        
        print("\n" + "=" * 60)
        print("✅ TEST RÉUSSI: Le formulaire de connexion est correct")
        print("=" * 60)
        
    except Exception as e:
        print("\n" + "=" * 60)
        print(f"❌ TEST ÉCHOUÉ: {str(e)}")
        print("=" * 60)
        raise
    finally:
        driver.quit()


def test_page_title_dashboard():
    """Test d'affichage de la page dashboard après connexion"""
    driver = get_driver()
    
    try:
        print("\n" + "=" * 60)
        print("TEST UNITAIRE: Vérification du titre de la page dashboard")
        print("=" * 60)
        
        # Connexion
        print("\n[1] Connexion à l'application...")
        driver.get(BASE_URL)
        
        email_field = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.ID, "email"))
        )
        password_field = driver.find_element(By.ID, "password")
        
        email_field.send_keys("youssef.alami@student.ibam.ma")
        password_field.send_keys("password")
        
        submit_button = driver.find_element(By.CSS_SELECTOR, "button[type='submit']")
        submit_button.click()
        
        # Attendre la redirection
        WebDriverWait(driver, 10).until(
            EC.url_contains("/dashboard")
        )
        time.sleep(2)
        
        # Vérifier le titre de la page dashboard
        print("[2] Vérification du titre de la page dashboard...")
        actual_title = driver.title
        
        # Le titre peut varier, on vérifie qu'il contient des mots-clés
        assert any(keyword in actual_title.lower() for keyword in ["dashboard", "tableau", "bord", "ibam"]), \
            f"Titre de dashboard incorrect: {actual_title}"
        
        print(f"   ✓ Titre de la page: {actual_title}")
        
        # Vérifier la présence d'éléments du dashboard
        print("[3] Vérification des éléments du dashboard...")
        
        # Vérifier qu'on est bien connecté (présence du bouton de déconnexion)
        logout_button = WebDriverWait(driver, 10).until(
            EC.presence_of_element_located((By.CSS_SELECTOR, "form[action*='logout']"))
        )
        assert logout_button.is_displayed(), "Bouton de déconnexion non trouvé"
        print("   ✓ Bouton de déconnexion présent")
        
        print("\n" + "=" * 60)
        print("✅ TEST RÉUSSI: La page dashboard est correcte")
        print("=" * 60)
        
    except Exception as e:
        print("\n" + "=" * 60)
        print(f"❌ TEST ÉCHOUÉ: {str(e)}")
        print("=" * 60)
        raise
    finally:
        driver.quit()


if __name__ == "__main__":
    test_page_title_login()
    print("\n\n")
    test_page_title_dashboard()
